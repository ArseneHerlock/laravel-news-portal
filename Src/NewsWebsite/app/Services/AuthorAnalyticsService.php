<?php

namespace App\Services;

use App\Enums\PostStatus;
use App\Models\Bookmark;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class AuthorAnalyticsService
{
    /**
     * Build dashboard KPIs, monthly/yearly chart series, top posts, and recent comments for an author.
     *
     * @return array<string, mixed>
     */
    public function forAuthor(User $user, mixed $requestedYear = null): array
    {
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
        $bookmarks = Bookmark::whereIn('post_id', $authorPostIds)->get(['id', 'post_id', 'created_at']);
        $comments = Comment::whereIn('post_id', $authorPostIds)->get(['id', 'post_id', 'created_at']);

        $availableYears = $this->collectYears($now->year, $publishedPosts, $bookmarks, $comments);
        $selectedYear = in_array((int) $requestedYear, $availableYears, true)
            ? (int) $requestedYear
            : $now->year;

        $yearlyMap = [];
        foreach (array_reverse($availableYears) as $year) {
            $yearlyMap[$year] = ['year' => $year, 'posts' => 0, 'views' => 0, 'likes' => 0, 'comments' => 0];
        }

        $monthlyPosts = array_fill(1, 12, 0);
        $monthlyViews = array_fill(1, 12, 0);
        $yearPublished = 0;
        $thisMonthPosts = 0;
        $thisMonthViews = 0;

        foreach ($publishedPosts as $post) {
            $ref = $post->published_at ?? $post->created_at;
            if (! $ref) {
                continue;
            }
            $views = (int) $post->views_count;
            if (isset($yearlyMap[$ref->year])) {
                $yearlyMap[$ref->year]['posts']++;
                $yearlyMap[$ref->year]['views'] += $views;
            }
            if ($ref->year === $selectedYear) {
                $yearPublished++;
                $monthlyPosts[$ref->month]++;
                $monthlyViews[$ref->month] += $views;
            }
            if ($ref->year === $now->year && $ref->month === $now->month) {
                $thisMonthPosts++;
                $thisMonthViews += $views;
            }
        }

        [$monthlyLikes, $thisMonthLikes] = $this->aggregateEvents($bookmarks, 'likes', $selectedYear, $now, $yearlyMap);
        [$monthlyComments, $thisMonthComments] = $this->aggregateEvents($comments, 'comments', $selectedYear, $now, $yearlyMap);

        $totalPublished = $publishedPosts->count();
        $totalViews = (int) $publishedPosts->sum('views_count');

        return [
            'user' => $user,
            'selectedYear' => $selectedYear,
            'availableYears' => $availableYears,
            'stats' => [
                'total_views' => $totalViews,
                'avg_views' => $totalPublished > 0 ? (int) round($totalViews / $totalPublished) : 0,
                'this_month_views' => $thisMonthViews,
                'total_likes' => $bookmarks->count(),
                'this_month_likes' => $thisMonthLikes,
                'total_comments' => $comments->count(),
                'this_month_comments' => $thisMonthComments,
                'total_published' => $totalPublished,
                'year_published' => $yearPublished,
                'this_month_published' => $thisMonthPosts,
            ],
            'monthlyAnalytics' => [
                'labels' => ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                'posts' => array_values($monthlyPosts),
                'views' => array_values($monthlyViews),
                'likes' => array_values($monthlyLikes),
                'comments' => array_values($monthlyComments),
            ],
            'yearlyAnalytics' => array_values($yearlyMap),
            'categoryBreakdown' => $publishedPosts
                ->groupBy(fn ($p) => $p->category?->name ?? 'Chưa phân loại')
                ->map(fn ($group, $name) => [
                    'name' => $name,
                    'posts' => $group->count(),
                    'views' => (int) $group->sum('views_count'),
                ])
                ->sortByDesc('views')
                ->values()
                ->all(),
            'topPosts' => $publishedPosts->sortByDesc('views_count')->take(5)->values(),
            'recentComments' => Comment::with(['post:id,title,slug', 'user:id,name,avatar'])
                ->whereIn('post_id', $authorPostIds)
                ->latest()
                ->take((int) config('huit.limits.author_recent_comments', 6))
                ->get(),
        ];
    }

    /**
     * @return list<int>
     */
    private function collectYears(int $currentYear, Collection $posts, Collection $bookmarks, Collection $comments): array
    {
        $years = collect([$currentYear]);

        foreach ($posts as $post) {
            $ref = $post->published_at ?? $post->created_at;
            if ($ref) {
                $years->push($ref->year);
            }
        }
        foreach ([$bookmarks, $comments] as $events) {
            foreach ($events as $item) {
                if ($item->created_at) {
                    $years->push($item->created_at->year);
                }
            }
        }

        return $years->unique()->sortDesc()->values()->all();
    }

    /**
     * @param  array<int, array<string, int>>  $yearlyMap
     * @return array{0: array<int, int>, 1: int}
     */
    private function aggregateEvents(
        Collection $events,
        string $metricKey,
        int $selectedYear,
        CarbonInterface $now,
        array &$yearlyMap
    ): array {
        $monthly = array_fill(1, 12, 0);
        $thisMonth = 0;

        foreach ($events as $item) {
            if (! $item->created_at) {
                continue;
            }
            $yr = $item->created_at->year;
            $mo = $item->created_at->month;

            if (isset($yearlyMap[$yr])) {
                $yearlyMap[$yr][$metricKey]++;
            }
            if ($yr === $selectedYear) {
                $monthly[$mo]++;
            }
            if ($yr === $now->year && $mo === $now->month) {
                $thisMonth++;
            }
        }

        return [$monthly, $thisMonth];
    }
}
