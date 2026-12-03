@extends('layouts.portal')

@section('title', 'Tài khoản Độc giả — Huit')
@section('page_heading', 'Không gian Độc giả')

@section('content')
  <!-- Thống kê gọn -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Bài đã lưu</div>
          <div class="h3 fw-bold mb-0 mt-1">{{ $stats['bookmarks_count'] }}</div>
        </div>
        <x-mc-icon name="chest" :size="28" />
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Bình luận</div>
          <div class="h3 fw-bold mb-0 mt-1">{{ $stats['comments_count'] }}</div>
        </div>
        <x-mc-icon name="book" :size="28" />
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Đã duyệt</div>
          <div class="h3 fw-bold mb-0 mt-1 text-success">{{ $stats['approved_comments'] }}</div>
        </div>
        <x-mc-icon name="emerald" :size="28" />
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Phiếu hỗ trợ</div>
          <div class="h3 fw-bold mb-0 mt-1">{{ $stats['tickets_count'] }}</div>
        </div>
        <x-mc-icon name="torch" :size="28" />
      </div>
    </div>
  </div>

  <!-- Thanh Tab phân khu gọn gàng -->
  <ul class="nav nav-tabs mc-portal-tabs mb-4" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-reader-library" type="button" role="tab">
        <x-mc-icon name="chest" :size="15" class="me-1" />Rương bài &amp; Bình luận
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-reader-support" type="button" role="tab">
        <x-mc-icon name="torch" :size="15" class="me-1" />Hỗ trợ &amp; Làm Tác giả
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-reader-profile" type="button" role="tab">
        <x-mc-icon name="book" :size="15" class="me-1" />Hồ sơ &amp; Mật khẩu
      </button>
    </li>
  </ul>

  <div class="tab-content">
    <!-- Tab 1: Rương bài đã lưu & Bình luận -->
    <div class="tab-pane fade show active" id="tab-reader-library" role="tabpanel">
      <div class="row g-4">
        <div class="col-lg-7">
          <div class="mc-panel">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
              <h5 class="mb-0 fw-bold">Danh sách bài đã lưu</h5>
              <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-outline-primary">Đọc thêm tin</a>
            </div>
            <div class="p-3">
              @if($bookmarks->isEmpty())
                <div class="text-center py-4 text-muted">
                  <p class="mb-2">Rương bài lưu đang trống.</p>
                  <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-primary">Khám phá bài viết</a>
                </div>
              @else
                <div class="table-responsive">
                  <table class="table align-middle mb-0">
                    <thead>
                      <tr>
                        <th>Bài viết</th>
                        <th>Ngày lưu</th>
                        <th class="text-end">Thao tác</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($bookmarks as $bm)
                        @if($bm->post)
                          <tr>
                            <td>
                              <a href="{{ route('blogs.show', $bm->post->slug) }}" class="fw-semibold d-block">
                                {{ Str::limit($bm->post->title, 52) }}
                              </a>
                              <span class="mc-count-badge mt-1">{{ $bm->post->category?->name ?? 'Tin tức' }}</span>
                            </td>
                            <td class="small text-muted text-nowrap">{{ $bm->created_at->format('d/m/Y') }}</td>
                            <td class="text-end text-nowrap">
                              <a href="{{ route('blogs.show', $bm->post->slug) }}" class="btn btn-sm btn-outline-secondary me-1">Đọc</a>
                              <form action="{{ route('blogs.bookmark.toggle', $bm->post) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Bỏ lưu"><i class="fas fa-trash-alt"></i></button>
                              </form>
                            </td>
                          </tr>
                        @endif
                      @endforeach
                    </tbody>
                  </table>
                </div>
              @endif
            </div>
          </div>
        </div>

        <div class="col-lg-5 d-flex flex-column gap-4">
          <div class="mc-panel">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
              <h5 class="mb-0 fw-bold">Đang theo dõi qua Email</h5>
              <span class="mc-count-badge">{{ ($subscriptions ?? collect())->count() }}</span>
            </div>
            <div class="p-3">
              @forelse(($subscriptions ?? collect()) as $sub)
                <div class="d-flex justify-content-between align-items-center gap-2 {{ ! $loop->last ? 'border-bottom pb-2 mb-2' : '' }}">
                  <div class="small">
                    @if($sub->followable instanceof \App\Models\User)
                      <span class="badge bg-primary me-1">Tác giả</span>
                      <a href="{{ route('blogs.author', $sub->followable->username) }}" class="fw-semibold">{{ $sub->followable->name }}</a>
                    @elseif($sub->followable instanceof \App\Models\Category)
                      <span class="badge bg-success me-1">Chuyên mục</span>
                      <a href="{{ route('blogs.index', ['category' => $sub->followable->slug]) }}" class="fw-semibold">{{ $sub->followable->name }}</a>
                    @endif
                  </div>
                  <a href="{{ route('subscriptions.unsubscribe', $sub->unsubscribe_token) }}" class="btn btn-sm btn-outline-danger text-nowrap">Bỏ theo dõi</a>
                </div>
              @empty
                <p class="text-muted small mb-0">Bạn chưa theo dõi tác giả hoặc chuyên mục nào.</p>
              @endforelse
            </div>
          </div>

          <div class="mc-panel flex-grow-1">
            <div class="p-3 border-bottom">
              <h5 class="mb-0 fw-bold">Bình luận gần đây</h5>
            </div>
            <div class="p-3">
              @forelse($comments as $c)
                @php
                  $cStatusLabel = ['approved' => 'Đã duyệt', 'pending' => 'Chờ duyệt', 'rejected' => 'Từ chối'][$c->status] ?? $c->status;
                @endphp
                <div class="{{ ! $loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                  <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                    <a href="{{ $c->post ? route('blogs.show', $c->post->slug) : '#' }}" class="fw-semibold small text-primary text-truncate">
                      {{ $c->post?->title ?? 'Bài viết đã xóa' }}
                    </a>
                    <span class="portal-badge {{ $c->status }} flex-shrink-0">{{ $cStatusLabel }}</span>
                  </div>
                  <p class="small mb-1">{{ $c->comment }}</p>
                  <span class="text-muted" style="font-size: 11px;">{{ $c->created_at->diffForHumans() }}</span>
                </div>
              @empty
                <p class="text-muted small mb-0">Bạn chưa bình luận bài viết nào.</p>
              @endforelse
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 2: Hỗ trợ & Đăng ký Tác giả -->
    <div class="tab-pane fade" id="tab-reader-support" role="tabpanel">
      <div class="row g-4">
        <div class="col-lg-7">
          <div class="mc-panel">
            <div class="p-3 border-bottom">
              <h5 class="mb-0 fw-bold">Phiếu hỗ trợ kỹ thuật &amp; biên tập</h5>
            </div>
            <div class="p-3">
              <form action="{{ route('user.tickets.store') }}" method="POST" class="row g-2 mb-4 pb-3 border-bottom">
                @csrf
                <div class="col-sm-8">
                  <input type="text" name="subject" class="form-control form-control-sm" placeholder="Tiêu đề yêu cầu *" required />
                </div>
                <div class="col-sm-4">
                  <select name="priority" class="form-select form-select-sm" required>
                    <option value="low">Mức: Thấp</option>
                    <option value="medium" selected>Mức: Trung bình</option>
                    <option value="high">Mức: Cao</option>
                  </select>
                </div>
                <div class="col-12">
                  <textarea name="message" rows="2" class="form-control form-control-sm" placeholder="Mô tả vấn đề hoặc yêu cầu của bạn..." required></textarea>
                </div>
                <div class="col-12 text-end">
                  <button type="submit" class="btn btn-sm btn-primary">
                    <i class="fas fa-paper-plane me-1"></i>Gửi phiếu hỗ trợ
                  </button>
                </div>
              </form>

              @forelse($tickets as $t)
                @php
                  $tStatusLabel = ['open' => 'Đang mở', 'in_progress' => 'Đang xử lý', 'closed' => 'Đã đóng'][$t->status] ?? $t->status;
                @endphp
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                  <div>
                    <code class="small me-1">{{ $t->ticket_code }}</code>
                    <span class="fw-semibold small">{{ $t->subject }}</span>
                  </div>
                  <div class="d-flex gap-2 align-items-center">
                    <span class="mc-count-badge text-uppercase">{{ $t->priority }}</span>
                    <span class="portal-badge {{ $t->status === 'open' ? 'pending' : 'approved' }}">{{ $tStatusLabel }}</span>
                  </div>
                </div>
              @empty
                <p class="text-muted small mb-0">Bạn chưa gửi phiếu hỗ trợ nào.</p>
              @endforelse
            </div>
          </div>
        </div>

        @if($user->isUser())
          <div class="col-lg-5">
            <div class="mc-panel">
              <div class="p-3 border-bottom">
                <h5 class="mb-0 fw-bold">Đăng ký làm Tác giả</h5>
              </div>
              <div class="p-3">
                <p class="text-muted small">Bạn muốn viết và gửi bài lên Huit? Hãy gửi hồ sơ để Quản trị viên xét duyệt.</p>
                <form action="{{ route('user.request-author') }}" method="POST">
                  @csrf
                  <div class="mb-2">
                    <label class="form-label small fw-semibold">Chức danh / Chuyên môn</label>
                    <input type="text" name="designation" value="{{ old('designation', $user->authorProfile?->designation) }}" class="form-control form-control-sm" placeholder="VD: Cây bút Công nghệ & AI" required />
                  </div>
                  <div class="mb-3">
                    <label class="form-label small fw-semibold">Kinh nghiệm viết bài</label>
                    <textarea name="about" rows="3" class="form-control form-control-sm" required>{{ old('about', $user->authorProfile?->about) }}</textarea>
                  </div>
                  <button type="submit" class="btn btn-sm btn-primary w-100">Gửi đơn xin làm Tác giả</button>
                </form>
              </div>
            </div>
          </div>
        @endif
      </div>
    </div>

    <!-- Tab 3: Hồ sơ & Bảo mật -->
    <div class="tab-pane fade" id="tab-reader-profile" role="tabpanel">
      <div class="row g-4">
        <div class="col-lg-7">
          <div class="mc-panel">
            <div class="p-3 border-bottom">
              <h5 class="mb-0 fw-bold">Hồ sơ cá nhân</h5>
            </div>
            <div class="p-3">
              <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Họ và tên</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control form-control-sm" required />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Số điện thoại</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control form-control-sm" />
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-semibold">Ảnh đại diện</label>
                    <input type="file" name="avatar" accept="image/*" class="form-control form-control-sm" />
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-semibold">Giới thiệu ngắn</label>
                    <textarea name="bio" rows="3" class="form-control form-control-sm">{{ old('bio', $user->bio) }}</textarea>
                  </div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm mt-3">Lưu thay đổi hồ sơ</button>
              </form>
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="mc-panel">
            <div class="p-3 border-bottom">
              <h5 class="mb-0 fw-bold">Đổi mật khẩu</h5>
            </div>
            <div class="p-3">
              <form action="{{ route('user.password.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-2">
                  <label class="form-label small fw-semibold">Mật khẩu hiện tại</label>
                  <input type="password" name="current_password" class="form-control form-control-sm" required />
                </div>
                <div class="mb-2">
                  <label class="form-label small fw-semibold">Mật khẩu mới</label>
                  <input type="password" name="password" class="form-control form-control-sm" required />
                </div>
                <div class="mb-3">
                  <label class="form-label small fw-semibold">Xác nhận mật khẩu mới</label>
                  <input type="password" name="password_confirmation" class="form-control form-control-sm" required />
                </div>
                <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Cập nhật mật khẩu</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
