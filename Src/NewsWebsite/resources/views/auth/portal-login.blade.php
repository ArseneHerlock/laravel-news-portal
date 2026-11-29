<!DOCTYPE html>
<html class="no-js" lang="vi">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Đăng nhập Hệ thống - Zaira News</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" href="{{ asset('assets/img/logo-dark.svg') }}" type="image/svg+xml">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/backend/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/backend/css/app-V2aRcIkD.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/backend/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/backend/css/custom.css') }}">
  <style>
    .btn-primary { background-color: #f4796c; border-color: #f4796c; }
    .btn-primary:hover { background-color: #e0675a; border-color: #e0675a; }
    .text-primary { color: #f4796c !important; }
    
    .login-bg {
      background: linear-gradient(135deg, #183354 0%, #0f233b 100%);
      position: relative;
      overflow: hidden;
    }
    .login-bg::before {
      content: '';
      position: absolute;
      top: -20%; left: -10%;
      width: 500px; height: 500px;
      background: radial-gradient(circle, rgba(244,121,108,0.15) 0%, rgba(244,121,108,0) 70%);
      border-radius: 50%;
    }
    .login-bg::after {
      content: '';
      position: absolute;
      bottom: -20%; right: -10%;
      width: 600px; height: 600px;
      background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0) 70%);
      border-radius: 50%;
    }
  </style>
</head>
<body class="!overflow-y-auto bg-white sm:bg-bg">
  <div class="min-h-screen sm:p-6 grid lg:grid-cols-2 gap-6 overflow-y-auto">
    
    <!-- Cột Trái: Branding -->
    <div class="hidden lg:flex login-bg flex-col justify-between rounded-2xl overflow-hidden p-8 relative">
      <div class="position-relative z-1">
        <a href="{{ route('home') }}">
          <img src="{{ asset('assets/img/logo-light.svg') }}" alt="Zaira" style="max-height: 50px; width: auto; object-fit: contain;" />
        </a>
      </div>
      
      <div class="my-auto text-center px-4 position-relative z-1">
        <span class="badge bg-danger mb-4 px-4 py-2 text-uppercase" style="letter-spacing: 1px;">
            Zaira News & Magazine
        </span>
        <h1 class="text-[36px] leading-[120%] text-white font-semibold mb-4">Chào mừng trở lại!</h1>
        <p class="text-white/75 mb-5 text-lg">
            Đăng nhập để truy cập vào không gian làm việc của bạn. Hệ thống tự động nhận diện vai trò Độc giả, Tác giả hoặc Quản trị viên.
        </p>
        
        <!-- Ảnh SVG Minh họa Tòa soạn Tin tức -->
        <div class="mx-auto" style="max-width: 420px;">
            <svg viewBox="0 0 500 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                <ellipse cx="250" cy="370" rx="180" ry="20" fill="#0A1929" opacity="0.4"/>
                <rect x="100" y="150" width="300" height="220" rx="10" fill="#1E3A5F"/>
                <rect x="120" y="170" width="260" height="180" rx="6" fill="#284D7A"/>
                <rect x="140" y="190" width="40" height="40" rx="4" fill="#F4796C" opacity="0.8"/>
                <rect x="200" y="190" width="40" height="40" rx="4" fill="#F4796C" opacity="0.4"/>
                <rect x="260" y="190" width="40" height="40" rx="4" fill="#F4796C" opacity="0.8"/>
                <rect x="320" y="190" width="40" height="40" rx="4" fill="#F4796C" opacity="0.4"/>
                <rect x="140" y="250" width="40" height="40" rx="4" fill="#F4796C" opacity="0.4"/>
                <rect x="200" y="250" width="40" height="40" rx="4" fill="#F4796C" opacity="0.8"/>
                <rect x="260" y="250" width="40" height="40" rx="4" fill="#F4796C" opacity="0.4"/>
                <rect x="320" y="250" width="40" height="40" rx="4" fill="#F4796C" opacity="0.8"/>
                <rect x="210" y="310" width="80" height="60" rx="4" fill="#0F233B"/>
                <rect x="220" y="320" width="60" height="50" rx="2" fill="#183354"/>
                <rect x="240" y="100" width="20" height="50" fill="#F4796C"/>
                <circle cx="250" cy="100" r="10" fill="#F4796C"/>
                <path d="M230 110 Q250 90 270 110" stroke="#F4796C" stroke-width="4" stroke-linecap="round"/>
                <path d="M220 120 Q250 80 280 120" stroke="#F4796C" stroke-width="4" stroke-linecap="round" opacity="0.5"/>
                <g transform="translate(60, 200) rotate(-15)">
                    <rect width="80" height="100" rx="4" fill="#FFFFFF" opacity="0.9"/>
                    <rect x="10" y="15" width="60" height="8" rx="2" fill="#183354"/>
                    <rect x="10" y="30" width="40" height="6" rx="2" fill="#E5E7EB"/>
                    <rect x="10" y="42" width="60" height="6" rx="2" fill="#E5E7EB"/>
                    <rect x="10" y="54" width="50" height="6" rx="2" fill="#E5E7EB"/>
                    <rect x="10" y="70" width="60" height="20" rx="2" fill="#F4796C" opacity="0.3"/>
                </g>
                <g transform="translate(360, 180) rotate(10)">
                    <rect width="80" height="100" rx="4" fill="#FFFFFF" opacity="0.9"/>
                    <rect x="10" y="15" width="60" height="8" rx="2" fill="#183354"/>
                    <rect x="10" y="30" width="40" height="6" rx="2" fill="#E5E7EB"/>
                    <rect x="10" y="42" width="60" height="6" rx="2" fill="#E5E7EB"/>
                    <rect x="10" y="54" width="50" height="6" rx="2" fill="#E5E7EB"/>
                </g>
            </svg>
        </div>
      </div>
      
      <div class="text-white/50 text-sm text-center position-relative z-1">
        Hệ thống Mã nguồn mở • Nhóm 14DHTH07
      </div>
    </div>

    <!-- Cột Phải: Form Đăng nhập -->
    <div class="w-full flex items-center justify-center sm:p-6">
      <div class="w-full max-w-[540px] h-fit bg-white p-6 sm:p-10 rounded-2xl shadow-sm border">
        <div class="mb-6">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h3 fw-bold mb-0">Đăng nhập</h2>
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-home me-1"></i>Trang chủ</a>
          </div>
          <p class="text-muted small mb-0">Vui lòng nhập tài khoản để tiếp tục.</p>
        </div>

        @if($errors->any())
          <div class="alert alert-danger py-2 small">
            @foreach($errors->all() as $err)
              <div>{{ $err }}</div>
            @endforeach
          </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
          @csrf
          <div class="mb-4">
            <label class="form-label fw-semibold" for="email">Địa chỉ Email</label>
            <input name="email" id="email" type="email" class="form-control form-control-lg"
                   placeholder="Nhập email của bạn" value="{{ old('email') }}" required />
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold" for="password">Mật khẩu</label>
            <div class="position-relative">
              <input type="password" name="password" id="password"
                     placeholder="Nhập mật khẩu" class="form-control form-control-lg pe-5" required />
              <button type="button" class="btn btn-sm btn-link position-absolute top-50 end-0 translate-middle-y me-2 text-secondary"
                      onclick="togglePassword('password')">
                <i class="far fa-eye"></i>
              </button>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
              <input id="remember" name="remember" type="checkbox" class="form-check-input" checked />
              <label for="remember" class="form-check-label small">Ghi nhớ đăng nhập</label>
            </div>
            <div class="small">
              <a href="{{ route('register') }}" class="text-primary fw-semibold">Đăng ký tài khoản mới</a>
            </div>
          </div>

          <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">Đăng nhập</button>
        </form>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/js/zaira-lite.js') }}"></script>
</body>
</html>