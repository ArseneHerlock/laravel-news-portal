<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>@yield('title', 'Không gian làm việc — Huit')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" href="{{ asset('assets/img/logo-dark.svg') }}" type="image/svg+xml">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/fontawesome-all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/editorial.css') }}">
  <script>document.documentElement.setAttribute('data-bs-theme',localStorage.getItem('huit_theme')||'light');</script>
  @stack('styles')
</head>
<body>
  @php
    $currentUser = auth()->user();
  @endphp

  <div class="portal-shell">
    <!-- Thanh điều hướng bên trái -->
    <aside id="main-sidebar" class="portal-sidebar">
      <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
        <a href="{{ route('home') }}" class="d-flex align-items-center">
          <img src="{{ asset('assets/img/logo-dark.svg') }}" alt="Huit" height="32" class="logo-for-light">
          <img src="{{ asset('assets/img/logo-light.svg') }}" alt="Huit" height="32" class="logo-for-dark">
        </a>
        <button id="sidebar-toggler-2" class="btn btn-sm btn-light d-xl-none" aria-label="Đóng menu">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <div class="p-3 d-flex flex-column gap-1 flex-grow-1 overflow-auto">
        <div class="text-uppercase text-muted fw-bold px-2 mb-1" style="font-size: 11px; letter-spacing: .06em;">
          {{ $currentUser->isAdmin() ? 'Trang Quản trị' : ($currentUser->isAuthor() ? 'Góc Tác giả' : 'Tài khoản Độc giả') }}
        </div>

        @if($currentUser->isAdmin())
          <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i><span>Tổng quan Hệ thống</span>
          </a>
          <a href="{{ route('admin.posts') }}" class="nav-link {{ request()->routeIs('admin.posts') ? 'active' : '' }}">
            <i class="fas fa-newspaper"></i><span>Quản lý &amp; Duyệt bài</span>
          </a>
          <a href="{{ route('author.posts.create') }}" class="nav-link {{ request()->routeIs('author.posts.create') ? 'active' : '' }}">
            <i class="fas fa-plus-circle"></i><span>Viết bài mới</span>
          </a>
          <a href="{{ route('admin.dashboard') }}#categories-section" class="nav-link">
            <i class="fas fa-folder-open"></i><span>Chuyên mục &amp; Thẻ</span>
          </a>
          <a href="{{ route('admin.dashboard') }}#comments-section" class="nav-link">
            <i class="fas fa-comments"></i><span>Kiểm duyệt Bình luận</span>
          </a>
          <a href="{{ route('admin.dashboard') }}#users-section" class="nav-link">
            <i class="fas fa-users-cog"></i><span>Người dùng &amp; Phân quyền</span>
          </a>
          <a href="{{ route('admin.dashboard') }}#messages-section" class="nav-link">
            <i class="fas fa-envelope-open-text"></i><span>Hộp thư Liên hệ</span>
          </a>
          <a href="{{ route('admin.dashboard') }}#settings-section" class="nav-link">
            <i class="fas fa-sliders-h"></i><span>Cài đặt CMS &amp; Trang tĩnh</span>
          </a>
        @elseif($currentUser->isAuthor())
          <a href="{{ route('author.dashboard') }}" class="nav-link {{ request()->routeIs('author.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-line"></i><span>Bảng điều khiển</span>
          </a>

          @php
            $blogGroupActive = request()->routeIs('author.posts*', 'author.comments*');
          @endphp
          <button class="nav-link w-100 text-start justify-content-between bg-transparent border-0" type="button"
                  data-bs-toggle="collapse" data-bs-target="#author-blog-menu" aria-expanded="{{ $blogGroupActive ? 'true' : 'false' }}">
            <span class="d-flex align-items-center gap-2"><i class="fas fa-newspaper"></i><span>Bài viết</span></span>
            <i class="fas fa-chevron-down small"></i>
          </button>
          <div class="collapse {{ $blogGroupActive ? 'show' : '' }} ps-3" id="author-blog-menu">
            <a href="{{ route('author.posts') }}" class="nav-link {{ request()->routeIs('author.posts') ? 'active' : '' }}">
              <i class="fas fa-list-ul"></i><span>Tất cả bài viết</span>
            </a>
            <a href="{{ route('author.posts.create') }}" class="nav-link {{ request()->routeIs('author.posts.create') ? 'active' : '' }}">
              <i class="fas fa-pen-nib"></i><span>Soạn bài mới</span>
            </a>
            <a href="{{ route('author.comments') }}" class="nav-link {{ request()->routeIs('author.comments*') ? 'active' : '' }}">
              <i class="fas fa-comments"></i><span>Bình luận bài viết</span>
            </a>
          </div>

          <a href="{{ route('author.saved') }}" class="nav-link {{ request()->routeIs('author.saved') ? 'active' : '' }}">
            <x-mc-icon name="chest" :size="15" /><span>Rương bài đã lưu</span>
          </a>
          <a href="{{ route('author.profile') }}" class="nav-link {{ request()->routeIs('author.profile*') ? 'active' : '' }}">
            <i class="fas fa-user-edit"></i><span>Hồ sơ Tác giả</span>
          </a>
          <a href="{{ route('author.password') }}" class="nav-link {{ request()->routeIs('author.password*') ? 'active' : '' }}">
            <i class="fas fa-key"></i><span>Đổi mật khẩu</span>
          </a>
          <a href="{{ route('author.tickets') }}" class="nav-link {{ request()->routeIs('author.tickets*') ? 'active' : '' }}">
            <i class="fas fa-headset"></i><span>Phiếu hỗ trợ</span>
          </a>
          <a href="{{ route('blogs.author', $currentUser->username) }}" class="nav-link" target="_blank">
            <i class="fas fa-id-badge"></i><span>Trang tác giả công khai</span>
          </a>
        @endif

        <div class="text-uppercase text-muted fw-bold px-2 mt-3 mb-1" style="font-size: 11px; letter-spacing: .06em;">
          Tài khoản cá nhân
        </div>
        <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
          <x-mc-icon name="chest" :size="16" /><span>Rương bài lưu &amp; Hồ sơ</span>
        </a>
        <a href="{{ route('home') }}" class="nav-link">
          <i class="fas fa-globe"></i><span>Về trang Tin tức</span>
        </a>
      </div>

      <div class="p-3 border-top">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-outline-danger btn-sm w-100">
            <i class="fas fa-sign-out-alt me-1"></i> Đăng xuất
          </button>
        </form>
      </div>
    </aside>

    <!-- Nội dung chính -->
    <div class="portal-main">
      <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center gap-3 flex-wrap">
        <div class="d-flex align-items-center gap-3">
          <button id="sidebar-toggler" class="btn btn-sm btn-light border d-xl-none" title="Mở/đóng menu">
            <i class="fas fa-bars"></i>
          </button>
          <h5 class="mb-0 fw-bold text-dark d-none d-md-block">@yield('page_heading', 'Không gian Biên tập Huit')</h5>
        </div>

        <div class="d-flex align-items-center gap-3 flex-wrap">
          @if(\App\Http\Controllers\AuthController::isDemoEnabled())
            <div class="btn-group btn-group-sm d-none d-lg-inline-flex" role="group" aria-label="Chuyển nhanh vai trò">
              <a href="{{ route('demo.switch', 'user') }}" class="btn {{ $currentUser->isUser() ? 'btn-primary' : 'btn-outline-secondary' }}">Độc giả</a>
              <a href="{{ route('demo.switch', 'author') }}" class="btn {{ $currentUser->isAuthor() ? 'btn-primary' : 'btn-outline-secondary' }}">Tác giả</a>
              <a href="{{ route('demo.switch', 'admin') }}" class="btn {{ $currentUser->isAdmin() ? 'btn-primary' : 'btn-outline-secondary' }}">Quản trị</a>
            </div>
          @endif

          <button type="button" class="mc-theme-toggle" aria-label="Chuyển chế độ Sáng / Tối">
            <x-mc-icon name="clock" :size="16" class="mc-theme-clock" />
            <x-mc-icon name="torch" :size="16" class="mc-theme-torch d-none" />
            <span class="mc-theme-label d-none d-sm-inline">Ban đêm</span>
          </button>

          <a href="{{ $currentUser->isAuthor() ? route('author.tickets') : ($currentUser->isAdmin() ? route('admin.dashboard').'#messages-section' : route('user.dashboard')) }}"
             class="btn btn-sm btn-outline-secondary" title="Thông báo &amp; Hỗ trợ">
            <i class="far fa-comment-dots"></i>
          </a>

          <a href="{{ route('home') }}" class="btn btn-sm btn-outline-dark">
            <i class="fas fa-external-link-alt me-1"></i> Xem trang chính
          </a>

          <div class="dropdown border-start ps-3">
            <button class="btn btn-sm btn-link text-decoration-none p-0 d-flex align-items-center gap-2 text-start dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="{{ $currentUser->avatar_url }}" class="border border-dark" style="width: 34px; height: 34px; object-fit: cover;" alt="{{ $currentUser->name }}">
              <div class="d-none d-sm-block lh-sm">
                <div class="fw-bold small text-dark">{{ $currentUser->name }}</div>
                <div class="text-muted" style="font-size: 11px;">{{ $currentUser->email }}</div>
              </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
              <li><a class="dropdown-item small" href="{{ $currentUser->isAuthor() ? route('author.profile') : route('user.dashboard') }}"><i class="fas fa-user me-2"></i>Hồ sơ của tôi</a></li>
              @if($currentUser->isAuthor())
                <li><a class="dropdown-item small" href="{{ route('author.password') }}"><i class="fas fa-key me-2"></i>Đổi mật khẩu</a></li>
              @endif
              <li><a class="dropdown-item small" href="{{ $currentUser->dashboardRoute() }}"><i class="fas fa-tachometer-alt me-2"></i>Bảng điều khiển</a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item small text-danger"><i class="fas fa-sign-out-alt me-2"></i>Đăng xuất</button>
                </form>
              </li>
            </ul>
          </div>
        </div>
      </header>

      <main class="p-4 flex-grow-1">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
            <ul class="mb-0 ps-3">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/js/huit-lite.js') }}"></script>
  @stack('scripts')
</body>
</html>
