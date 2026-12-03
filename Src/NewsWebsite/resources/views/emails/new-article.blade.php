<!doctype html>
<html lang="vi">
<body style="font-family: Arial, sans-serif; color: #18181b; line-height: 1.6; max-width: 620px; margin: 0 auto; padding: 20px;">
  <div style="font-size: 12px; font-weight: bold; color: #4e8a31; text-transform: uppercase; margin-bottom: 6px;">
    {{ $followReason }}
  </div>
  <h2 style="margin: 0 0 10px; color: #18181b;">{{ $post->title }}</h2>
  <p style="margin: 0 0 12px; font-size: 13px; color: #52525b;">
    Chuyên mục: <strong>{{ $post->category?->name ?? 'Tin tức' }}</strong> ·
    Tác giả: <strong>{{ $post->author?->name ?? 'Ban biên tập Huit' }}</strong>
  </p>

  @if($post->summary)
    <p style="background: #f3f1ea; padding: 12px 14px; border-left: 4px solid #4e8a31; margin: 0 0 18px; font-size: 14px;">
      {{ $post->summary }}
    </p>
  @endif

  <p style="margin: 0 0 24px;">
    <a href="{{ route('blogs.show', $post->slug) }}"
       style="display: inline-block; background: #4e8a31; color: #ffffff; text-decoration: none; font-weight: bold; padding: 10px 20px;">
      Đọc bài viết ngay
    </a>
  </p>

  <hr style="border: 0; border-top: 1px solid #d4d1c7; margin: 20px 0;" />
  <p style="font-size: 12px; color: #71717a; margin: 0;">
    Bạn nhận được email này vì đã đăng ký theo dõi trên Huit News.
    <a href="{{ route('subscriptions.unsubscribe', $subscription->unsubscribe_token) }}" style="color: #52525b;">Hủy nhận thông báo này</a>
  </p>
</body>
</html>
