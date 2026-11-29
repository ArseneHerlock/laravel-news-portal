@extends('layouts.portal')

@section('title', 'Tổng quan Quản trị — Zaira News')
@section('page_heading', 'Tổng quan Hệ thống')

@section('content')
  <div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between border-start border-4 border-primary">
        <div>
          <div class="text-muted small fw-semibold">Đã xuất bản / Tổng bài</div>
          <div class="h3 fw-bold mb-0 mt-1 text-primary">{{ $stats['published_posts'] }} <span class="text-muted fs-6">/ {{ $stats['total_posts'] }}</span></div>
          <div class="text-warning small fw-semibold mt-1"><i class="fas fa-clock me-1"></i>{{ $stats['pending_posts'] }} bài chờ duyệt</div>
        </div>
        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
          <i class="fas fa-newspaper fa-lg"></i>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between border-start border-4 border-success">
        <div>
          <div class="text-muted small fw-semibold">Tổng lượt đọc</div>
          <div class="h3 fw-bold mb-0 mt-1 text-success">{{ number_format($stats['total_views']) }}</div>
          <div class="text-muted small mt-1"><i class="fas fa-rss me-1"></i>Nguồn cấp dữ liệu</div>
        </div>
        <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
          <i class="fas fa-chart-bar fa-lg"></i>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between border-start border-4 border-info">
        <div>
          <div class="text-muted small fw-semibold">Người dùng & Tác giả</div>
          <div class="h3 fw-bold mb-0 mt-1 text-info">{{ $stats['total_users'] }}</div>
          <div class="text-muted small mt-1">{{ $stats['total_authors'] }} Cộng tác viên</div>
        </div>
        <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
          <i class="fas fa-users fa-lg"></i>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between border-start border-4 border-danger">
        <div>
          <div class="text-muted small fw-semibold">Cộng đồng & Bản tin</div>
          <div class="h3 fw-bold mb-0 mt-1 text-danger">{{ $stats['total_comments'] }} <span class="fs-6 text-muted">Bình luận</span></div>
          <div class="text-muted small mt-1">{{ $stats['subscribers_count'] }} Người đăng ký</div>
        </div>
        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
          <i class="fas fa-bullhorn fa-lg"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <h5 class="mb-0 fw-bold"><i class="fas fa-clipboard-check text-warning me-2"></i>Hàng chờ Kiểm duyệt</h5>
      <a href="{{ route('admin.posts') }}" class="btn btn-sm btn-outline-primary">Quản lý tất cả bài viết</a>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-4">Tiêu đề</th>
              <th>Tác giả</th>
              <th>Danh mục</th>
              <th>Ngày gửi</th>
              <th class="text-end pe-4">Hành động</th>
            </tr>
          </thead>
          <tbody>
            @forelse($pendingPosts as $pp)
              <tr>
                <td class="ps-4">
                  <a href="{{ route('blogs.show', $pp->slug) }}" class="fw-bold text-dark">{{ $pp->title }}</a>
                  <div class="text-muted small">{{ Str::limit($pp->summary, 80) }}</div>
                </td>
                <td class="small fw-semibold">{{ $pp->author?->name }}</td>
                <!-- Đã sửa màu badge danh mục -->
                <td><span class="badge bg-secondary bg-opacity-10 text-dark border">{{ $pp->category?->name }}</span></td>
                <td class="small text-muted">{{ $pp->created_at->diffForHumans() }}</td>
                <td class="text-end pe-4">
                  <div class="d-inline-flex gap-1 align-items-center">
                    <a href="{{ route('blogs.show', $pp->slug) }}" class="btn btn-sm btn-outline-secondary" title="Xem"><i class="far fa-eye"></i></a>
                    <form action="{{ route('admin.posts.moderate', $pp) }}" method="POST" class="d-inline">
                      @csrf
                      @method('PATCH')
                      <input type="hidden" name="status" value="published" />
                      <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-check me-1"></i>Duyệt</button>
                    </form>
                    <form action="{{ route('admin.posts.moderate', $pp) }}" method="POST" class="d-inline"
                          onsubmit="const note = prompt('Lý do từ chối:', 'Vui lòng bổ sung thêm nguồn.'); if(note === null) return false; this.querySelector('[name=rejection_reason]').value = note;">
                      @csrf
                      @method('PATCH')
                      <input type="hidden" name="status" value="rejected" />
                      <input type="hidden" name="rejection_reason" value="" />
                      <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-times me-1"></i>Từ chối</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center py-4 text-muted"><i class="fas fa-check-circle text-success me-1"></i> Đã xử lý xong!</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection