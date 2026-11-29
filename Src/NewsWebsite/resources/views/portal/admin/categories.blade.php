@extends('layouts.portal')

@section('title', 'Danh mục & Thẻ — Admin')
@section('page_heading', 'Quản lý Danh mục & Thẻ chủ đề')

@section('content')
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold"><i class="fas fa-folder-open text-primary me-2"></i>Quản lý Danh mục ({{ $categories->count() }})</h5>
        </div>
        <div class="card-body p-4">
          <form action="{{ route('admin.categories.store') }}" method="POST" class="row g-2 mb-4 pb-4 border-bottom">
            @csrf
            <div class="col-sm-5">
              <input type="text" name="name" class="form-control form-control-sm" placeholder="Tên danh mục mới *" required />
            </div>
            <div class="col-sm-4">
              <input type="text" name="description" class="form-control form-control-sm" placeholder="Mô tả ngắn..." />
            </div>
            <div class="col-sm-3">
              <button type="submit" class="btn btn-sm btn-primary w-100"><i class="fas fa-plus me-1"></i>Thêm</button>
            </div>
          </form>

          <div class="table-responsive" style="max-height: 500px;">
            <table class="table align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Tên</th>
                  <th>Đường dẫn</th>
                  <th>Bài viết</th>
                  <th class="text-end">Hành động</th>
                </tr>
              </thead>
              <tbody>
                @foreach($categories as $cat)
                  <tr>
                    <td class="fw-semibold">{{ $cat->name }}</td>
                    <td><code>{{ $cat->slug }}</code></td>
                    <td><span class="badge bg-secondary">{{ $cat->posts_count }}</span></td>
                    <td class="text-end">
                      <a href="{{ route('blogs.index', ['category' => $cat->slug]) }}" class="btn btn-sm btn-link py-0" target="_blank">Xem</a>
                      @if($cat->posts_count === 0)
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa danh mục này?');">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm btn-link text-danger py-0"><i class="fas fa-trash-alt"></i></button>
                        </form>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold"><i class="fas fa-tags text-info me-2"></i>Thẻ chủ đề ({{ $tags->count() }})</h5>
        </div>
        <div class="card-body p-4">
          <form action="{{ route('admin.tags.store') }}" method="POST" class="input-group input-group-sm mb-4 pb-4 border-bottom">
            @csrf
            <input type="text" name="name" class="form-control" placeholder="Tên thẻ mới..." required />
            <button type="submit" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Thêm</button>
          </form>

          <div class="d-flex flex-wrap gap-2">
            @foreach($tags as $tag)
              <div class="badge bg-light text-dark border d-inline-flex align-items-center gap-2 px-2.5 py-2">
                <span>#{{ $tag->name }} ({{ $tag->posts_count }})</span>
                <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa thẻ này?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-link btn-sm text-danger p-0 lh-1" title="Xóa thẻ">&times;</button>
                </form>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection