<?php

namespace App\Http\Controllers;

use App\Enums\PostStatus;
use App\Http\Requests\SavePostRequest;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Language;
use App\Models\Media;
use App\Models\Post;
use App\Models\Tag;
use App\Services\NotificationDispatchService;
use App\Services\RankingService;
use App\Support\HtmlSanitizer;
use App\Support\SlugGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthorPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $now = now();

        $publishedPosts = Post::with('category:id,name')
            ->withCount(['bookmarks', 'comments'])
            ->where('user_id', $user->id)
            ->where('status', PostStatus::PUBLISHED->value)
            ->get([
                'id', 'category_id', 'title', 'slug', 'image',
                'views_count', 'hot_score', 'quality_score', 'published_at', 'created_at',
            ]);

        $authorPostIds = Post::where('user_id', $user->id)->pluck('id');
        $allBookmarks = Bookmark::whereIn('post_id', $authorPostIds)->get(['id', 'post_id', 'created_at']);
        $allComments = Comment::whereIn('post_id', $authorPostIds)->get(['id', 'post_id', 'created_at']);

        // Determine available years across published posts, bookmarks, and comments
        $yearsSet = collect([$now->year]);
        foreach ($publishedPosts as $post) {
            $ref = $post->published_at ?? $post->created_at;
            if ($ref) {
                $yearsSet->push($ref->year);
            }
        }
        foreach ($allBookmarks as $bm) {
            if ($bm->created_at) {
                $yearsSet->push($bm->created_at->year);
            }
        }
        foreach ($allComments as $cm) {
            if ($cm->created_at) {
                $yearsSet->push($cm->created_at->year);
            }
        }
        $availableYears = $yearsSet->unique()->sortDesc()->values()->all();
        $selectedYear = (int) $request->input('year', $now->year);
        if (! in_array($selectedYear, $availableYears, true)) {
            $selectedYear = $now->year;
        }

        // Monthly breakdown (T1 - T12) for selected year
        $monthlyPosts = array_fill(1, 12, 0);
        $monthlyViews = array_fill(1, 12, 0);
        $monthlyLikes = array_fill(1, 12, 0);
        $monthlyComments = array_fill(1, 12, 0);

        // Yearly summary map
        $yearlyMap = [];
        foreach (array_reverse($availableYears) as $yr) {
            $yearlyMap[$yr] = ['year' => $yr, 'posts' => 0, 'views' => 0, 'likes' => 0, 'comments' => 0];
        }

        $yearPublishedCount = 0;
        $thisMonthPosts = 0;
        $thisMonthViews = 0;
        $thisMonthLikes = 0;
        $thisMonthComments = 0;

        foreach ($publishedPosts as $post) {
            $ref = $post->published_at ?? $post->created_at;
            if (! $ref) {
                continue;
            }
            $yr = $ref->year;
            $mo = $ref->month;
            $views = (int) $post->views_count;

            if (isset($yearlyMap[$yr])) {
                $yearlyMap[$yr]['posts']++;
                $yearlyMap[$yr]['views'] += $views;
            }
            if ($yr === $selectedYear) {
                $yearPublishedCount++;
                $monthlyPosts[$mo]++;
                $monthlyViews[$mo] += $views;
            }
            if ($yr === $now->year && $mo === $now->month) {
                $thisMonthPosts++;
                $thisMonthViews += $views;
            }
        }

        foreach ($allBookmarks as $bm) {
            if (! $bm->created_at) {
                continue;
            }
            $yr = $bm->created_at->year;
            $mo = $bm->created_at->month;
            if (isset($yearlyMap[$yr])) {
                $yearlyMap[$yr]['likes']++;
            }
            if ($yr === $selectedYear) {
                $monthlyLikes[$mo]++;
            }
            if ($yr === $now->year && $mo === $now->month) {
                $thisMonthLikes++;
            }
        }

        foreach ($allComments as $cm) {
            if (! $cm->created_at) {
                continue;
            }
            $yr = $cm->created_at->year;
            $mo = $cm->created_at->month;
            if (isset($yearlyMap[$yr])) {
                $yearlyMap[$yr]['comments']++;
            }
            if ($yr === $selectedYear) {
                $monthlyComments[$mo]++;
            }
            if ($yr === $now->year && $mo === $now->month) {
                $thisMonthComments++;
            }
        }

        $totalPublished = $publishedPosts->count();
        $totalViews = (int) $publishedPosts->sum('views_count');

        $stats = [
            'total_views' => $totalViews,
            'avg_views' => $totalPublished > 0 ? (int) round($totalViews / $totalPublished) : 0,
            'this_month_views' => $thisMonthViews,
            'total_likes' => $allBookmarks->count(),
            'this_month_likes' => $thisMonthLikes,
            'total_comments' => $allComments->count(),
            'this_month_comments' => $thisMonthComments,
            'total_published' => $totalPublished,
            'year_published' => $yearPublishedCount,
            'this_month_published' => $thisMonthPosts,
        ];

        $monthlyAnalytics = [
            'labels' => ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
            'posts' => array_values($monthlyPosts),
            'views' => array_values($monthlyViews),
            'likes' => array_values($monthlyLikes),
            'comments' => array_values($monthlyComments),
        ];

        $yearlyAnalytics = array_values($yearlyMap);

        $categoryBreakdown = $publishedPosts
            ->groupBy(fn ($p) => $p->category?->name ?? 'Chưa phân loại')
            ->map(fn ($group, $name) => [
                'name' => $name,
                'posts' => $group->count(),
                'views' => (int) $group->sum('views_count'),
            ])
            ->sortByDesc('views')
            ->values()
            ->all();

        $topPosts = $publishedPosts
            ->sortByDesc('views_count')
            ->take(5)
            ->values();

        $recentComments = Comment::with(['post:id,title,slug', 'user:id,name,avatar'])
            ->whereIn('post_id', $authorPostIds)
            ->latest()
            ->take((int) config('huit.limits.author_recent_comments', 6))
            ->get();

        return view('portal.author.dashboard', compact(
            'user',
            'stats',
            'selectedYear',
            'availableYears',
            'monthlyAnalytics',
            'yearlyAnalytics',
            'categoryBreakdown',
            'topPosts',
            'recentComments'
        ));
    }

    public function posts(Request $request): View
    {
        $user = $request->user();
        $statusFilter = $request->input('status', 'all');
        $categoryFilter = $request->input('category_id');
        $search = trim((string) $request->input('search', ''));

        $query = Post::with(['category', 'language', 'tags'])
            ->where('user_id', $user->id);

        if (in_array($statusFilter, ['published', 'pending', 'draft', 'rejected'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($categoryFilter) {
            $query->where('category_id', $categoryFilter);
        }

        if ($search !== '') {
            $query->where('title', 'like', "%{$search}%");
        }

        $posts = $query->latest()->paginate((int) config('huit.limits.portal_posts_per_page', 10))->withQueryString();
        $categories = Category::where('status', true)->orderBy('order')->get(['id', 'name']);

        $grouped = Post::where('user_id', $user->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $counts = [
            'all' => (int) $grouped->sum(),
            'published' => (int) ($grouped['published'] ?? 0),
            'pending' => (int) ($grouped['pending'] ?? 0),
            'draft' => (int) ($grouped['draft'] ?? 0),
            'rejected' => (int) ($grouped['rejected'] ?? 0),
        ];

        return view('portal.author.posts', compact('posts', 'counts', 'statusFilter', 'categoryFilter', 'search', 'categories'));
    }

    public function bulkPosts(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:pending,draft,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ], [
            'action.required' => 'Vui lòng chọn hành động cần thực hiện.',
            'ids.required' => 'Vui lòng chọn ít nhất một bài viết.',
        ]);

        $posts = Post::where('user_id', $request->user()->id)
            ->whereIn('id', $validated['ids'])
            ->get();

        if ($posts->isEmpty()) {
            return back()->with('error', 'Không có bài viết hợp lệ nào được chọn.');
        }

        if ($validated['action'] === 'delete') {
            foreach ($posts as $post) {
                $this->deleteUploadedFile($post->image);
                $post->delete();
            }

            return back()->with('success', 'Đã xóa '.$posts->count().' bài viết.');
        }

        $targetStatus = $validated['action'] === 'pending' ? PostStatus::PENDING->value : PostStatus::DRAFT->value;
        Post::where('user_id', $request->user()->id)
            ->whereIn('id', $posts->pluck('id'))
            ->update(['status' => $targetStatus]);

        return back()->with('success', 'Đã cập nhật trạng thái cho '.$posts->count().' bài viết.');
    }

    public function create(): View
    {
        return view('portal.author.create-post', array_merge(
            ['post' => null],
            $this->formSelectOptions()
        ));
    }

    public function store(SavePostRequest $request): RedirectResponse
    {
        $post = $this->persistPost($request);
        $user = $request->user();

        $message = $post->status === 'pending'
            ? 'Đã gửi bài viết vào hàng đợi chờ Quản trị viên duyệt.'
            : ($post->status === 'published' ? 'Đã xuất bản bài viết!' : 'Đã lưu bài viết dưới dạng Bản nháp.');

        if ($request->input('submit_action') === 'save_new') {
            return redirect()->route('author.posts.create')->with('success', $message.' Bạn có thể soạn tiếp bài mới.');
        }

        return redirect()->route($user->isAdmin() ? 'admin.posts' : 'author.posts')
            ->with('success', $message);
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('portal.author.create-post', array_merge(
            ['post' => $post],
            $this->formSelectOptions()
        ));
    }

    public function update(SavePostRequest $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);

        $updated = $this->persistPost($request, $post);

        return redirect()->route($request->user()->isAdmin() ? 'admin.posts' : 'author.posts')
            ->with('success', 'Đã cập nhật bài viết "'.$updated->title.'".');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $this->deleteUploadedFile($post->image);
        $post->delete();

        return back()->with('success', 'Đã xóa bài viết.');
    }

    /**
     * Handle inline image uploads from the CKEditor 5 rich text editor.
     */
    public function uploadEditorImage(Request $request): JsonResponse
    {
        $request->validate([
            'upload' => ['required', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:4096'],
        ], [
            'upload.required' => 'Vui lòng chọn tệp ảnh hợp lệ.',
            'upload.image' => 'Tệp tải lên phải là hình ảnh.',
            'upload.mimes' => 'Chỉ hỗ trợ ảnh JPG, PNG, WEBP hoặc GIF.',
            'upload.max' => 'Kích thước ảnh tối đa là 4MB.',
        ]);

        $file = $request->file('upload');
        $storedPath = $file->store('uploads/posts/content', 'public');
        $publicPath = 'storage/' . $storedPath;

        Media::create([
            'user_id' => $request->user()->id,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $publicPath,
            'file_size' => $file->getSize(),
            'file_type' => 'image',
            'mime_type' => $file->getMimeType() ?? 'image/jpeg',
            'alt_text' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
        ]);

        return response()->json([
            'url' => '/' . $publicPath,
        ]);
    }

    private function persistPost(SavePostRequest $request, ?Post $existing = null): Post
    {
        $validated = $request->validated();
        $user = $request->user();

        // Enforce editorial workflow: non-admins cannot directly publish new/pending/rejected posts
        $status = $validated['status'];
        if (! $user->isAdmin() && $status === 'published') {
            $status = ($existing && $existing->status === 'published') ? 'published' : 'pending';
        }

        $slug = SlugGenerator::unique(
            Post::class,
            ($validated['slug'] ?? null) ?: $validated['title'],
            $existing?->id,
            'bai-viet'
        );

        $imagePath = $existing?->image ?? config('huit.defaults.post_image', 'assets/img/newsroom.jpg');
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $storedPath = $file->store('uploads/posts', 'public');
            $newImagePath = 'storage/'.$storedPath;

            $this->deleteUploadedFile($existing?->image);
            $imagePath = $newImagePath;

            Media::create([
                'user_id' => $user->id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $imagePath,
                'file_size' => $file->getSize(),
                'file_type' => 'image',
                'mime_type' => $file->getMimeType() ?? 'image/jpeg',
                'alt_text' => $validated['title'],
            ]);
        }

        $cleanContent = HtmlSanitizer::clean($validated['content']);
        $cleanSummary = trim(html_entity_decode(strip_tags((string) ($validated['summary'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $hasVideo = ! empty($validated['video_url']);

        $approvedAt = ($status === 'published' && $user->isAdmin())
            ? ($existing?->approved_at ?? now())
            : $existing?->approved_at;

        $payload = [
            'language_id' => $validated['language_id'],
            'category_id' => $validated['category_id'],
            'post_type' => $hasVideo ? 'video' : ($validated['post_type'] ?? 'article'),
            'title' => $validated['title'],
            'slug' => $slug,
            'summary' => $cleanSummary !== '' ? $cleanSummary : Str::limit(trim(html_entity_decode(strip_tags($cleanContent), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 180),
            'content' => $cleanContent,
            'image' => $imagePath,
            'video_type' => $hasVideo ? 'embed' : 'none',
            'video_url' => $validated['video_url'] ?? null,
            'is_featured' => $user->isAdmin() ? $request->boolean('is_featured') : ($existing?->is_featured ?? false),
            'is_breaking' => $user->isAdmin() ? $request->boolean('is_breaking') : ($existing?->is_breaking ?? false),
            'is_slider' => $user->isAdmin() ? $request->boolean('is_slider') : ($existing?->is_slider ?? false),
            'is_recommended' => $request->boolean('is_recommended'),
            'status' => $status,
            'approved_at' => $approvedAt,
            'lifetime_minutes' => $approvedAt ? (int) $approvedAt->diffInMinutes(now()) : 0,
            'rejection_reason' => $status === 'pending' ? null : $existing?->rejection_reason,
            'published_at' => ($status === 'published' && ! $existing?->published_at) ? now() : $existing?->published_at,
            'meta_title' => ($validated['meta_title'] ?? null) ?: $validated['title'],
            'meta_description' => ($validated['meta_description'] ?? null) ?: ($validated['summary'] ?? ''),
            'meta_keywords' => $validated['meta_keywords'] ?? null,
        ];

        if ($existing) {
            $existing->update($payload);
            $post = $existing;
        } else {
            $payload['user_id'] = $user->id;
            $post = Post::create($payload);
        }

        $post->tags()->sync($validated['tags'] ?? []);
        app(RankingService::class)->refreshPostScores($post);
        if ($status === 'published') {
            app(NotificationDispatchService::class)->notifySubscribersForPublishedPost($post);
        }

        return $post;
    }

    private function deleteUploadedFile(?string $imagePath): void
    {
        if (! $imagePath || ! str_starts_with($imagePath, 'storage/uploads/')) {
            return;
        }

        $relativePath = Str::after($imagePath, 'storage/');
        Storage::disk('public')->delete($relativePath);
    }

    /**
     * @return array{categories: \Illuminate\Database\Eloquent\Collection, tags: \Illuminate\Database\Eloquent\Collection, languages: \Illuminate\Database\Eloquent\Collection}
     */
    private function formSelectOptions(): array
    {
        return [
            'categories' => Category::where('status', true)->orderBy('order')->get(),
            'tags' => Tag::orderBy('name')->get(),
            'languages' => Language::where('status', true)->get(),
        ];
    }
}
