@extends('layouts.portal')

@section('title', 'Quản lý Bài viết & Kiểm duyệt — Admin | Zaira News')
@section('page_heading', 'Quản lý Bài viết & Kiểm duyệt')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <a href="{{ route('admin.posts', ['status' => 'all']) }}" class="filter-btn {{ $statusFilter === 'all' ? 'active-primary' : '' }}">
          Tất cả ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.posts', ['status' => 'published']) }}" class="filter-btn {{ $statusFilter === 'published' ? 'active-success' : '' }}">
          Đã xuất bản ({{ $counts['published'] }})
        </a>
        <a href="{{ route('admin.posts', ['status' => 'pending']) }}" class="filter-btn {{ $statusFilter === 'pending' ? 'active-warning' : '' }}">
          Chờ duyệt ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('admin.posts', ['status' => 'draft']) }}" class="filter-btn {{ $statusFilter === 'draft' ? 'active-secondary' : '' }}">
          Bản nháp ({{ $counts['draft'] }})
        </a>
        <a href="{{ route('admin.posts', ['status' => 'rejected']) }}" class="filter-btn {{ $statusFilter === 'rejected' ? 'active-danger' : '' }}">
          Từ chối ({{ $counts['rejected'] }})
        </a>
      </div>

      <div class="d-flex flex-wrap gap-2 align-items-center">
        <form action="{{ route('admin.posts') }}" method="GET" class="d-flex gap-2">
          <input type="hidden" name="status" value="{{ $statusFilter }}" />
          <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()" style="max-width: 160px;">
            <option value="">Tất cả danh mục</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ (int) $categoryFilter === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
          </select>
          <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Tìm tiêu đề, tác giả..." />
          <button type="submit" class="btn btn-sm btn-outline-primary"><i class="fas fa-search"></i></button>
        </form>
        <a href="{{ route('author.posts.create') }}" class="btn btn-sm btn-primary text-nowrap">
          <i class="fas fa-plus me-1"></i> Tạo bài viết
        </a>
      </div>
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-4">Ảnh bìa</th>
              <th>Tiêu đề & Nhãn</th>
              <th>Tác giả</th>
              <th>Danh mục</th>
              <th>Trạng thái</th>
              <th>Lượt xem</th>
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
                  <div class="d-flex flex-wrap gap-1 mt-1">
                    @if($post->is_featured)
                      <span class="badge bg-primary" style="font-size: 10px;">Nổi bật</span>
                    @endif
                    @if($post->is_breaking)
                      <span class="badge bg-danger" style="font-size: 10px;">Tin nóng</span>
                    @endif
                    @if($post->is_recommended)
                      <span class="badge bg-info text-dark" style="font-size: 10px;">Đề xuất</span>
                    @endif
                    <span class="text-muted small">• {{ $post->reading_time }} phút đọc</span>
                  </div>
                  @if($post->status === 'rejected' && $post->rejection_reason)
                    <div class="text-danger small mt-1">
                      <strong>Lý do:</strong> {{ $post->rejection_reason }}
                    </div>
                  @endif
                </td>
                <td class="small">
                  <div class="fw-semibold">{{ $post->author?->name }}</div>
                  <div class="text-muted" style="font-size: 11px;">{{ $post->created_at->format('d/m/Y') }}</div>
                </td>
                <td><span class="badge bg-secondary bg-opacity-10 text-dark border">{{ $post->category?->name }}</span></td>
                <td><span class="portal-badge {{ $post->status }}">{{ ucfirst($post->status) }}</span></td>
                <td>{{ number_format($post->views_count) }}</td>
                <td class="text-end pe-4 text-nowrap">
                  <div class="d-inline-flex gap-1 align-items-center">
                    @if($post->status !== 'published')
                      <form action="{{ route('admin.posts.moderate', $post) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="published" />
                        <button type="submit" class="btn btn-sm btn-success" title="Duyệt & Xuất bản">
                          <i class="fas fa-check"></i> Xuất bản
                        </button>
                      </form>
                    @endif

                    @if($post->status !== 'rejected')
                      <form action="{{ route('admin.posts.moderate', $post) }}" method="POST" class="d-inline"
                            onsubmit="const note = prompt('Lý do từ chối bài viết:', 'Cần chỉnh sửa thêm.'); if(note === null) return false; this.querySelector('[name=rejection_reason]').value = note;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="rejected" />
                        <input type="hidden" name="rejection_reason" value="" />
                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Từ chối">
                          <i class="fas fa-ban"></i>
                        </button>
                      </form>
                    @endif

                    <a href="{{ route('blogs.show', $post->slug) }}" class="btn btn-sm btn-outline-secondary" title="Xem"><i class="far fa-eye"></i></a>
                    <a href="{{ route('author.posts.edit', $post) }}" class="btn btn-sm btn-outline-primary" title="Sửa"><i class="far fa-edit"></i></a>

                    <form action="{{ route('author.posts.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa vĩnh viễn bài viết này?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa"><i class="far fa-trash-alt"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">Không có bài viết nào phù hợp với bộ lọc.</td>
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