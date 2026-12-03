<?php

namespace App\Services;

use App\Enums\PostStatus;
use App\Models\Post;
use Carbon\CarbonInterface;

class RankingService
{
    /**
     * Classic Reddit "Hot" ranking algorithm:
     * score = log10(max(|s|, 1)) + (sign(s) * (epoch_seconds - epoch_offset)) / 45000.
     */
    public function redditHotScore(int $netEngagement, CarbonInterface $publishedAt): float
    {
        $epoch = (int) config('huit.ranking.reddit_epoch', 1134028003);
        $decay = max(1, (int) config('huit.ranking.reddit_decay_seconds', 45000));

        $order = log10(max(abs($netEngagement), 1));
        $sign = $netEngagement <=> 0;
        $seconds = $publishedAt->getTimestamp() - $epoch;

        return round($order + (($sign * $seconds) / $decay), 7);
    }

    /**
     * Evan Miller's Wilson Score Lower Bound (95% confidence interval by default).
     * Prevents small-sample items (e.g. 1/1 = 100%) from outranking proven high-volume items.
     */
    public function wilsonScore(int $positives, int $totalTrials, ?float $z = null): float
    {
        if ($totalTrials <= 0 || $positives <= 0) {
            return 0.0;
        }

        $z ??= (float) config('huit.ranking.wilson_z', 1.96);
        $p = min(1.0, $positives / $totalTrials);
        $z2 = $z * $z;
        $n = (float) $totalTrials;

        $numerator = $p + ($z2 / (2 * $n)) - $z * sqrt((($p * (1 - $p)) + ($z2 / (4 * $n))) / $n);
        $denominator = 1 + ($z2 / $n);

        return round(max(0.0, $numerator / $denominator), 7);
    }

    /**
     * Recompute and persist hot_score and quality_score for a single post from DB signals.
     */
    public function refreshPostScores(Post $post): Post
    {
        if ($post->status !== PostStatus::PUBLISHED->value) {
            if ((float) $post->hot_score !== 0.0 || (float) $post->quality_score !== 0.0) {
                $post->forceFill(['hot_score' => 0, 'quality_score' => 0])->saveQuietly();
            }

            return $post;
        }

        $views = max(0, (int) $post->views_count);
        $bookmarks = $post->bookmarks()->count();
        $comments = $post->comments()->where('status', 'approved')->count();
        $refDate = $post->published_at ?? $post->created_at ?? now();

        $post->forceFill($this->calculateScores($views, $bookmarks, $comments, $refDate))->saveQuietly();

        return $post;
    }

    /**
     * Recalculate scores for all posts in the database (used after seeding or backfill).
     */
    public function refreshAllScores(): int
    {
        $count = 0;
        Post::withCount([
            'bookmarks',
            'comments as approved_comments_count' => fn ($q) => $q->where('status', 'approved'),
        ])->chunkById(100, function ($posts) use (&$count) {
            foreach ($posts as $post) {
                if ($post->status !== PostStatus::PUBLISHED->value) {
                    $post->forceFill(['hot_score' => 0, 'quality_score' => 0])->saveQuietly();
                    $count++;

                    continue;
                }

                $refDate = $post->published_at ?? $post->created_at ?? now();
                $scores = $this->calculateScores(
                    max(0, (int) $post->views_count),
                    (int) $post->bookmarks_count,
                    (int) $post->approved_comments_count,
                    $refDate
                );

                $post->forceFill($scores)->saveQuietly();
                $count++;
            }
        });

        return $count;
    }

    /**
     * @return array{hot_score: float, quality_score: float}
     */
    private function calculateScores(int $views, int $bookmarks, int $comments, CarbonInterface $refDate): array
    {
        $hotWeights = config('huit.ranking.hot_weights', ['view' => 1, 'bookmark' => 15, 'comment' => 10]);
        $netEngagement = max(
            1,
            ($views * (int) ($hotWeights['view'] ?? 1))
                + ($bookmarks * (int) ($hotWeights['bookmark'] ?? 15))
                + ($comments * (int) ($hotWeights['comment'] ?? 10))
        );

        $qualityWeights = config('huit.ranking.quality_weights', ['bookmark' => 3, 'comment' => 2]);
        $positives = ($bookmarks * (int) ($qualityWeights['bookmark'] ?? 3))
            + ($comments * (int) ($qualityWeights['comment'] ?? 2));

        return [
            'hot_score' => $this->redditHotScore($netEngagement, $refDate),
            'quality_score' => $this->wilsonScore($positives, max($views, $positives)),
        ];
    }
}
