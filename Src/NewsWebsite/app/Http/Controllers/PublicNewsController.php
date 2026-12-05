<?php

namespace App\Http\Controllers;

use App\Enums\PostStatus;
use App\Enums\UserRole;
use App\Models\Advertisement;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\CustomPage;
use App\Models\Newsletter;
use App\Models\Post;
use App\Models\PostVote;
use App\Models\Subscription;
use App\Models\Tag;
use App\Models\User;
use App\Services\NotificationDispatchService;
use App\Services\RankingService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PublicNewsController extends Controller
{
    public function index(Request $request): View
    {
        $this->syncLifetimesOncePerMinute();
        $postsQuery = Post::with(['category', 'author'])->published();

        // Featured: Editorial pins first, ranked dynamically by Reddit Hot Score
        $featuredLimit = (int) config('huit.limits.home_featured', 5);
        $featuredPosts = (clone $postsQuery)
            ->orderByDesc('is_featured')
            ->orderByDesc('hot_score')
            ->latest('published_at')
            ->take($featuredLimit)
            ->get();

        // Breaking: Active breaking pins (or newest 72h fallback) ordered by Reddit Hot Score
        $breakingLimit = (int) config('huit.limits.home_breaking', 5);
        $breakingPosts = (clone $postsQuery)
            ->where('is_breaking', true)
            ->orderByDesc('hot_score')
            ->latest('published_at')
            ->take($breakingLimit)
            ->get();
        if ($breakingPosts->isEmpty()) {
            $breakingPosts = (clone $postsQuery)
                ->orderByDesc('hot_score')
                ->latest('published_at')
                ->take($breakingLimit)
                ->get();
        }

        $latestPosts = (clone $postsQuery)->latest('published_at')->take((int) config('huit.limits.home_latest', 8))->get();
        $popularPosts = (clone $postsQuery)->orderByDesc('views_count')->take((int) config('huit.limits.home_popular', 6))->get();

        // Recommended: User category affinity (bookmarks + session history) + Wilson Score quality ranking
        $recLimit = (int) config('huit.limits.home_recommended', 6);
        $preferredCatIds = $this->preferredCategoryIds($request);
        $recommendedPosts = collect();
        if (! empty($preferredCatIds)) {
            $recommendedPosts = (clone $postsQuery)
                ->whereIn('category_id', $preferredCatIds)
                ->orderByDesc('quality_score')
                ->orderByDesc('hot_score')
                ->take($recLimit)
                ->get();
        }
        if ($recommendedPosts->count() < $recLimit) {
            $remaining = (clone $postsQuery)
                ->whereNotIn('id', $recommendedPosts->pluck('id'))
                ->orderByDesc('quality_score')
                ->orderByDesc('is_recommended')
                ->orderByDesc('hot_score')
                ->take($recLimit - $recommendedPosts->count())
                ->get();
            $recommendedPosts = $recommendedPosts->concat($remaining);
        }

        $categories = Category::withCount(['posts' => fn ($q) => $q->where('status', PostStatus::PUBLISHED->value)])
            ->where('status', true)
            ->orderBy('order')
            ->get();

        $tags = Tag::withCount(['posts' => fn ($q) => $q->where('status', PostStatus::PUBLISHED->value)])->get();
        $bannerAd = Advertisement::where('status', true)->first();

        return view('public.index', compact(
            'featuredPosts',
            'breakingPosts',
            'latestPosts',
            'popularPosts',
            'recommendedPosts',
            'categories',
            'tags',
            'bannerAd'
        ));
    }

    public function blogs(Request $request): View
    {
        $this->syncLifetimesOncePerMinute();
        $query = Post::with(['category', 'author', 'tags'])
            ->withCount(['upvotes', 'downvotes'])
            ->published();

        $activeCategory = null;
        if ($request->filled('category')) {
            $activeCategory = Category::where('slug', $request->string('category'))->first();
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        $activeTag = null;
        if ($request->filled('tag')) {
            $activeTag = Tag::where('slug', $request->string('tag'))->first();
            if ($activeTag) {
                $query->whereHas('tags', fn ($q) => $q->where('tags.id', $activeTag->id));
            }
        }

        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $sort = $request->input('sort', 'latest');
        if ($sort === 'popular') {
            $query->orderByDesc('views_count');
        } elseif ($sort === 'hot') {
            $query->orderByDesc('hot_score')->latest('published_at');
        } elseif ($sort === 'best') {
            $query->orderByDesc('quality_score')->orderByDesc('views_count');
        } else {
            $query->latest('published_at')->latest('id');
        }

        $posts = $query->paginate((int) config('huit.limits.blogs_per_page', 6))->withQueryString();
        $tags = Tag::all();
        $isFollowingCategory = $activeCategory ? $this->isFollowing($request, Category::class, $activeCategory->id) : false;

        return view('public.blogs', array_merge(
            compact('posts', 'tags', 'activeCategory', 'activeTag', 'search', 'sort', 'isFollowingCategory'),
            $this->sidebarData()
        ));
    }

    public function show(Request $request, ?string $slug = null): View
    {
        $postQuery = Post::with(['category', 'author.authorProfile', 'tags', 'approvedComments.user', 'approvedComments.replies.user']);

        $post = $slug
            ? $postQuery->where('slug', $slug)->firstOrFail()
            : $postQuery->published()->latest('published_at')->firstOrFail();

        abort_unless(Gate::allows('view', $post), 404);

        if ($post->status === PostStatus::PUBLISHED->value) {
            if ($post->approved_at) {
                $post->forceFill([
                    'lifetime_minutes' => (int) $post->approved_at->diffInMinutes(now()),
                ])->saveQuietly();
            }
            $viewedPosts = $request->session()->get('viewed_posts', []);
            if (! in_array($post->id, $viewedPosts, true)) {
                $post->increment('views_count');
                $post->refresh();
                $request->session()->put('viewed_posts', array_slice(array_merge($viewedPosts, [$post->id]), -100));
            }
        }

        $previousPost = Post::published()->where('id', '<', $post->id)->orderByDesc('id')->first();
        $nextPost = Post::published()->where('id', '>', $post->id)->orderBy('id')->first();
        $relatedPosts = Post::with(['category', 'author'])
            ->published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->orderByDesc('quality_score')
            ->orderByDesc('hot_score')
            ->take((int) config('huit.limits.related_posts', 3))
            ->get();

        $isBookmarked = $request->user()
            ? Bookmark::where('user_id', $request->user()->id)->where('post_id', $post->id)->exists()
            : false;
        $upvotesCount = $post->upvotes()->count();
        $downvotesCount = $post->downvotes()->count();
        $userVote = $request->user()
            ? PostVote::where('user_id', $request->user()->id)->where('post_id', $post->id)->value('vote')
            : null;
        $isFollowingAuthor = $post->author ? $this->isFollowing($request, User::class, $post->author->id) : false;
        $isFollowingCategory = $post->category ? $this->isFollowing($request, Category::class, $post->category->id) : false;

        return view('public.blog-details', array_merge(
            compact('post', 'previousPost', 'nextPost', 'relatedPosts', 'isBookmarked', 'upvotesCount', 'downvotesCount', 'userVote', 'isFollowingAuthor', 'isFollowingCategory'),
            $this->sidebarData($post->id)
        ));
    }

    public function author(Request $request, ?string $username = null): View
    {
        $author = $username
            ? User::with(['authorProfile', 'role'])->where('username', $username)->firstOrFail()
            : User::with(['authorProfile', 'role'])->whereHas('role', fn ($q) => $q->whereIn('name', UserRole::editorialValues()))->firstOrFail();

        $posts = Post::with(['category', 'tags'])
            ->published()
            ->where('user_id', $author->id)
            ->latest('published_at')
            ->paginate((int) config('huit.limits.author_posts_per_page', 6));

        $isFollowingAuthor = $this->isFollowing($request, User::class, $author->id);
        $followersCount = Subscription::where('is_active', true)
            ->where('followable_type', User::class)
            ->where('followable_id', $author->id)
            ->count();

        return view('public.author', array_merge(
            compact('author', 'posts', 'isFollowingAuthor', 'followersCount'),
            $this->sidebarData()
        ));
    }

    public function about(): View
    {
        $teamMembers = User::with(['authorProfile', 'role'])
            ->withCount(['posts' => fn ($q) => $q->where('status', PostStatus::PUBLISHED->value)])
            ->whereHas('role', fn ($q) => $q->whereIn('name', UserRole::editorialValues()))
            ->get();

        $stats = [
            'published_posts' => Post::published()->count(),
            'total_views' => Post::published()->sum('views_count'),
            'categories_count' => Category::where('status', true)->count(),
            'authors_count' => $teamMembers->count(),
        ];

        $page = CustomPage::where('slug', 'about')->first();

        return view('public.about', compact('teamMembers', 'stats', 'page'));
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $subject = $validated['subject'] ?: 'Liên hệ chung'.($validated['phone'] ? ' ('.$validated['phone'].')' : '');

        $contactMessage = ContactMessage::create([
            'user_id' => $request->user()?->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $subject,
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        app(NotificationDispatchService::class)->sendContactFeedback($contactMessage);

        return back()->with('success', 'Cảm ơn bạn! Góp ý đã được lưu cho Quản trị viên và gửi về email Tòa soạn.');
    }

    public function subscribeNewsletter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        Newsletter::updateOrCreate(
            ['email' => $validated['email']],
            ['token' => Str::random(32), 'status' => true]
        );

        return back()->with('success', 'Bạn đã đăng ký nhận bản tin hằng ngày thành công!');
    }

    public function storeComment(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->status === 'published', 404);

        $validated = $request->validate([
            'comment' => ['required', 'string', 'min:3', 'max:2000'],
            'parent_id' => [
                'nullable',
                Rule::exists('comments', 'id')->where('post_id', $post->id),
            ],
        ]);

        $user = $request->user();
        abort_if($user->status === 'banned', 403);

        // Auto-approve comments from Admin/Author or active users for smooth interaction, while allowing Admin moderation
        $status = ($user->isAdmin() || $user->isAuthor() || $user->status === 'active') ? 'approved' : 'pending';

        Comment::create([
            'post_id' => $post->id,
            'user_id' => $user->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'comment' => $validated['comment'],
            'status' => $status,
        ]);

        return back()->with('success', $status === 'approved'
            ? 'Bình luận của bạn đã được đăng!'
            : 'Bình luận của bạn đã được gửi và đang chờ kiểm duyệt.');
    }

    public function toggleBookmark(Request $request, Post $post): RedirectResponse
    {
        $user = $request->user();
        $existing = Bookmark::where('user_id', $user->id)->where('post_id', $post->id)->first();

        if ($existing) {
            $existing->delete();

            return back()->with('success', 'Đã bỏ bài viết khỏi danh sách đọc sau.');
        }

        Bookmark::create([
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);

        return back()->with('success', 'Đã lưu bài viết vào danh sách đọc!');
    }

    public function toggleVote(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->status === PostStatus::PUBLISHED->value, 404);

        $validated = $request->validate([
            'vote' => ['required', 'integer', 'in:1,-1'],
        ]);

        $user = $request->user();
        abort_if($user->status === 'banned', 403);

        $voteValue = (int) $validated['vote'];
        $existing = PostVote::where('user_id', $user->id)->where('post_id', $post->id)->first();

        if ($existing && $existing->vote === $voteValue) {
            $existing->delete();
            app(RankingService::class)->refreshPostScores($post);

            return back()->with('success', 'Đã hủy bình chọn bài viết.');
        }

        PostVote::updateOrCreate(
            ['user_id' => $user->id, 'post_id' => $post->id],
            ['vote' => $voteValue]
        );
        app(RankingService::class)->refreshPostScores($post);

        return back()->with('success', $voteValue === PostVote::UPVOTE
            ? 'Đã Upvote bài viết!'
            : 'Đã Downvote bài viết.');
    }

    public function privacyPolicy(): View
    {
        $page = CustomPage::where('slug', 'privacy-policy')->first();

        return view('public.privacy-policy', compact('page'));
    }

    public function rssFeed(): Response
    {
        $posts = Post::with(['category', 'author'])->published()->latest('published_at')->take((int) config('huit.limits.rss_feed', 20))->get();

        $xml = view('public.rss', compact('posts'))->render();

        return response($xml, 200, ['Content-Type' => 'application/rss+xml; charset=UTF-8']);
    }

    /**
     * @return array{categories: Collection, recentPosts: Collection}
     */
    private function sidebarData(?int $excludePostId = null): array
    {
        $categories = Category::withCount(['posts' => fn ($q) => $q->where('status', PostStatus::PUBLISHED->value)])
            ->where('status', true)
            ->orderBy('order')
            ->get();

        $recentPosts = Post::with('category')
            ->published()
            ->when($excludePostId, fn ($q) => $q->where('id', '!=', $excludePostId))
            ->latest('published_at')
            ->take((int) config('huit.limits.sidebar_recent', 4))
            ->get();

        return compact('categories', 'recentPosts');
    }

    /**
     * Infer preferred categories from signed-in bookmarks and current reading session history.
     *
     * @return list<int>
     */
    private function preferredCategoryIds(Request $request): array
    {
        $postIds = [];

        if ($request->user()) {
            $postIds = Bookmark::where('user_id', $request->user()->id)
                ->latest()
                ->take(20)
                ->pluck('post_id')
                ->all();
        }

        $sessionViewed = array_map('intval', (array) $request->session()->get('viewed_posts', []));
        $combinedIds = array_values(array_unique(array_merge($postIds, $sessionViewed)));

        if (empty($combinedIds)) {
            return [];
        }

        return Post::published()
            ->whereIn('id', $combinedIds)
            ->pluck('category_id')
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function syncLifetimesOncePerMinute(): void
    {
        Cache::remember('huit_post_lifetimes_synced', 60, function (): bool {
            Post::syncApprovedLifetimes();

            return true;
        });
    }

    private function isFollowing(Request $request, string $followableType, int $followableId): bool
    {
        $user = $request->user();
        if (! $user) {
            return false;
        }

        return Subscription::where('is_active', true)
            ->where('email', mb_strtolower($user->email))
            ->where('followable_type', $followableType)
            ->where('followable_id', $followableId)
            ->exists();
    }
}
