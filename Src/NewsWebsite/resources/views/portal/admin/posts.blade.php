@extends('layouts.portal')

@section('title', 'Quản lý & Kiểm duyệt Bài viết — Trang Quản trị | Huit')
@section('page_heading', 'Quản lý & Kiểm duyệt Bài viết')

@section('content')
  @php
    $statusMap = \App\Enums\PostStatus::labels();
  @endphp

  <div class="mc-panel">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="d-flex flex-wrap gap-1">
        <a href="{{ route('admin.posts', ['status' => 'all']) }}" class="btn btn-sm {{ $statusFilter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
          Tất cả ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.posts', ['status' => 'published']) }}" class="btn btn-sm {{ $statusFilter === 'published' ? 'btn-success' : 'btn-outline-secondary' }}">
          Đã xuất bản ({{ $counts['published'] }})
        </a>
        <a href="{{ route('admin.posts', ['status' => 'pending']) }}" class="btn btn-sm {{ $statusFilter === 'pending' ? 'btn-warning' : 'btn-outline-secondary' }}">
          Chờ duyệt ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('admin.posts', ['status' => 'draft']) }}" class="btn btn-sm {{ $statusFilter === 'draft' ? 'btn-secondary' : 'btn-outline-secondary' }}">
          Nháp ({{ $counts['draft'] }})
        </a>
        <a href="{{ route('admin.posts', ['status' => 'rejected']) }}" class="btn btn-sm {{ $statusFilter === 'rejected' ? 'btn-danger' : 'btn-outline-secondary' }}">
          Từ chối ({{ $counts['rejected'] }})
        </a>
      </div>

      <div class="d-flex flex-wrap gap-2 align-items-center">
        <form action="{{ route('admin.posts') }}" method="GET" class="d-flex gap-1">
          <input type="hidden" name="status" value="{{ $statusFilter }}" />
          <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 175px;">
            <option value="">Tất cả chuyên mục</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ (int) $categoryFilter === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
          </select>
          <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Tìm bài hoặc tác giả..." />
          <button type="submit" class="btn btn-sm btn-outline-primary"><i class="fas fa-search"></i></button>
        </form>
        <a href="{{ route('author.posts.create') }}" class="btn btn-sm btn-primary text-nowrap">
          <i class="fas fa-plus me-1"></i> Viết bài mới
        </a>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-3">Bài viết &amp; Tác giả</th>
            <th>Chuyên mục</th>
            <th>Trạng thái</th>
            <th>Lượt xem</th>
            <th class="text-end pe-3">Kiểm duyệt &amp; Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @forelse($posts as $post)
            <tr>
              <td class="ps-3">
                <div class="d-flex align-items-center gap-3">
                  <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="border border-dark flex-shrink-0" style="width: 64px; height: 44px; object-fit: cover;" />
                  <div class="min-w-0">
                    <a href="{{ route('blogs.show', $post->slug) }}" class="fw-bold d-block">{{ $post->title }}</a>
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-1 small text-muted">
                      <span>{{ $post->author?->name }} · {{ $post->created_at->format('d/m/Y') }}</span>
                      @if($post->is_featured)
                        <span class="badge bg-primary" style="font-size: 10px;">Tiêu điểm</span>
                      @endif
                      @if($post->is_breaking)
                        <span class="badge bg-danger" style="font-size: 10px;">Tin nóng</span>
                      @endif
                    </div>
                    @if($post->status === 'rejected' && $post->rejection_reason)
                      <div class="text-danger small mt-1">
                        <strong>Lý do:</strong> {{ $post->rejection_reason }}
                      </div>
                    @endif
                  </div>
                </div>
              </td>
              <td><span class="mc-count-badge">{{ $post->category?->name }}</span></td>
              <td><span class="portal-badge {{ $post->status }}">{{ $statusMap[$post->status] ?? $post->status }}</span></td>
              <td class="small">{{ number_format($post->views_count) }}</td>
              <td class="text-end pe-3 text-nowrap">
                <div class="d-inline-flex gap-1 align-items-center">
                  @if($post->status !== 'published')
                    <form action="{{ route('admin.posts.moderate', $post) }}" method="POST" class="d-inline">
                      @csrf
                      @method('PATCH')
                      <input type="hidden" name="status" value="published" />
                      <button type="submit" class="btn btn-sm btn-success" title="Duyệt & Xuất bản">
                        <i class="fas fa-check"></i> Duyệt
                      </button>
                    </form>
                  @endif

                  @if($post->status !== 'rejected')
                    <form action="{{ route('admin.posts.moderate', $post) }}" method="POST" class="d-inline"
                          onsubmit="const note = prompt('Lý do từ chối bài viết:', 'Cần chỉnh sửa lại.'); if(note === null) return false; this.querySelector('[name=rejection_reason]').value = note;">
                      @csrf
                      @method('PATCH')
                      <input type="hidden" name="status" value="rejected" />
                      <input type="hidden" name="rejection_reason" value="" />
                      <button type="submit" class="btn btn-sm btn-outline-warning" title="Từ chối kèm ghi chú">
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
              <td colspan="5" class="text-center py-5 text-muted">Không có bài viết nào khớp với bộ lọc.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($posts->hasPages())
      <div class="p-3 border-top">
        {{ $posts->links() }}
      </div>
    @endif
  </div>
@endsection
