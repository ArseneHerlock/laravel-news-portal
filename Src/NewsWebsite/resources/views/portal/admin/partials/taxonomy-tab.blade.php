<div class="tab-pane fade" id="tab-admin-taxonomy" role="tabpanel">
  <div class="row g-4" id="categories-section">
    <div class="col-lg-7">
      <div class="mc-panel h-100">
        <div class="p-3 border-bottom">
          <h5 class="mb-0 fw-bold">Chuyên mục ({{ $categories->count() }})</h5>
        </div>
        <div class="p-3">
          <form action="{{ route('admin.categories.store') }}" method="POST" class="row g-2 mb-3 pb-3 border-bottom">
            @csrf
            <div class="col-sm-4">
              <input type="text" name="name" class="form-control form-control-sm" placeholder="Tên chuyên mục *" required />
            </div>
            <div class="col-sm-5">
              <input type="text" name="description" class="form-control form-control-sm" placeholder="Mô tả ngắn..." />
            </div>
            <div class="col-sm-3">
              <button type="submit" class="btn btn-sm btn-primary w-100">
                <i class="fas fa-plus me-1"></i>Thêm
              </button>
            </div>
          </form>

          <div class="table-responsive" style="max-height: 300px;">
            <table class="table table-sm align-middle mb-0">
              <thead>
                <tr>
                  <th>Tên</th>
                  <th>Slug</th>
                  <th>Số bài</th>
                  <th class="text-end">Thao tác</th>
                </tr>
              </thead>
              <tbody>
                @foreach($categories as $cat)
                  <tr>
                    <td class="fw-semibold">{{ $cat->name }}</td>
                    <td><code>{{ $cat->slug }}</code></td>
                    <td><span class="mc-count-badge">{{ $cat->posts_count }}</span></td>
                    <td class="text-end">
                      <a href="{{ route('blogs.index', ['category' => $cat->slug]) }}" class="btn btn-sm btn-link py-0" target="_blank">Xem</a>
                      @if($cat->posts_count === 0)
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm btn-link text-danger py-0">
                            <i class="fas fa-trash-alt"></i>
                          </button>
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
      <div class="mc-panel h-100">
        <div class="p-3 border-bottom">
          <h5 class="mb-0 fw-bold">Thẻ chủ đề ({{ $tags->count() }})</h5>
        </div>
        <div class="p-3">
          <form action="{{ route('admin.tags.store') }}" method="POST" class="input-group input-group-sm mb-3 pb-3 border-bottom">
            @csrf
            <input type="text" name="name" class="form-control" placeholder="Tên thẻ mới (VD: DevSecOps)..." required />
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-plus me-1"></i>Thêm
            </button>
          </form>

          <div class="d-flex flex-wrap gap-2">
            @foreach($tags as $tag)
              <div class="mc-tag">
                <span class="mc-tag-gem"></span>
                <span>#{{ $tag->name }} ({{ $tag->posts_count }})</span>
                <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-link btn-sm text-danger p-0 ms-1 lh-1" title="Xóa thẻ">&times;</button>
                </form>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
