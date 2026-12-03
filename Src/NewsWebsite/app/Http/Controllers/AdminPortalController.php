<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AuthorProfile;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\CustomPage;
use App\Models\Language;
use App\Models\Newsletter;
use App\Models\Post;
use App\Models\Role;
use App\Models\Tag;
use App\Models\User;
use App\Services\NotificationDispatchService;
use App\Services\RankingService;
use App\Services\SiteSettingsService;
use App\Support\HtmlSanitizer;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminPortalController extends Controller
{
    public function dashboard(): View
    {
        $postAgg = Post::selectRaw("
            COUNT(*) as total_posts,
            SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as published_posts,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_posts,
            COALESCE(SUM(views_count), 0) as total_views
        ")->first();

        $totalAuthors = User::whereHas('role', fn ($q) => $q->whereIn('name', UserRole::editorialValues()))->count();
        $totalUsers = User::count();

        $commentAgg = Comment::selectRaw("
            COUNT(*) as total_comments,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_comments
        ")->first();

        $stats = [
            'total_posts' => (int) ($postAgg->total_posts ?? 0),
            'published_posts' => (int) ($postAgg->published_posts ?? 0),
            'pending_posts' => (int) ($postAgg->pending_posts ?? 0),
            'total_views' => (int) ($postAgg->total_views ?? 0),
            'total_users' => $totalUsers,
            'total_authors' => $totalAuthors,
            'total_comments' => (int) ($commentAgg->total_comments ?? 0),
            'pending_comments' => (int) ($commentAgg->pending_comments ?? 0),
            'subscribers_count' => Newsletter::where('status', true)->count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
        ];

        $pendingPosts = Post::with(['author', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->take((int) config('huit.limits.admin_pending_preview', 10))
            ->get();

        $recentPosts = Post::with(['author', 'category'])
            ->latest()
            ->take((int) config('huit.limits.admin_recent_items', 8))
            ->get();

        $categories = Category::withCount('posts')->orderBy('order')->get();
        $tags = Tag::withCount('posts')->get();
        $recentComments = Comment::with(['post', 'user'])->latest()->take((int) config('huit.limits.admin_recent_items', 8))->get();
        $contactMessages = ContactMessage::latest()->take((int) config('huit.limits.admin_messages_preview', 6))->get();
        $users = User::with(['role', 'authorProfile'])->withCount('posts')->latest()->get();
        $roles = Role::orderBy('id')->get();
        $aboutPage = CustomPage::where('slug', 'about')->first();
        $privacyPage = CustomPage::where('slug', 'privacy-policy')->first();

        return view('portal.admin.dashboard', compact(
            'stats',
            'pendingPosts',
            'recentPosts',
            'categories',
            'tags',
            'recentComments',
            'contactMessages',
            'users',
            'roles',
            'aboutPage',
            'privacyPage'
        ));
    }

    public function posts(Request $request): View
    {
        $statusFilter = $request->input('status', 'all');
        $categoryFilter = $request->input('category_id');
        $search = trim((string) $request->input('search', ''));

        $query = Post::with(['author', 'category', 'language', 'tags']);

        if (in_array($statusFilter, ['published', 'pending', 'draft', 'rejected'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($categoryFilter) {
            $query->where('category_id', $categoryFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('author', fn ($aq) => $aq->where('name', 'like', "%{$search}%"));
            });
        }

        $posts = $query->latest()->paginate((int) config('huit.limits.portal_posts_per_page', 10))->withQueryString();

        $grouped = Post::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $counts = [
            'all' => (int) $grouped->sum(),
            'published' => (int) ($grouped['published'] ?? 0),
            'pending' => (int) ($grouped['pending'] ?? 0),
            'draft' => (int) ($grouped['draft'] ?? 0),
            'rejected' => (int) ($grouped['rejected'] ?? 0),
        ];

        $categories = Category::orderBy('order')->get();
        $tags = Tag::orderBy('name')->get();

        return view('portal.admin.posts', compact(
            'posts',
            'counts',
            'statusFilter',
            'categoryFilter',
            'search',
            'categories',
            'tags'
        ));
    }

    public function moderatePost(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:published,pending,draft,rejected'],
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
            'is_featured' => ['nullable', 'boolean'],
            'is_breaking' => ['nullable', 'boolean'],
        ]);

        $status = $validated['status'];
        $approvedAt = $status === 'published' ? ($post->approved_at ?? now()) : $post->approved_at;

        $post->update([
            'status' => $status,
            'approved_at' => $approvedAt,
            'lifetime_minutes' => $approvedAt ? (int) $approvedAt->diffInMinutes(now()) : 0,
            'published_at' => ($status === 'published' && ! $post->published_at) ? now() : $post->published_at,
            'rejection_reason' => $status === 'rejected'
                ? ($validated['rejection_reason'] ?: 'Cần chỉnh sửa lại nội dung trước khi xuất bản.')
                : null,
            'is_featured' => $request->has('is_featured') ? $request->boolean('is_featured') : $post->is_featured,
            'is_breaking' => $request->has('is_breaking') ? $request->boolean('is_breaking') : $post->is_breaking,
        ]);

        app(RankingService::class)->refreshPostScores($post);
        if ($status === 'published') {
            app(NotificationDispatchService::class)->notifySubscribersForPublishedPost($post);
        }

        return back()->with('success', 'Đã cập nhật trạng thái bài viết "'.$post->title.'".');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:publish,draft,pending,reject,delete'],
            'ids' => ['required', 'string'],
        ]);

        $ids = array_values(array_unique(array_filter(array_map('intval', explode(',', $validated['ids'])))));
        if (empty($ids)) {
            return back()->with('error', 'Chưa chọn bài viết nào.');
        }

        $query = Post::whereIn('id', $ids);

        if ($validated['action'] === 'publish') {
            $now = now();
            (clone $query)->whereNull('published_at')->update(['published_at' => $now]);
            (clone $query)->whereNull('approved_at')->update(['approved_at' => $now]);
            $query->update(['status' => 'published', 'rejection_reason' => null]);
            Post::whereIn('id', $ids)->each(function (Post $p) use ($now) {
                if ($p->approved_at) {
                    $p->forceFill(['lifetime_minutes' => (int) $p->approved_at->diffInMinutes($now)])->saveQuietly();
                }
                app(RankingService::class)->refreshPostScores($p);
                app(NotificationDispatchService::class)->notifySubscribersForPublishedPost($p);
            });
        } elseif ($validated['action'] === 'delete') {
            $images = (clone $query)->pluck('image');
            foreach ($images as $img) {
                if ($img && str_starts_with($img, 'storage/uploads/')) {
                    Storage::disk('public')->delete(Str::after($img, 'storage/'));
                }
            }
            $query->delete();
        } else {
            $statusMap = ['draft' => 'draft', 'pending' => 'pending', 'reject' => 'rejected'];
            $query->update(['status' => $statusMap[$validated['action']]]);
            Post::whereIn('id', $ids)->each(fn (Post $p) => app(RankingService::class)->refreshPostScores($p));
        }

        return back()->with('success', 'Đã thực hiện thao tác hàng loạt cho '.count($ids).' bài viết.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'order' => ['nullable', 'integer'],
        ]);

        $defaultLang = Language::where('is_default', true)->first() ?? Language::first();
        if (! $defaultLang) {
            return back()->with('error', 'Hệ thống chưa có ngôn ngữ mặc định.');
        }

        $slug = SlugGenerator::unique(
            Category::class,
            ($validated['slug'] ?? null) ?: $validated['name'],
            null,
            'chuyen-muc'
        );

        Category::create([
            'language_id' => $defaultLang->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'order' => $validated['order'] ?? 0,
            'show_on_menu' => $request->boolean('show_on_menu', true),
            'show_on_home' => $request->boolean('show_on_home', true),
            'status' => true,
        ]);
        Cache::forget('huit.menu_categories');

        return back()->with('success', 'Đã tạo chuyên mục "'.$validated['name'].'".');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->posts()->exists()) {
            return back()->with('error', 'Không thể xóa chuyên mục đang có bài viết. Vui lòng chuyển bài viết sang chuyên mục khác trước.');
        }

        $category->delete();
        Cache::forget('huit.menu_categories');

        return back()->with('success', 'Đã xóa chuyên mục.');
    }

    public function storeTag(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $defaultLang = Language::where('is_default', true)->first() ?? Language::first();
        if (! $defaultLang) {
            return back()->with('error', 'Hệ thống chưa có ngôn ngữ mặc định.');
        }

        $slug = Str::slug($validated['name']) ?: 'tag-'.strtolower(Str::random(4));

        Tag::updateOrCreate(
            ['slug' => $slug],
            ['language_id' => $defaultLang->id, 'name' => $validated['name']]
        );

        return back()->with('success', 'Đã lưu thẻ "#'.$validated['name'].'".');
    }

    public function destroyTag(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return back()->with('success', 'Đã xóa thẻ.');
    }

    public function moderateComment(Request $request, Comment $comment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,pending,rejected'],
        ]);

        $comment->update(['status' => $validated['status']]);

        return back()->with('success', 'Đã cập nhật trạng thái bình luận.');
    }

    public function destroyComment(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Đã xóa bình luận.');
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'status' => ['required', 'in:active,pending,banned'],
        ]);

        $targetRole = Role::findOrFail($validated['role_id']);

        // Prevent demoting or banning oneself
        if ($user->id === $request->user()->id && ($targetRole->name !== UserRole::ADMIN->value || $validated['status'] !== 'active')) {
            return back()->with('error', 'Bạn không thể tự hạ quyền hoặc khóa tài khoản quản trị của chính mình.');
        }

        $user->update($validated);

        if ($targetRole->name === UserRole::AUTHOR->value) {
            AuthorProfile::updateOrCreate(
                ['user_id' => $user->id],
                ['is_approved' => true, 'designation' => $user->authorProfile?->designation ?? 'Biên tập viên cộng tác']
            );
        } elseif ($user->authorProfile) {
            $user->authorProfile->update(['is_approved' => $targetRole->name === UserRole::ADMIN->value]);
        }

        return back()->with('success', 'Đã cập nhật vai trò và trạng thái cho '.$user->name.'.');
    }

    public function markMessageRead(ContactMessage $message): RedirectResponse
    {
        $message->update(['is_read' => true]);

        return back()->with('success', 'Đã đánh dấu tin nhắn liên hệ là đã đọc.');
    }

    public function updateSettings(Request $request, SiteSettingsService $settingsService): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:150'],
            'site_tagline' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:150'],
            'contact_phone' => ['required', 'string', 'max:50'],
            'contact_address' => ['required', 'string', 'max:255'],
            'footer_description' => ['required', 'string', 'max:500'],
            'footer_copyright' => ['required', 'string', 'max:255'],
            'newsletter_kicker' => ['required', 'string', 'max:80'],
            'newsletter_title' => ['required', 'string', 'max:150'],
            'newsletter_desc' => ['required', 'string', 'max:300'],
            'about_title' => ['required', 'string', 'max:200'],
            'about_content' => ['required', 'string'],
            'privacy_title' => ['required', 'string', 'max:200'],
            'privacy_content' => ['required', 'string'],
        ]);

        $settingsService->updateMany([
            'site_name' => $validated['site_name'],
            'site_tagline' => $validated['site_tagline'],
            'contact_email' => $validated['contact_email'],
            'contact_phone' => $validated['contact_phone'],
            'contact_address' => $validated['contact_address'],
            'footer_description' => $validated['footer_description'],
            'footer_copyright' => $validated['footer_copyright'],
            'newsletter_kicker' => $validated['newsletter_kicker'],
            'newsletter_title' => $validated['newsletter_title'],
            'newsletter_desc' => $validated['newsletter_desc'],
        ]);

        $defaultLangId = Language::where('is_default', true)->value('id') ?? Language::value('id') ?? 1;

        CustomPage::updateOrCreate(
            ['slug' => 'about'],
            [
                'language_id' => $defaultLangId,
                'title' => $validated['about_title'],
                'content' => HtmlSanitizer::clean($validated['about_content']),
                'status' => true,
            ]
        );

        CustomPage::updateOrCreate(
            ['slug' => 'privacy-policy'],
            [
                'language_id' => $defaultLangId,
                'title' => $validated['privacy_title'],
                'content' => HtmlSanitizer::clean($validated['privacy_content']),
                'status' => true,
            ]
        );

        return back()->with('success', 'Đã lưu cấu hình Tòa soạn và cập nhật nội dung trang tĩnh!');
    }
}
