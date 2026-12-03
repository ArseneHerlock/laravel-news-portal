@extends('layouts.portal')

@section('title', 'Quản lý Bình luận — Góc Tác giả | ' . $globalSettings['site_name'])
@section('page_heading', 'Bình luận trên bài viết của tôi')

@section('content')
  @php
    $cStatusMap = ['approved' => 'Đã duyệt', 'pending' => 'Chờ duyệt', 'rejected' => 'Từ chối'];
  @endphp

  <div class="mc-panel">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="d-flex flex-wrap gap-1">
        <a href="{{ route('author.comments', ['status' => 'all']) }}" class="btn btn-sm {{ $statusFilter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">Tất cả</a>
        <a href="{{ route('author.comments', ['status' => 'approved']) }}" class="btn btn-sm {{ $statusFilter === 'approved' ? 'btn-success' : 'btn-outline-secondary' }}">Đã duyệt</a>
        <a href="{{ route('author.comments', ['status' => 'pending']) }}" class="btn btn-sm {{ $statusFilter === 'pending' ? 'btn-warning' : 'btn-outline-secondary' }}">Chờ duyệt</a>
        <a href="{{ route('author.comments', ['status' => 'rejected']) }}" class="btn btn-sm {{ $statusFilter === 'rejected' ? 'btn-danger' : 'btn-outline-secondary' }}">Từ chối</a>
      </div>

      <form action="{{ route('author.comments') }}" method="GET" class="d-flex gap-1">
        <input type="hidden" name="status" value="{{ $statusFilter }}" />
        <input type="search" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Tìm độc giả, bài viết..." />
        <button type="submit" class="btn btn-sm btn-outline-primary"><i class="fas fa-search"></i></button>
        @if($statusFilter !== 'all' || $search !== '')
          <a href="{{ route('author.comments') }}" class="btn btn-sm btn-outline-secondary" title="Xóa bộ lọc">Đặt lại</a>
        @endif
      </form>
    </div>

    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-3">Độc giả</th>
            <th>Bài viết</th>
            <th>Bình luận</th>
            <th>Trạng thái</th>
            <th class="text-end pe-3">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @forelse($comments as $c)
            <tr>
              <td class="ps-3">
                <div class="d-flex align-items-center gap-2">
                  <img src="{{ $c->user?->avatar_url ?? asset(config('huit.defaults.avatar_user')) }}" class="border border-dark flex-shrink-0" style="width: 32px; height: 32px; object-fit: cover;" alt="{{ $c->user?->name }}" />
                  <div>
                    <div class="fw-semibold small">{{ $c->user?->name ?? 'Độc giả' }}</div>
                    <div class="text-muted" style="font-size: 11px;">{{ $c->user?->email }}</div>
                  </div>
                </div>
              </td>
              <td class="small">
                @if($c->post)
                  <a href="{{ route('blogs.show', $c->post->slug) }}" class="fw-semibold text-primary" target="_blank">
                    {{ Str::limit($c->post->title, 42) }}
                  </a>
                @endif
              </td>
              <td class="small">
                <div>{{ Str::limit($c->comment, 75) }}</div>
                <span class="text-muted" style="font-size: 11px;">{{ $c->created_at->diffForHumans() }}</span>
              </td>
              <td><span class="portal-badge {{ $c->status }}">{{ $cStatusMap[$c->status] ?? $c->status }}</span></td>
              <td class="text-end pe-3 text-nowrap">
                <a href="{{ route('author.comments.show', $c) }}" class="btn btn-sm btn-outline-primary" title="Xem &amp; Trả lời">
                  <i class="far fa-eye"></i> Trả lời
                </a>
                @if($c->status !== 'approved')
                  <form action="{{ route('author.comments.moderate', $c) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="approved" />
                    <button type="submit" class="btn btn-sm btn-outline-success" title="Duyệt"><i class="fas fa-check"></i></button>
                  </form>
                @endif
                <form action="{{ route('author.comments.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa bình luận này?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa"><i class="far fa-trash-alt"></i></button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center py-5 text-muted">Không có bình luận nào khớp với bộ lọc.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($comments->hasPages())
      <div class="p-3 border-top">
        {{ $comments->links() }}
      </div>
    @endif
  </div>
@endsection
