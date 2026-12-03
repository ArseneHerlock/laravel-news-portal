@extends('layouts.portal')

@section('title', 'Trang Quản trị — Huit')
@section('page_heading', 'Trang Quản trị Biên tập')

@section('content')
  @php
    $cStatusMap = ['approved' => 'Đã duyệt', 'pending' => 'Chờ duyệt', 'rejected' => 'Từ chối'];
  @endphp

  <!-- Thống kê tổng quan gọn -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Đã xuất bản</div>
          <div class="h3 fw-bold mb-0 mt-1 text-primary">{{ $stats['published_posts'] }} <span class="text-muted fs-6 fw-normal">/ {{ $stats['total_posts'] }}</span></div>
        </div>
        <x-mc-icon name="book" :size="28" />
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Tổng lượt đọc</div>
          <div class="h3 fw-bold mb-0 mt-1 text-success">{{ number_format($stats['total_views']) }}</div>
        </div>
        <x-mc-icon name="emerald" :size="28" />
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Thành viên ({{ $stats['total_authors'] }} Tác giả)</div>
          <div class="h3 fw-bold mb-0 mt-1">{{ $stats['total_users'] }}</div>
        </div>
        <x-mc-icon name="chest" :size="28" />
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Chờ duyệt / Bản tin</div>
          <div class="h3 fw-bold mb-0 mt-1 text-warning">{{ $stats['pending_posts'] }} <span class="text-muted fs-6 fw-normal">• {{ $stats['subscribers_count'] }} sub</span></div>
        </div>
        <x-mc-icon name="redstone-torch" :size="28" />
      </div>
    </div>
  </div>

  <!-- Thanh Tab phân khu Admin -->
  <ul class="nav nav-tabs mc-portal-tabs mb-4" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-admin-pending" type="button" role="tab">
        <x-mc-icon name="redstone-torch" :size="14" class="me-1" />Kiểm duyệt bài ({{ $stats['pending_posts'] }})
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-admin-taxonomy" type="button" role="tab">
        <x-mc-icon name="chest" :size="14" class="me-1" />Chuyên mục &amp; Thẻ
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-admin-feedback" type="button" role="tab">
        <x-mc-icon name="book" :size="14" class="me-1" />Bình luận &amp; Liên hệ
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-admin-users" type="button" role="tab">
        <x-mc-icon name="emerald" :size="14" class="me-1" />Người dùng ({{ $users->count() }})
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-admin-settings" type="button" role="tab">
        <x-mc-icon name="clock" :size="14" class="me-1" />Cài đặt CMS
      </button>
    </li>
  </ul>

  <div class="tab-content">
    <!-- Tab 1: Hàng đợi Kiểm duyệt Bài viết -->
    <div class="tab-pane fade show active" id="tab-admin-pending" role="tabpanel">
      <div class="mc-panel">
        <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
          <h5 class="mb-0 fw-bold">Hàng đợi Kiểm duyệt Bài viết</h5>
          <div class="d-flex gap-2">
            <a href="{{ route('admin.posts') }}" class="btn btn-sm btn-outline-primary">Tất cả bài viết ({{ $stats['total_posts'] }})</a>
            <a href="{{ route('author.posts.create') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i>Viết bài mới</a>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th class="ps-3">Bài viết</th>
                <th>Tác giả</th>
                <th>Chuyên mục</th>
                <th class="text-end pe-3">Quyết định</th>
              </tr>
            </thead>
            <tbody>
              @forelse($pendingPosts as $pp)
                <tr>
                  <td class="ps-3">
                    <a href="{{ route('blogs.show', $pp->slug) }}" class="fw-bold d-block">{{ $pp->title }}</a>
                    <span class="text-muted small">{{ Str::limit($pp->summary, 70) }} · {{ $pp->created_at->diffForHumans() }}</span>
                  </td>
                  <td class="small fw-semibold text-nowrap">{{ $pp->author?->name }}</td>
                  <td><span class="mc-count-badge">{{ $pp->category?->name }}</span></td>
                  <td class="text-end pe-3 text-nowrap">
                    <div class="d-inline-flex gap-1 align-items-center">
                      <a href="{{ route('blogs.show', $pp->slug) }}" class="btn btn-sm btn-outline-secondary" title="Xem"><i class="far fa-eye"></i></a>
                      <form action="{{ route('admin.posts.moderate', $pp) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="published" />
                        <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-check me-1"></i>Duyệt</button>
                      </form>
                      <form action="{{ route('admin.posts.moderate', $pp) }}" method="POST" class="d-inline"
                            onsubmit="const note = prompt('Nhập lý do từ chối bài viết này:', 'Vui lòng bổ sung trích dẫn và chỉnh sửa lại bố cục.'); if(note === null) return false; this.querySelector('[name=rejection_reason]').value = note;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="rejected" />
                        <input type="hidden" name="rejection_reason" value="" />
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i></button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center py-4 text-muted">
                    <i class="fas fa-check-circle text-success me-1"></i> Hiện không có bài viết nào đang chờ duyệt.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Tab 2: Chuyên mục & Thẻ -->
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
                  <button type="submit" class="btn btn-sm btn-primary w-100"><i class="fas fa-plus me-1"></i>Thêm</button>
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
          <div class="mc-panel h-100">
            <div class="p-3 border-bottom">
              <h5 class="mb-0 fw-bold">Thẻ chủ đề ({{ $tags->count() }})</h5>
            </div>
            <div class="p-3">
              <form action="{{ route('admin.tags.store') }}" method="POST" class="input-group input-group-sm mb-3 pb-3 border-bottom">
                @csrf
                <input type="text" name="name" class="form-control" placeholder="Tên thẻ mới (VD: DevSecOps)..." required />
                <button type="submit" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Thêm</button>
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

    <!-- Tab 3: Bình luận & Liên hệ -->
    <div class="tab-pane fade" id="tab-admin-feedback" role="tabpanel">
      <div class="row g-4" id="comments-section">
        <div class="col-lg-7">
          <div class="mc-panel h-100">
            <div class="p-3 border-bottom">
              <h5 class="mb-0 fw-bold">Bình luận bạn đọc gần đây</h5>
            </div>
            <div class="table-responsive">
              <table class="table table-sm align-middle mb-0">
                <thead>
                  <tr>
                    <th class="ps-3">Độc giả &amp; Nội dung</th>
                    <th>Trạng thái</th>
                    <th class="text-end pe-3">Kiểm duyệt</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($recentComments as $c)
                    <tr>
                      <td class="ps-3">
                        <div class="fw-semibold small">{{ $c->user?->name ?? 'Độc giả' }}</div>
                        <div class="text-muted small">{{ Str::limit($c->comment, 68) }}</div>
                        @if($c->post)
                          <a href="{{ route('blogs.show', $c->post->slug) }}" class="small text-primary">{{ Str::limit($c->post->title, 40) }}</a>
                        @endif
                      </td>
                      <td><span class="portal-badge {{ $c->status }}">{{ $cStatusMap[$c->status] ?? $c->status }}</span></td>
                      <td class="text-end pe-3 text-nowrap">
                        @if($c->status !== 'approved')
                          <form action="{{ route('admin.comments.moderate', $c) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="approved" />
                            <button type="submit" class="btn btn-sm btn-outline-success py-0 px-2">Duyệt</button>
                          </form>
                        @endif
                        <form action="{{ route('admin.comments.destroy', $c) }}" method="POST" class="d-inline">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="fas fa-trash-alt"></i></button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="3" class="text-center py-4 text-muted">Chưa có bình luận nào.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-lg-5" id="messages-section">
          <div class="mc-panel h-100">
            <div class="p-3 border-bottom">
              <h5 class="mb-0 fw-bold">Hộp thư Liên hệ</h5>
            </div>
            <div class="p-3">
              @forelse($contactMessages as $msg)
                <div class="border p-3 mb-2 {{ $msg->is_read ? 'bg-body-tertiary' : 'border-warning' }}">
                  <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                    <strong class="small text-truncate">{{ $msg->name }} ({{ $msg->email }})</strong>
                    @if(! $msg->is_read)
                      <form action="{{ route('admin.messages.read', $msg) }}" method="POST" class="flex-shrink-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-warning py-0 px-2" style="font-size: 11px;">Đã đọc</button>
                      </form>
                    @else
                      <span class="mc-count-badge">Đã đọc</span>
                    @endif
                  </div>
                  <div class="fw-semibold small text-primary">{{ $msg->subject }}</div>
                  <p class="small text-muted mb-0">{{ Str::limit($msg->message, 110) }}</p>
                </div>
              @empty
                <p class="text-muted small mb-0">Chưa có tin nhắn liên hệ nào.</p>
              @endforelse
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 4: Người dùng & Phân quyền -->
    <div class="tab-pane fade" id="tab-admin-users" role="tabpanel">
      <div class="mc-panel" id="users-section">
        <div class="p-3 border-bottom">
          <h5 class="mb-0 fw-bold">Người dùng &amp; Phân quyền ({{ $users->count() }})</h5>
        </div>
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th class="ps-3">Người dùng</th>
                <th>Tài khoản</th>
                <th>Số bài</th>
                <th>Vai trò &amp; Trạng thái</th>
              </tr>
            </thead>
            <tbody>
              @foreach($users as $u)
                <tr>
                  <td class="ps-3">
                    <div class="d-flex align-items-center gap-2">
                      <img src="{{ $u->avatar_url }}" class="border border-dark" style="width: 34px; height: 34px; object-fit: cover;" alt="{{ $u->name }}" />
                      <div>
                        <div class="fw-bold small">{{ $u->name }}</div>
                        @if($u->authorProfile && ! $u->authorProfile->is_approved)
                          <span class="badge bg-warning text-dark">Đang xin duyệt Tác giả</span>
                        @endif
                      </div>
                    </div>
                  </td>
                  <td class="small">
                    <div>{{ $u->email }}</div>
                    <code class="text-muted">{{ '@' . $u->username }}</code>
                  </td>
                  <td><span class="mc-count-badge">{{ $u->posts_count }}</span></td>
                  <td>
                    <form action="{{ route('admin.users.role', $u) }}" method="POST" class="d-flex gap-2 align-items-center">
                      @csrf
                      @method('PATCH')
                      <select name="role_id" class="form-select form-select-sm" style="max-width: 155px;">
                        @foreach($roles as $r)
                          <option value="{{ $r->id }}" {{ (int) $u->role_id === $r->id ? 'selected' : '' }}>{{ $r->display_name }}</option>
                        @endforeach
                      </select>
                      <select name="status" class="form-select form-select-sm" style="max-width: 130px;">
                        <option value="active" {{ $u->status === 'active' ? 'selected' : '' }}>Hoạt động</option>
                        <option value="pending" {{ $u->status === 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                        <option value="banned" {{ $u->status === 'banned' ? 'selected' : '' }}>Đã khóa</option>
                      </select>
                      <button type="submit" class="btn btn-sm btn-outline-primary">Lưu</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Tab 5: Cài đặt CMS & Trang tĩnh -->
    <div class="tab-pane fade" id="tab-admin-settings" role="tabpanel">
      <div class="mc-panel" id="settings-section">
        <div class="p-3 border-bottom">
          <h5 class="mb-0 fw-bold">Cấu hình Tòa soạn &amp; Nội dung Trang tĩnh</h5>
        </div>
        <div class="p-4">
          <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Tên tòa soạn / Website</label>
                <input type="text" name="site_name" value="{{ old('site_name', $globalSettings['site_name']) }}" class="form-control form-control-sm" required />
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Khẩu hiệu (Tagline)</label>
                <input type="text" name="site_tagline" value="{{ old('site_tagline', $globalSettings['site_tagline']) }}" class="form-control form-control-sm" required />
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Email liên hệ</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $globalSettings['contact_email']) }}" class="form-control form-control-sm" required />
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Đường dây nóng</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $globalSettings['contact_phone']) }}" class="form-control form-control-sm" required />
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Địa chỉ tòa soạn</label>
                <input type="text" name="contact_address" value="{{ old('contact_address', $globalSettings['contact_address']) }}" class="form-control form-control-sm" required />
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Mô tả chân trang (Footer)</label>
                <input type="text" name="footer_description" value="{{ old('footer_description', $globalSettings['footer_description']) }}" class="form-control form-control-sm" required />
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Dòng bản quyền (Copyright)</label>
                <input type="text" name="footer_copyright" value="{{ old('footer_copyright', $globalSettings['footer_copyright']) }}" class="form-control form-control-sm" required />
              </div>
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Nhãn hộp bản tin</label>
                <input type="text" name="newsletter_kicker" value="{{ old('newsletter_kicker', $globalSettings['newsletter_kicker']) }}" class="form-control form-control-sm" required />
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Tiêu đề hộp bản tin</label>
                <input type="text" name="newsletter_title" value="{{ old('newsletter_title', $globalSettings['newsletter_title']) }}" class="form-control form-control-sm" required />
              </div>
              <div class="col-md-5">
                <label class="form-label small fw-semibold">Mô tả hộp bản tin</label>
                <input type="text" name="newsletter_desc" value="{{ old('newsletter_desc', $globalSettings['newsletter_desc']) }}" class="form-control form-control-sm" required />
              </div>
            </div>

            <div class="row g-4 border-top pt-3">
              <div class="col-12">
                <label class="form-label small fw-semibold" for="about_title">Tiêu đề trang Giới thiệu</label>
                <input type="text" id="about_title" name="about_title" value="{{ old('about_title', $aboutPage?->title ?? 'Giới thiệu Tòa soạn & Ban biên tập') }}" class="form-control form-control-sm mb-2" required />
                <label class="form-label small fw-semibold" for="about_content">Nội dung trang Giới thiệu</label>
                <textarea id="about_content" name="about_content" rows="7" class="form-control">{{ old('about_content', $aboutPage?->content ?? '') }}</textarea>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold" for="privacy_title">Tiêu đề trang Chính sách bảo mật</label>
                <input type="text" id="privacy_title" name="privacy_title" value="{{ old('privacy_title', $privacyPage?->title ?? 'Chính sách bảo mật & Điều khoản sử dụng') }}" class="form-control form-control-sm mb-2" required />
                <label class="form-label small fw-semibold" for="privacy_content">Nội dung trang Chính sách bảo mật</label>
                <textarea id="privacy_content" name="privacy_content" rows="7" class="form-control">{{ old('privacy_content', $privacyPage?->content ?? '') }}</textarea>
              </div>
            </div>

            <div class="mt-4 text-end">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i>Lưu cấu hình &amp; Trang tĩnh
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>
  <script>
    (() => {
      const mountAdminEditors = () => {
        if (!window.HuitTinyMce) return;
        window.HuitTinyMce.mount([
          { selector: '#about_content', height: 290 },
          { selector: '#privacy_content', height: 290 },
        ], {
          uploadUrl: @json(route('author.media.upload')),
          csrfToken: @json(csrf_token()),
        });
      };

      const settingsTabBtn = document.querySelector('[data-bs-target="#tab-admin-settings"]');
      const settingsPane = document.getElementById('tab-admin-settings');
      let initialized = false;

      const ensureMounted = () => {
        if (initialized) return;
        initialized = true;
        mountAdminEditors();
      };

      if (settingsPane && settingsPane.classList.contains('show')) {
        ensureMounted();
      }
      settingsTabBtn?.addEventListener('shown.bs.tab', ensureMounted);

      document.querySelector('#settings-section form')?.addEventListener('submit', () => {
        if (window.tinymce) window.tinymce.triggerSave();
      });
    })();
  </script>
@endpush
