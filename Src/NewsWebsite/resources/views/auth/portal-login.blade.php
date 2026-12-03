<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>{{ $portalTitle }} — Huit</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" href="{{ asset('assets/img/logo-dark.svg') }}" type="image/svg+xml">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/fontawesome-all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/editorial.css') }}">
</head>
<body class="bg-light min-vh-100 d-flex align-items-center py-4">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-10">
        <div class="card border shadow-sm overflow-hidden rounded-4">
          <div class="row g-0">
            <div class="col-lg-5 bg-editorial-ink text-white p-4 p-lg-5 d-none d-lg-flex flex-column justify-content-between">
              <div>
                <a href="{{ route('home') }}">
                  <img src="{{ asset('assets/img/logo-light.svg') }}" alt="Huit" height="34" />
                </a>
              </div>
              <div class="my-4">
                <span class="badge bg-primary mb-3 px-3 py-2 text-uppercase">
                  {{ $portalRole === 'admin' ? 'Khu vực Quản trị viên' : 'Không gian Tác giả' }}
                </span>
                <h1 class="h2 text-white fw-bold mb-3">{{ $portalTitle }}</h1>
                <p class="text-secondary small mb-0">
                  Quản lý bài viết, quy trình kiểm duyệt biên tập, chuyên mục và thảo luận bạn đọc trên tòa soạn điện tử Huit.
                </p>
              </div>
              <div class="text-secondary small">
                Laravel 13 &amp; TiDB Cloud
              </div>
            </div>

            <div class="col-lg-7 p-4 p-sm-5 bg-white">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h4 fw-bold mb-0">{{ $portalTitle }}</h2>
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">
                  <i class="fas fa-home me-1"></i>Trang chủ
                </a>
              </div>
              <p class="text-muted small mb-4">Đăng nhập bằng tài khoản {{ $portalRole === 'admin' ? 'Quản trị viên' : 'Tác giả' }} để tiếp tục.</p>

              @if($errors->any())
                <div class="alert alert-danger py-2 small">
                  @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                  @endforeach
                </div>
              @endif

              @if(\App\Http\Controllers\AuthController::isDemoEnabled())
                <div class="p-3 mb-4 rounded border bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                  <div class="small">
                    <strong>Tài khoản mẫu:</strong> <code>{{ $demoEmail }}</code> / <code>{{ $demoPassword }}</code>
                  </div>
                  <button type="button" class="btn btn-sm btn-primary" data-demo-email="{{ $demoEmail }}" data-demo-pass="{{ $demoPassword }}">
                    Điền nhanh
                  </button>
                </div>
              @endif

              <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                <div class="mb-3">
                  <label class="form-label fw-semibold small" for="email">Địa chỉ Email</label>
                  <input name="email" id="email" type="email" class="form-control form-control-lg"
                         placeholder="Nhập email" value="{{ old('email', $demoEmail) }}" required />
                </div>

                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label fw-semibold small mb-1" for="password">Mật khẩu</label>
                    <a href="{{ route('password.request') }}" class="small text-primary">Quên mật khẩu?</a>
                  </div>
                  <div class="position-relative">
                    <input type="password" name="password" id="password"
                           placeholder="Nhập mật khẩu" value="{{ $demoPassword }}" class="form-control form-control-lg pe-5" required />
                    <button type="button" class="password-toggle-btn" data-toggle-password="password" aria-label="Ẩn/hiện mật khẩu">
                      <i class="far fa-eye"></i>
                    </button>
                  </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                  <div class="form-check">
                    <input id="remember" name="remember" type="checkbox" class="form-check-input" checked />
                    <label for="remember" class="form-check-label small">Ghi nhớ phiên</label>
                  </div>
                  <div class="small">
                    @if($portalRole === 'admin')
                      <a href="{{ route('author.login') }}" class="text-primary">Sang đăng nhập Tác giả</a>
                    @else
                      <a href="{{ route('admin.login') }}" class="text-primary">Sang đăng nhập Quản trị</a>
                    @endif
                  </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                  Đăng nhập {{ $portalRole === 'admin' ? 'Trang Quản trị' : 'Góc Tác giả' }}
                </button>
              </form>

              @if(\App\Http\Controllers\AuthController::isDemoEnabled())
                <div class="mt-4 pt-3 border-top text-center small">
                  Muốn vào thử nhanh?
                  <a href="{{ route('demo.switch', $portalRole) }}" class="fw-bold text-primary ms-1">
                    Đăng nhập 1 chạm với vai trò {{ $portalRole === 'admin' ? 'Quản trị' : 'Tác giả' }} <i class="fas fa-bolt"></i>
                  </a>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/js/huit-lite.js') }}"></script>
</body>
</html>