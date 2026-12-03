<!doctype html>
<html lang="vi" data-speech-locale="{{ config('huit.speech_locale', 'vi-VN') }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" href="{{ asset('assets/img/logo-dark.svg') }}" type="image/svg+xml" />
    <title>@yield('title', $globalSettings['site_name'])</title>
    <meta name="description" content="@yield('meta_description', $globalSettings['site_tagline'])" />
    <link rel="alternate" type="application/rss+xml" title="Huit RSS Feed" href="{{ route('rss.feed') }}" />

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome-all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/editorial.css') }}" />
    <script>document.documentElement.setAttribute('data-bs-theme',localStorage.getItem('huit_theme')||'light');</script>
    @stack('styles')
  </head>
  <body>
    @yield('reading_progress')

    @if(\App\Http\Controllers\AuthController::isDemoEnabled())
      <div class="huit-demo-bar">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge bg-danger">THỬ NGHIỆM</span>
            <span class="d-none d-md-inline">Chuyển nhanh:</span>
            <a href="{{ route('demo.switch', 'user') }}" class="demo-pill {{ auth()->check() && auth()->user()->isUser() ? 'active' : '' }}">Độc giả</a>
            <a href="{{ route('demo.switch', 'author') }}" class="demo-pill {{ auth()->check() && auth()->user()->isAuthor() ? 'active' : '' }}">Tác giả</a>
            <a href="{{ route('demo.switch', 'admin') }}" class="demo-pill {{ auth()->check() && auth()->user()->isAdmin() ? 'active' : '' }}">Quản trị</a>
          </div>
          <div>
            @auth
              <span>Tài khoản: <strong class="text-white">{{ auth()->user()->name }}</strong></span>
            @else
              <span>Khách vãng lai</span>
            @endauth
          </div>
        </div>
      </div>
    @endif

    @php
      $todayLabel = ucfirst(now()->locale('vi')->translatedFormat('l, d/m/Y'));
    @endphp

    <!-- Thanh đầu báo phong cách Minecraft (Báo Điện Tử) -->
    <header>
      <div class="mc-grass-strip"></div>
      <div class="news-masthead py-2">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
          <div class="d-flex align-items-center gap-3">
            <a href="{{ route('home') }}" class="d-inline-flex align-items-center">
              <img src="{{ asset('assets/img/logo-dark.svg') }}" alt="Huit News" height="36" class="logo-for-light" />
              <img src="{{ asset('assets/img/logo-light.svg') }}" alt="Huit News" height="36" class="logo-for-dark" />
            </a>
            <span class="d-none d-md-inline border-start ps-3 small text-muted">{{ $todayLabel }}</span>
          </div>

          <div class="d-flex align-items-center gap-2 gap-md-3 flex-wrap">
            <nav class="d-none d-lg-flex align-items-center gap-3 small fw-semibold me-1" aria-label="Điều hướng trang chính">
              <a href="{{ route('blogs.index') }}" class="{{ request()->routeIs('blogs.index') && ! request('category') ? 'text-primary' : 'text-muted' }}">
                <i class="far fa-newspaper me-1"></i>Tất cả tin
              </a>
              <a href="{{ route('pages.about') }}" class="{{ request()->routeIs('pages.about') ? 'text-primary' : 'text-muted' }}">
                Tòa soạn
              </a>
              <a href="{{ route('pages.contact') }}" class="{{ request()->routeIs('pages.contact') ? 'text-primary' : 'text-muted' }}">
                Liên hệ
              </a>
            </nav>

            <form action="{{ route('blogs.index') }}" method="GET" class="d-none d-sm-flex" role="search">
              <div class="input-group input-group-sm" style="width: 215px;">
                <input value="{{ request('search') }}" name="search" type="search" class="form-control" placeholder="Tìm kiếm tin tức...">
                <button class="btn btn-outline-secondary" type="submit" aria-label="Tìm kiếm">
                  <i class="fas fa-search"></i>
                </button>
              </div>
            </form>

            <button type="button" class="mc-theme-toggle" aria-label="Chuyển chế độ Sáng / Tối">
              <x-mc-icon name="clock" :size="16" class="mc-theme-clock" />
              <x-mc-icon name="torch" :size="16" class="mc-theme-torch d-none" />
              <span class="mc-theme-label d-none d-md-inline">Ban đêm</span>
            </button>

            @auth
              <a href="{{ auth()->user()->dashboardRoute() }}" class="btn btn-sm btn-outline-secondary fw-semibold">
                <i class="far fa-user me-1"></i>{{ Str::words(auth()->user()->name, 2, '') }}
              </a>
              <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger" title="Đăng xuất">
                  <i class="fas fa-sign-out-alt"></i>
                </button>
              </form>
            @else
              <a href="{{ route('login') }}" class="btn btn-sm btn-link text-decoration-none fw-semibold px-2">
                <i class="far fa-user me-1"></i>Đăng nhập
              </a>
              <a href="{{ route('register') }}" class="btn btn-sm btn-primary fw-semibold">Đăng ký</a>
            @endauth
          </div>
          <nav class="d-flex d-lg-none w-100 justify-content-center gap-3 pt-2 border-top small fw-semibold" aria-label="Điều hướng di động">
            <a href="{{ route('blogs.index') }}" class="{{ request()->routeIs('blogs.index') && ! request('category') ? 'text-primary' : 'text-muted' }}">Tất cả tin</a>
            <a href="{{ route('pages.about') }}" class="{{ request()->routeIs('pages.about') ? 'text-primary' : 'text-muted' }}">Tòa soạn</a>
            <a href="{{ route('pages.contact') }}" class="{{ request()->routeIs('pages.contact') ? 'text-primary' : 'text-muted' }}">Liên hệ</a>
          </nav>
        </div>
      </div>

      <!-- Thanh Chuyên mục kiểu Minecraft Hotbar (Chỉ chứa Chuyên mục tin tức) -->
      <nav class="news-cat-bar" aria-label="Chuyên mục tin tức">
        <div class="container">
          <div class="news-cat-nav">
            <a href="{{ route('home') }}" class="news-cat-link {{ request()->routeIs('home') ? 'active' : '' }}" title="Trang chủ">
              <i class="fas fa-home"></i>
            </a>
            @foreach($globalMenuCategories as $menuCat)
              <a href="{{ route('blogs.index', ['category' => $menuCat->slug]) }}"
                 class="news-cat-link {{ request('category') === $menuCat->slug ? 'active' : '' }}">
                {{ $menuCat->name }}
              </a>
            @endforeach
          </div>
        </div>
      </nav>
    </header>

    <!-- Thông báo hệ thống -->
    @if(session('success') || session('error') || $errors->any())
      <div class="container mt-3">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
          </div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
          </div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
            <div class="fw-bold mb-1"><i class="fas fa-exclamation-circle me-1"></i>Vui lòng kiểm tra lại thông tin:</div>
            <ul class="mb-0 ps-3">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
          </div>
        @endif
      </div>
    @endif

    <main>
      @yield('content')
    </main>

    <!-- Chân trang báo điện tử -->
    <footer class="border-top mt-5 pt-4 pb-4 bg-body-tertiary">
      <div class="container">
        <div class="row g-4 pb-4 border-bottom">
          <div class="col-lg-4">
            <a href="{{ route('home') }}" class="d-inline-block mb-2">
              <img src="{{ asset('assets/img/logo-dark.svg') }}" alt="Huit" height="30" class="logo-for-light" />
              <img src="{{ asset('assets/img/logo-light.svg') }}" alt="Huit" height="30" class="logo-for-dark" />
            </a>
            <p class="small text-muted mb-2">
              {{ $globalSettings['footer_description'] }}
            </p>
            <div class="small text-muted">
              <i class="fas fa-envelope me-1"></i> {{ $globalSettings['contact_email'] }} • {{ $globalSettings['contact_phone'] }}
            </div>
          </div>

          <div class="col-6 col-lg-2">
            <h6 class="fw-bold small text-uppercase mb-2">Chuyên mục</h6>
            <ul class="list-unstyled small d-flex flex-column gap-1 mb-0 text-muted">
              @foreach($globalMenuCategories->take(6) as $cat)
                <li><a href="{{ route('blogs.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a></li>
              @endforeach
            </ul>
          </div>

          <div class="col-6 col-lg-3">
            <h6 class="fw-bold small text-uppercase mb-2">Tòa soạn &amp; Tài khoản</h6>
            <ul class="list-unstyled small d-flex flex-column gap-1 mb-0 text-muted">
              <li><a href="{{ route('user.login') }}">Đăng nhập Độc giả</a></li>
              <li><a href="{{ route('author.login') }}">Góc Tác giả / Phóng viên</a></li>
              <li><a href="{{ route('admin.login') }}">Trang Quản trị Biên tập</a></li>
              <li><a href="{{ route('pages.about') }}">Giới thiệu Tòa soạn</a></li>
              <li><a href="{{ route('pages.privacy') }}">Chính sách &amp; Điều khoản</a></li>
            </ul>
          </div>

          <div class="col-lg-3">
            <h6 class="fw-bold small text-uppercase mb-2">Nhận bản tin Huit</h6>
            <p class="small text-muted mb-2">Điểm tin nổi bật gửi qua email mỗi sáng.</p>
            <form action="{{ route('newsletter.subscribe') }}" method="POST">
              @csrf
              <div class="input-group input-group-sm">
                <input type="email" name="email" class="form-control" placeholder="Email của bạn..." required />
                <button class="btn btn-primary" type="submit">Đăng ký</button>
              </div>
            </form>
          </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 small text-muted gap-2">
          <span>© {{ date('Y') }} {{ $globalSettings['footer_copyright'] }}</span>
          <div class="d-flex gap-3">
            <a href="{{ route('pages.contact') }}">Liên hệ quảng cáo &amp; tòa soạn</a>
            <a href="{{ route('rss.feed') }}" target="_blank"><i class="fas fa-rss text-warning me-1"></i>RSS</a>
          </div>
        </div>
      </div>
      <div class="mc-bedrock-strip mt-4"></div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/huit-lite.js') }}"></script>
    @stack('scripts')
  </body>
</html>
