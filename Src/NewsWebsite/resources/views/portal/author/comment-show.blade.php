@extends('layouts.portal')

@section('title', 'Chi tiết Bình luận — Góc Tác giả | ' . $globalSettings['site_name'])
@section('page_heading', 'Chi tiết & Phản hồi Bình luận')

@section('content')
  @php
    $cStatusMap = ['approved' => 'Đã duyệt', 'pending' => 'Chờ duyệt', 'rejected' => 'Từ chối'];
  @endphp

  <div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('author.comments') }}" class="btn btn-sm btn-outline-secondary">
      <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách bình luận
    </a>
    <form action="{{ route('author.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Xóa bình luận này?');">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-sm btn-outline-danger"><i class="far fa-trash-alt me-1"></i> Xóa bình luận</button>
    </form>
  </div>

  <div class="row g-4">
    <div class="col-lg-5">
      <div class="mc-panel p-4 h-100">
        <h5 class="fw-bold mb-3 pb-2 border-bottom">Thông tin bình luận</h5>
        <div class="d-flex align-items-center gap-3 mb-3">
          <img src="{{ $comment->user?->avatar_url ?? asset(config('huit.defaults.avatar_user')) }}" class="border border-dark" style="width: 48px; height: 48px; object-fit: cover;" alt="{{ $comment->user?->name }}" />
          <div>
            <div class="fw-bold">{{ $comment->user?->name ?? 'Độc giả' }}</div>
            <div class="small text-muted">{{ $comment->user?->email }}</div>
          </div>
        </div>

        <div class="mb-3 small">
          <div class="text-muted">Bài viết:</div>
          @if($comment->post)
            <a href="{{ route('blogs.show', $comment->post->slug) }}" class="fw-semibold text-primary" target="_blank">{{ $comment->post->title }}</a>
          @endif
        </div>

        <div class="mb-3">
          <div class="text-muted small mb-1">Nội dung:</div>
          <div class="p-3 border bg-body-tertiary">{{ $comment->comment }}</div>
        </div>

        <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
          <span>Gửi lúc: {{ $comment->created_at->format('d/m/Y H:i') }}</span>
          <span class="portal-badge {{ $comment->status }}">{{ $cStatusMap[$comment->status] ?? $comment->status }}</span>
        </div>

        <form action="{{ route('author.comments.moderate', $comment) }}" method="POST" class="d-flex gap-2">
          @csrf
          @method('PATCH')
          <select name="status" class="form-select form-select-sm">
            <option value="approved" {{ $comment->status === 'approved' ? 'selected' : '' }}>Đã duyệt</option>
            <option value="pending" {{ $comment->status === 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
            <option value="rejected" {{ $comment->status === 'rejected' ? 'selected' : '' }}>Từ chối</option>
          </select>
          <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">Cập nhật trạng thái</button>
        </form>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="mc-panel p-4">
        <h5 class="fw-bold mb-3 pb-2 border-bottom">Phản hồi từ Tác giả &amp; Bạn đọc</h5>

        <div class="mb-4">
          @forelse($comment->replies as $reply)
            <div class="border p-3 mb-2 bg-body-tertiary">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <strong class="small">{{ $reply->user?->name ?? 'Tác giả' }}</strong>
                <span class="text-muted" style="font-size: 11px;">{{ $reply->created_at->diffForHumans() }}</span>
              </div>
              <p class="small mb-0">{{ $reply->comment }}</p>
            </div>
          @empty
            <p class="text-muted small mb-0">Chưa có phản hồi nào cho bình luận này.</p>
          @endforelse
        </div>

        <form action="{{ route('author.comments.reply', $comment) }}" method="POST">
          @csrf
          <label class="form-label small fw-semibold">Viết phản hồi mới</label>
          <textarea name="comment" rows="3" class="form-control mb-2" placeholder="Nhập câu trả lời của bạn tới độc giả..." required></textarea>
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="fas fa-reply me-1"></i> Gửi phản hồi
          </button>
        </form>
      </div>
    </div>
  </div>
@endsection
