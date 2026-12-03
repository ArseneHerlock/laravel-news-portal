@extends('layouts.portal')

@section('title', 'Bài viết của tôi — Góc Tác giả | ' . $globalSettings['site_name'])
@section('page_heading', 'Tất cả Bài viết')

@section('content')
  @php
    $statusMap = \App\Enums\PostStatus::labels();
  @endphp

  <div class="mc-panel">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="d-flex flex-wrap gap-1">
        <a href="{{ route('author.posts', ['status' => 'all']) }}" class="btn btn-sm {{ $statusFilter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
          Tất cả ({{ $counts['all'] }})
        </a>
        <a href="{{ route('author.posts', ['status' => 'published']) }}" class="btn btn-sm {{ $statusFilter === 'published' ? 'btn-success' : 'btn-outline-secondary' }}">
          Đã xuất bản ({{ $counts['published'] }})
        </a>
        <a href="{{ route('author.posts', ['status' => 'pending']) }}" class="btn btn-sm {{ $statusFilter === 'pending' ? 'btn-warning' : 'btn-outline-secondary' }}">
          Chờ duyệt ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('author.posts', ['status' => 'draft']) }}" class="btn btn-sm {{ $statusFilter === 'draft' ? 'btn-secondary' : 'btn-outline-secondary' }}">
          Nháp ({{ $counts['draft'] }})
        </a>
        <a href="{{ route('author.posts', ['status' => 'rejected']) }}" class="btn btn-sm {{ $statusFilter === 'rejected' ? 'btn-danger' : 'btn-outline-secondary' }}">
          Từ chối ({{ $counts['rejected'] }})
        </a>
      </div>

      <div class="d-flex flex-wrap gap-2 align-items-center">
        <form action="{{ route('author.posts') }}" method="GET" class="d-flex gap-1">
          <input type="hidden" name="status" value="{{ $statusFilter }}" />
          <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 175px;">
            <option value="">Tất cả chuyên mục</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ (int) ($categoryFilter ?? 0) === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
          </select>
          <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Tìm bài viết..." />
          <button type="submit" class="btn btn-sm btn-outline-primary" title="Tìm kiếm"><i class="fas fa-search"></i></button>
        </form>
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()" title="In danh sách"><i class="fas fa-print"></i></button>
        <a href="{{ route('author.posts.create') }}" class="btn btn-sm btn-primary text-nowrap">
          <i class="fas fa-plus me-1"></i> Viết bài mới
        </a>
      </div>
    </div>

    @if($posts->isNotEmpty())
      <form id="author-bulk-form" action="{{ route('author.posts.bulk') }}" method="POST" class="px-3 py-2 border-bottom bg-body-tertiary d-flex flex-wrap align-items-center gap-2">
        @csrf
        <span class="small fw-semibold text-muted">Thao tác hàng loạt:</span>
        <select name="action" class="form-select form-select-sm" style="width: auto;" required>
          <option value="">-- Chọn hành động --</option>
          <option value="pending">Gửi duyệt biên tập</option>
          <option value="draft">Chuyển về Bản nháp</option>
          <option value="delete">Xóa các bài đã chọn</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-dark" onclick="return confirm('Áp dụng hành động này cho các bài đã chọn?');">Áp dụng</button>
      </form>
    @endif

    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-3" style="width: 36px;">
              <input type="checkbox" class="form-check-input" id="select-all-author-posts" aria-label="Chọn tất cả" />
            </th>
            <th>Bài viết</th>
            <th>Chuyên mục</th>
            <th>Trạng thái</th>
            <th>Lượt xem</th>
            <th class="text-end pe-3">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @forelse($posts as $post)
            <tr>
              <td class="ps-3">
                <input type="checkbox" class="form-check-input author-post-check" form="author-bulk-form" name="ids[]" value="{{ $post->id }}" />
              </td>
              <td>
                <div class="d-flex align-items-center gap-3">
                  <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="border border-dark flex-shrink-0" style="width: 60px; height: 42px; object-fit: cover;" />
                  <div class="min-w-0">
                    <a href="{{ route('author.posts.edit', $post) }}" class="fw-bold d-block">{{ $post->title }}</a>
                    <span class="text-muted small">{{ $post->created_at->format('d/m/Y H:i') }}</span>
                    @if($post->status === 'rejected' && $post->rejection_reason)
                      <div class="text-danger small mt-1">
                        <strong>Ghi chú:</strong> {{ $post->rejection_reason }}
                      </div>
                    @endif
                  </div>
                </div>
              </td>
              <td><span class="mc-count-badge">{{ $post->category?->name }}</span></td>
              <td><span class="portal-badge {{ $post->status }}">{{ $statusMap[$post->status] ?? $post->status }}</span></td>
              <td class="small">{{ number_format($post->views_count) }}</td>
              <td class="text-end pe-3 text-nowrap">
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
              <td colspan="6" class="text-center py-5">
                <h5 class="text-muted mb-2">Không tìm thấy bài viết nào</h5>
                <a href="{{ route('author.posts.create') }}" class="btn btn-sm btn-primary">Viết bài đầu tiên</a>
              </td>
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

@push('scripts')
  <script>
    (function () {
      const selectAll = document.getElementById('select-all-author-posts');
      if (selectAll) {
        selectAll.addEventListener('change', () => {
          document.querySelectorAll('.author-post-check').forEach((cb) => {
            cb.checked = selectAll.checked;
          });
        });
      }
    })();
  </script>
@endpush
