@extends('layouts.portal')

@section('title', 'Bảng điều khiển Tác giả — Zaira News')
@section('page_heading', 'Studio Tác giả — Thống kê & Quản lý bài viết')

@section('content')
  <div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Đã xuất bản</div>
          <div class="h3 fw-bold mb-0 mt-1 text-success">{{ $stats['published_posts'] }}</div>
          <div class="text-muted" style="font-size: 11px;">Trên tổng số {{ $stats['total_posts'] }} bài gửi</div>
        </div>
        <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
          <i class="fas fa-check-circle fa-lg"></i>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Chờ kiểm duyệt</div>
          <div class="h3 fw-bold mb-0 mt-1 text-warning">{{ $stats['pending_posts'] }}</div>
          <div class="text-muted" style="font-size: 11px;">{{ $stats['draft_posts'] }} bài lưu nháp</div>
        </div>
        <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
          <i class="fas fa-hourglass-half fa-lg"></i>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Tổng lượt đọc</div>
          <div class="h3 fw-bold mb-0 mt-1 text-primary">{{ number_format($stats['total_views']) }}</div>
          <div class="text-muted" style="font-size: 11px;">Lượt xem từ độc giả</div>
        </div>
        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
          <i class="fas fa-eye fa-lg"></i>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Bình luận</div>
          <div class="h3 fw-bold mb-0 mt-1 text-info">{{ $stats['total_comments'] }}</div>
          <div class="text-muted" style="font-size: 11px;">Trên các bài viết của bạn</div>
        </div>
        <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
          <i class="fas fa-comments fa-lg"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
          <h5 class="mb-0 fw-bold">Bài viết gần đây của tôi</h5>
          <div class="d-flex gap-2">
            <a href="{{ route('author.posts') }}" class="btn btn-sm btn-outline-secondary">Quản lý tất cả</a>
            <a href="{{ route('author.posts.create') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i>Viết bài mới</a>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="ps-4">Tiêu đề</th>
                  <th>Danh mục</th>
                  <th>Trạng thái</th>
                  <th>Lượt xem</th>
                  <th>Cập nhật</th>
                  <th class="text-end pe-4">Hành động</th>
                </tr>
              </thead>
              <tbody>
                @forelse($recentPosts as $p)
                  <tr>
                    <td class="ps-4">
                      <a href="{{ route('blogs.show', $p->slug) }}" class="fw-semibold text-dark d-block">{{ Str::limit($p->title, 52) }}</a>
                      @if($p->status === 'rejected' && $p->rejection_reason)
                        <div class="text-danger small mt-1">
                          <i class="fas fa-info-circle me-1"></i>Ghi chú của BTV: {{ $p->rejection_reason }}
                        </div>
                      @endif
                    </td>
                    <td><span class="badge bg-light text-dark border">{{ $p->category?->name ?? 'Tin tức' }}</span></td>
                    <td><span class="portal-badge {{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                    <td>{{ number_format($p->views_count) }}</td>
                    <td class="small text-muted">{{ $p->updated_at->format('d/m/Y') }}</td>
                    <td class="text-end pe-4">
                      <a href="{{ route('blogs.show', $p->slug) }}" class="btn btn-sm btn-outline-secondary" title="Xem trước"><i class="far fa-eye"></i></a>
                      <a href="{{ route('author.posts.edit', $p) }}" class="btn btn-sm btn-outline-primary" title="Sửa"><i class="far fa-edit"></i></a>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Chưa có bài viết nào. Bấm "Viết bài mới" để bắt đầu.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold">Bình luận mới nhất</h5>
        </div>
        <div class="card-body">
          @forelse($recentComments as $rc)
            <div class="border-bottom pb-3 mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <strong class="small">{{ $rc->user?->name ?? 'Độc giả' }}</strong>
                <span class="text-muted" style="font-size: 11px;">{{ $rc->created_at->diffForHumans() }}</span>
              </div>
              <p class="small text-muted mb-1">{{ Str::limit($rc->comment, 90) }}</p>
              <a href="{{ $rc->post ? route('blogs.show', $rc->post->slug) : '#' }}" class="small text-primary">
                Trong bài: {{ Str::limit($rc->post?->title, 40) }}
              </a>
            </div>
          @empty
            <p class="text-muted small mb-0">Chưa có bình luận nào trên bài viết của bạn.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
@endsection