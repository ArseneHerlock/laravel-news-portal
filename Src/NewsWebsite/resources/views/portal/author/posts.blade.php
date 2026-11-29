@extends('layouts.portal')

@section('title', 'Bài viết của tôi — Tác giả | Zaira News')
@section('page_heading', 'Quản lý Bài viết của Tôi')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <a href="{{ route('author.posts', ['status' => 'all']) }}" class="filter-btn {{ $statusFilter === 'all' ? 'active-primary' : '' }}">
          Tất cả ({{ $counts['all'] }})
        </a>
        <a href="{{ route('author.posts', ['status' => 'published']) }}" class="filter-btn {{ $statusFilter === 'published' ? 'active-success' : '' }}">
          Đã xuất bản ({{ $counts['published'] }})
        </a>
        <a href="{{ route('author.posts', ['status' => 'pending']) }}" class="filter-btn {{ $statusFilter === 'pending' ? 'active-warning' : '' }}">
          Chờ duyệt ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('author.posts', ['status' => 'draft']) }}" class="filter-btn {{ $statusFilter === 'draft' ? 'active-secondary' : '' }}">
          Bản nháp ({{ $counts['draft'] }})
        </a>
        <a href="{{ route('author.posts', ['status' => 'rejected']) }}" class="filter-btn {{ $statusFilter === 'rejected' ? 'active-danger' : '' }}">
          Từ chối ({{ $counts['rejected'] }})
        </a>
      </div>

      <div class="d-flex gap-2 align-items-center">
        <form action="{{ route('author.posts') }}" method="GET" class="d-flex gap-2">
          <input type="hidden" name="status" value="{{ $statusFilter }}" />
          <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Tìm bài viết..." />
          <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="fas fa-search"></i></button>
        </form>
        <a href="{{ route('author.posts.create') }}" class="btn btn-sm btn-primary text-nowrap">
          <i class="fas fa-plus me-1"></i> Viết bài mới
        </a>
      </div>
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-4">Ảnh bìa</th>
              <th>Tiêu đề & Tóm tắt</th>
              <th>Danh mục</th>
              <th>Ngôn ngữ</th>
              <th>Trạng thái</th>
              <th>Lượt xem</th>
              <th>Ngày tạo</th>
              <th class="text-end pe-4">Hành động</th>
            </tr>
          </thead>
          <tbody>
            @forelse($posts as $post)
              <tr>
                <td class="ps-4">
                  <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="rounded" style="width: 64px; height: 44px; object-fit: cover;" onerror="this.onerror=null; this.src='{{ asset('assets/img/default-post.svg') }}';" />
                </td>
                <td>
                  <a href="{{ route('blogs.show', $post->slug) }}" class="fw-bold text-dark d-block">{{ $post->title }}</a>
                  <span class="text-muted small">{{ Str::limit($post->summary, 75) }}</span>
                  @if($post->status === 'rejected' && $post->rejection_reason)
                    <div class="text-danger small mt-1">
                      <strong>Ghi chú BTV:</strong> {{ $post->rejection_reason }}
                    </div>
                  @endif
                </td>
                <td><span class="badge bg-secondary bg-opacity-10 text-dark border">{{ $post->category?->name }}</span></td>
                <td class="small">{{ $post->language?->name ?? 'Tiếng Việt' }}</td>
                <td><span class="portal-badge {{ $post->status }}">{{ ucfirst($post->status) }}</span></td>
                <td>{{ number_format($post->views_count) }}</td>
                <td class="small text-muted">{{ $post->created_at->format('d/m/Y') }}</td>
                <td class="text-end pe-4 text-nowrap">
                  <a href="{{ route('blogs.show', $post->slug) }}" class="btn btn-sm btn-outline-secondary" title="Xem"><i class="far fa-eye"></i></a>
                  <a href="{{ route('author.posts.edit', $post) }}" class="btn btn-sm btn-outline-primary" title="Sửa"><i class="far fa-edit"></i></a>
                  <form action="{{ route('author.posts.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa bài viết này?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa"><i class="far fa-trash-alt"></i></button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center py-5">
                  <h5 class="text-muted mb-2">Không tìm thấy bài viết</h5>
                  <p class="text-muted small mb-3">Chưa có bài viết nào phù hợp với bộ lọc.</p>
                  <a href="{{ route('author.posts.create') }}" class="btn btn-sm btn-primary">Viết bài đầu tiên</a>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if($posts->hasPages())
      <div class="card-footer bg-white py-3">
        {{ $posts->links() }}
      </div>
    @endif
  </div>
@endsection