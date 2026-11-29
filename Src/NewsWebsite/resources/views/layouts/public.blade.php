<!doctype html>
<html class="no-js" lang="{{ session('locale', 'vi') }}" dir="{{ session('direction', 'ltr') }}">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" href="{{ asset('assets/img/logo-dark.svg') }}" type="image/svg+xml" />
    <title>@yield('title', $globalSettings['site_name'] ?? 'Zaira — Cổng thông tin & Tạp chí')</title>
    <meta name="description" content="@yield('meta_description', $globalSettings['site_tagline'] ?? 'Zaira là nền tảng xuất bản tin tức đa vai trò hiện đại.')" />
    <link rel="alternate" type="application/rss+xml" title="Zaira News RSS Feed" href="{{ route('rss.feed') }}" />

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome-all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/flaticon.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/slick.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/default.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/zaira.css') }}" />
    <style>
      :root { --tg-primary-color: #f4796c; --tg-secondary-color: #183354; }
      #reading-progress-bar { position: fixed; top: 0; left: 0; height: 4px; width: 0%; background: linear-gradient(90deg, #f4796c, #ff9f43); z-index: 99999; transition: width 0.12s ease-out; }
      .site-header-row { min-width: 0; }
      .site-header-logo img { display: inline-block; width: min(145px, 100%); height: auto; max-height: 45px; }
      .site-header-row .navbar-wrap > ul { margin: 0 !important; }
      .site-header-row .navbar-wrap > ul > li > a { padding-inline: 12px; }
      .header-right-side { min-width: 0; gap: 12px !important; }
      .header-search-wrap form.site-search-form { width: clamp(220px, 24vw, 340px); min-width: 0; }
      .header-search-wrap form.site-search-form input.site-search-input { box-sizing: border-box; width: 100% !important; min-width: 0; }
      .header-search-wrap form.site-search-form button.site-search-button { inset-inline-end: 15px; margin: 0 !important; }
      .header-action .header-sine-in a .header-login-label { position: static !important; display: inline-block; width: auto !important; height: auto !important; inset: auto !important; transform: none !important; background: transparent !important; color: inherit !important; border-radius: 0 !important; font-size: 14px !important; font-style: normal; font-weight: 600; line-height: 1.2; }
      @media (max-width: 991.98px) {
        .header-search-wrap form.site-search-form { width: clamp(220px, 28vw, 280px); }
      }
      @media (min-width: 1200px) and (max-width: 1399.98px) {
        .site-header-row .navbar-wrap > ul > li > a { padding-inline: 9px; }
      }
      @media (max-width: 767.98px) {
        .site-header-logo img { width: min(132px, 100%); }
        .header-action .header-sine-in a .header-login-label { display: none !important; }
        .header-right-side { gap: 6px !important; }
      }
    </style>
    @stack('styles')
  </head>
  <body class="theme_1">
    @yield('reading_progress')

    <div class="darkmode-trigger" title="Chuyển chế độ Sáng / Tối">
      <label class="modeSwitch">
        <input type="checkbox" />
        <span class="icon"></span>
      </label>
    </div>

    <button class="scroll-top scroll-to-target" data-target="html" aria-label="Lên đầu trang">
      <i class="fas fa-angle-up"></i>
    </button>

    <header>
      <div id="header-fixed-height"></div>
      
      <div class="header-top-wrap">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-md-6">
              <div class="header-top-menu">
                <ul class="list-wrap d-flex flex-wrap gap-3 mb-0">
                  <li><a href="{{ route('blogs.index') }}">Tất cả bài viết</a></li>
                  <li><a href="{{ route('pages.about') }}">Ban biên tập</a></li>
                  <li><a href="{{ route('pages.contact') }}">Liên hệ tòa soạn</a></li>
                  <li><a href="{{ route('pages.privacy') }}">Bảo mật & Điều khoản</a></li>
                </ul>
              </div>
            </div>
            <div class="col-md-6">
              <div class="d-flex gap-3 justify-content-end align-items-center flex-nowrap">
                <div class="header-top-social d-none d-sm-flex align-items-center gap-2">
                  <h5 class="title mb-0 text-nowrap">Theo dõi:</h5>
                  <ul class="list-wrap d-flex gap-2 mb-0">
                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                    <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                  </ul>
                </div>
                <div class="dropdown">
                  <button class="btn btn-sm btn-outline-light dropdown-toggle py-1 px-2 text-nowrap" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-globe me-1"></i> {{ strtoupper(session('locale', 'vi')) }}
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end">
                    @foreach($globalLanguages as $lang)
                      <li>
                        <a class="dropdown-item {{ session('locale', 'vi') === $lang->code ? 'active' : '' }}" href="{{ route('language.switch', $lang->code) }}">
                          {{ $lang->name }}
                        </a>
                      </li>
                    @endforeach
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div id="sticky-header" class="menu-area">
        <div class="container">
            <div class="row g-0 align-items-center site-header-row">
            
            <!-- Left: Menu (4 cols) -->
            <div class="col-xl-5 col-lg-3 col-md-2 col-2">
              <div class="header-left-side d-flex align-items-center">
                <div class="offcanvas-toggle me-3 d-xl-none">
                  <a href="javascript:void(0)" class="menu-tigger"><span></span><span></span><span></span></a>
                </div>
                <div class="navbar-wrap main-menu d-none d-xl-flex">
                  <ul id="menu-primary-menu" class="navigation d-flex align-items-center mb-0" style="flex-wrap: nowrap; white-space: nowrap;">
                    <li class="{{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="menu-item-has-children {{ request()->routeIs('blogs.*') ? 'active' : '' }}">
                      <a href="{{ route('blogs.index') }}">Danh mục</a>
                      <ul class="sub-menu">
                        @foreach($globalMenuCategories as $menuCat)
                          <li><a href="{{ route('blogs.index', ['category' => $menuCat->slug]) }}">{{ $menuCat->name }}</a></li>
                        @endforeach
                      </ul>
                    </li>
                    <li class="{{ request()->routeIs('pages.about') ? 'active' : '' }}"><a href="{{ route('pages.about') }}">Giới thiệu</a></li>
                    <li class="{{ request()->routeIs('pages.contact') ? 'active' : '' }}"><a href="{{ route('pages.contact') }}">Liên hệ</a></li>
                    @auth
                      <li class="ms-3"><a href="{{ auth()->user()->dashboardRoute() }}" class="text-danger fw-bold"><i class="fas fa-th-large me-1"></i>Quản lý</a></li>
                    @endauth
                  </ul>
                </div>
              </div>
            </div>

            <!-- Center: Logo (4 cols) -->
            <div class="col-xl-2 col-lg-3 col-md-4 col-7 text-center">
              <div class="logo site-header-logo">
                <a href="{{ route('home') }}"><img src="{{ asset('assets/img/logo-dark.svg') }}" alt="Zaira News" /></a>
              </div>
            </div>

            <!-- Right: Search & Account (4 cols) -->
            <div class="col-xl-5 col-lg-6 col-md-6 col-3">
              <div class="header-right-side d-flex justify-content-end align-items-center gap-4 flex-nowrap">
                
                <!-- Thanh tìm kiếm -->
                <div class="header-search-wrap d-none d-md-block flex-shrink-1">
                  <form action="{{ route('blogs.index') }}" method="GET" class="d-flex align-items-center site-search-form">
                    <input value="{{ request('search') }}" name="search" type="text" class="site-search-input" placeholder="Tìm kiếm..." aria-label="Tìm kiếm bài viết" style="border: 1px solid #ddd; padding: 5px 15px; border-radius: 20px; outline: none;" />
                    <button type="submit" class="btn btn-link p-0 text-dark site-search-button" aria-label="Tìm kiếm"><i class="flaticon-search"></i></button>
                  </form>
                </div>

                <!-- Tài khoản -->
                <div class="header-action flex-shrink-0">
                  <ul class="list-wrap mb-0 d-flex align-items-center gap-2">
                    @auth
                      <li class="header-sine-in d-flex align-items-center gap-2">
                        <a href="{{ auth()->user()->dashboardRoute() }}" class="fw-semibold text-nowrap" title="{{ auth()->user()->name }}">
                          <i class="flaticon-user"></i> <strong class="header-login-label">{{ auth()->user()->name }}</strong>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline mb-0">
                          @csrf
                          <button type="submit" class="btn btn-sm btn-outline-danger ms-1 py-1 px-2" title="Đăng xuất"><i class="fas fa-sign-out-alt"></i></button>
                        </form>
                      </li>
                    @else
                      <li class="header-sine-in">
                        <a href="{{ route('login') }}"><i class="flaticon-user"></i> <strong class="header-login-label">Đăng nhập</strong></a>
                      </li>
                    @endauth
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="mobile-menu">
        <nav class="menu-box">
          <div class="close-btn"><i class="fas fa-times"></i></div>
          <div class="nav-logo"><a href="{{ route('home') }}"><img src="{{ asset('assets/img/logo-dark.svg') }}" alt="Zaira" /></a></div>
          <div class="menu-outer"></div>
        </nav>
      </div>
      <div class="menu-backdrop"></div>
    </header>

    <div class="container mt-3">
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
          <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif
      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
          <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif
    </div>

    <main class="fix">
      @yield('content')
    </main>

    <footer>
      <div class="footer-area">
        <div class="footer-top">
          <div class="container">
            <div class="row">
              <div class="col-lg-4 col-md-7">
                <div class="footer-widget">
                  <div class="fw-logo mb-3"><a href="{{ route('home') }}"><img src="{{ asset('assets/img/logo-light.svg') }}" alt="Zaira" style="max-height: 40px;" /></a></div>
                  <div class="footer-content">
                    <p>{{ $globalSettings['footer_description'] ?? 'Zaira là hệ thống xuất bản tin tức đa vai trò hiện đại.' }}</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-2 col-md-5 col-sm-6">
                <div class="footer-widget">
                  <h4 class="fw-title">Danh mục</h4>
                  <div class="footer-link-wrap">
                    <ul class="list-wrap">
                      @foreach($globalMenuCategories->take(5) as $cat)
                        <li><a href="{{ route('blogs.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a></li>
                      @endforeach
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="footer-widget">
                  <h4 class="fw-title">Cổng thông tin</h4>
                  <div class="footer-link-wrap">
                    <ul class="list-wrap">
                      <li><a href="{{ route('user.login') }}">Đăng nhập Độc giả</a></li>
                      <li><a href="{{ route('register') }}">Đăng ký Tài khoản</a></li>
                      <li><a href="{{ route('author.login') }}">Studio Tác giả</a></li>
                      <li><a href="{{ route('admin.login') }}">Quản trị hệ thống</a></li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="footer-widget">
                  <h4 class="fw-title">Bản tin hàng ngày</h4>
                  <p class="text-light opacity-75 small mb-3">Đăng ký để nhận tin tức mới nhất.</p>
                  <form action="{{ route('newsletter.subscribe') }}" method="POST">
                    @csrf
                    <div class="input-group">
                      <input type="email" name="email" class="form-control form-control-sm" placeholder="Email của bạn" required />
                      <button class="btn btn-primary btn-sm" type="submit">Gửi</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="footer-bottom">
          <div class="container">
            <div class="row align-items-center">
              <div class="col-md-6">
                <div class="footer-bottom-menu">
                  <ul class="list-wrap">
                    <li><a href="{{ route('pages.privacy') }}">Bảo mật & Điều khoản</a></li>
                    <li><a href="{{ route('pages.about') }}">Về chúng tôi</a></li>
                    <li><a href="{{ route('pages.contact') }}">Liên hệ</a></li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="copyright-text text-md-end">
                  <p>© {{ date('Y') }} Zaira News Portal — Nhóm 14DHTH07.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/zaira-lite.js') }}"></script>
    @stack('scripts')
  </body>
</html>
