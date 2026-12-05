<?php

namespace App\Services;

use App\Enums\PostStatus;
use App\Models\Post;
use Carbon\CarbonInterface;

class RankingService
{
    /**
     * Classic Reddit "Hot" ranking algorithm using net votes (s = upvotes - downvotes):
     * score = log10(max(|s|, 1)) + (sign(s) * (epoch_seconds - epoch_offset)) / 45000.
     */
    public function redditHotScore(int $netVotes, CarbonInterface $publishedAt): float
    {
        $epoch = (int) config('huit.ranking.reddit_epoch', 1134028003);
        $decay = max(1, (int) config('huit.ranking.reddit_decay_seconds', 45000));

        $order = log10(max(abs($netVotes), 1));
        $sign = $netVotes <=> 0;
        $seconds = $publishedAt->getTimestamp() - $epoch;

        return round($order + (($sign * $seconds) / $decay), 7);
    }

    /**
     * Evan Miller's Wilson Score Lower Bound (95% confidence interval by default):
     * ranks posts by upvotes (u) over total votes (n = u + d) without small-sample bias.
     */
    public function wilsonScore(int $upvotes, int $totalVotes, ?float $z = null): float
    {
        if ($totalVotes <= 0 || $upvotes <= 0) {
            return 0.0;
        }

        $z ??= (float) config('huit.ranking.wilson_z', 1.96);
        $p = min(1.0, $upvotes / $totalVotes);
        $z2 = $z * $z;
        $n = (float) $totalVotes;

        $numerator = $p + ($z2 / (2 * $n)) - $z * sqrt((($p * (1 - $p)) + ($z2 / (4 * $n))) / $n);
        $denominator = 1 + ($z2 / $n);

        return round(max(0.0, $numerator / $denominator), 7);
    }

    /**
     * Recompute and persist hot_score and quality_score for a single post from upvote/downvote counts.
     */
    public function refreshPostScores(Post $post): Post
    {
        if ($post->status !== PostStatus::PUBLISHED->value) {
            if ((float) $post->hot_score !== 0.0 || (float) $post->quality_score !== 0.0) {
                $post->forceFill(['hot_score' => 0, 'quality_score' => 0])->saveQuietly();
            }

            return $post;
        }

        $upvotes = $post->upvotes()->count();
        $downvotes = $post->downvotes()->count();
        $refDate = $post->published_at ?? $post->created_at ?? now();

        $post->forceFill($this->calculateScores($upvotes, $downvotes, $refDate))->saveQuietly();

        return $post;
    }

    /**
     * Recalculate scores for all posts in the database (used after seeding or backfill).
     */
    public function refreshAllScores(): int
    {
        $count = 0;
        Post::withCount([
            'upvotes',
            'downvotes',
        ])->chunkById(100, function ($posts) use (&$count) {
            foreach ($posts as $post) {
                if ($post->status !== PostStatus::PUBLISHED->value) {
                    $post->forceFill(['hot_score' => 0, 'quality_score' => 0])->saveQuietly();
                    $count++;

                    continue;
                }

                $refDate = $post->published_at ?? $post->created_at ?? now();
                $scores = $this->calculateScores(
                    (int) $post->upvotes_count,
                    (int) $post->downvotes_count,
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
    private function calculateScores(int $upvotes, int $downvotes, CarbonInterface $refDate): array
    {
        $netVotes = $upvotes - $downvotes;
        $totalVotes = $upvotes + $downvotes;

        return [
            'hot_score' => $this->redditHotScore($netVotes, $refDate),
            'quality_score' => $this->wilsonScore($upvotes, $totalVotes),
        ];
    }
}
