<?php

namespace App\Services;

use App\Enums\PostStatus;
use App\Mail\ContactFeedbackMail;
use App\Mail\NewArticlePublishedMail;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class NotificationDispatchService
{
    public function __construct(private readonly SiteSettingsService $settings) {}

    /**
     * Notify the newsroom email when a user submits feedback on /contact.
     */
    public function sendContactFeedback(ContactMessage $contactMessage): bool
    {
        $recipient = trim((string) ($this->settings->all()['contact_email'] ?? config('huit.defaults.settings.contact_email')));
        if ($recipient === '' || ! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            Mail::to($recipient)->send(new ContactFeedbackMail($contactMessage));

            return true;
        } catch (Throwable $e) {
            Log::warning('Failed to send contact feedback email: '.$e->getMessage(), [
                'contact_message_id' => $contactMessage->id,
            ]);

            return false;
        }
    }

    /**
     * Dispatch email alerts once when a post is approved/published for the first time.
     */
    public function notifySubscribersForPublishedPost(Post $post): int
    {
        if ($post->status !== PostStatus::PUBLISHED->value || $post->notified_at !== null) {
            return 0;
        }

        $post->loadMissing(['author:id,name', 'category:id,name']);
        $post->forceFill(['notified_at' => now()])->saveQuietly();

        $authorSubs = Subscription::where('is_active', true)
            ->where('followable_type', User::class)
            ->where('followable_id', $post->user_id)
            ->get();

        $categorySubs = Subscription::where('is_active', true)
            ->where('followable_type', Category::class)
            ->where('followable_id', $post->category_id)
            ->get();

        // Deduplicate by lowercase email so users following both Author and Category receive one email
        $recipients = [];
        foreach ($authorSubs as $sub) {
            $key = mb_strtolower($sub->email);
            $recipients[$key] = [
                'sub' => $sub,
                'reason' => 'Bài mới từ tác giả bạn đang theo dõi: '.($post->author?->name ?? 'Tác giả'),
            ];
        }
        foreach ($categorySubs as $sub) {
            $key = mb_strtolower($sub->email);
            if (! isset($recipients[$key])) {
                $recipients[$key] = [
                    'sub' => $sub,
                    'reason' => 'Bài mới trong chuyên mục bạn theo dõi: '.($post->category?->name ?? 'Tin tức'),
                ];
            }
        }

        $sentCount = 0;
        foreach ($recipients as $entry) {
            try {
                Mail::to($entry['sub']->email)->send(new NewArticlePublishedMail($post, $entry['sub'], $entry['reason']));
                $sentCount++;
            } catch (Throwable $e) {
                Log::warning('Failed to notify subscriber: '.$e->getMessage(), [
                    'subscription_id' => $entry['sub']->id,
                    'post_id' => $post->id,
                ]);
            }
        }

        return $sentCount;
    }
}
