<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = [
        'language_id',
        'user_id',
        'category_id',
        'post_type',
        'title',
        'slug',
        'summary',
        'content',
        'image',
        'video_type',
        'video_url',
        'views_count',
        'hot_score',
        'quality_score',
        'is_featured',
        'is_breaking',
        'is_slider',
        'is_recommended',
        'status',
        'approved_at',
        'notified_at',
        'lifetime_minutes',
        'rejection_reason',
        'published_at',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_breaking' => 'boolean',
            'is_slider' => 'boolean',
            'is_recommended' => 'boolean',
            'approved_at' => 'datetime',
            'notified_at' => 'datetime',
            'lifetime_minutes' => 'integer',
            'published_at' => 'datetime',
            'views_count' => 'integer',
            'hot_score' => 'float',
            'quality_score' => 'float',
        ];
    }

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'post_tag');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->where('status', 'approved')->whereNull('parent_id')->latest();
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(PostVote::class);
    }

    public function upvotes(): HasMany
    {
        return $this->hasMany(PostVote::class)->where('vote', PostVote::UPVOTE);
    }

    public function downvotes(): HasMany
    {
        return $this->hasMany(PostVote::class)->where('vote', PostVote::DOWNVOTE);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Format persisted database lifetime_minutes (since admin approval) for display.
     */
    public function getLifetimeTextAttribute(): string
    {
        if (! $this->approved_at) {
            return 'Chưa duyệt';
        }

        $minutes = max(0, (int) $this->lifetime_minutes);
        if ($minutes < 60) {
            return $minutes.' phút';
        }
        if ($minutes < 1440) {
            return (int) floor($minutes / 60).' giờ';
        }

        return (int) floor($minutes / 1440).' ngày';
    }

    /**
     * Persist updated lifetime_minutes in database for all approved posts.
     */
    public static function syncApprovedLifetimes(): void
    {
        $now = now();
        static::whereNotNull('approved_at')
            ->get(['id', 'approved_at', 'lifetime_minutes'])
            ->each(function (self $post) use ($now): void {
                $mins = (int) $post->approved_at->diffInMinutes($now);
                if ($post->lifetime_minutes !== $mins) {
                    $post->forceFill(['lifetime_minutes' => $mins])->saveQuietly();
                }
            });
    }

    /**
     * Resolve post cover image with a reliable local photo fallback.
     */
    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset(config('huit.defaults.post_image', 'assets/img/newsroom.jpg'));
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://') || str_starts_with($this->image, '/')) {
            return $this->image;
        }

        return asset($this->image);
    }

    /**
     * Estimate article reading duration in minutes from plain-text word count.
     */
    public function getReadingTimeAttribute(): int
    {
        $plain = trim(html_entity_decode(strip_tags((string) $this->content), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($plain === '') {
            return 1;
        }

        $words = count(preg_split('/\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY) ?: []);
        $wpm = max(1, (int) config('huit.reading_wpm', 200));

        return max(1, (int) ceil($words / $wpm));
    }
}
