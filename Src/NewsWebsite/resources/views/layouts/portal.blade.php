<!DOCTYPE html>
<html class="no-js" lang="vi">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>@yield('title', 'Hệ thống Quản trị — Zaira News')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" href="{{ asset('assets/img/logo-dark.svg') }}" type="image/svg+xml">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/backend/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/backend/css/flowbite.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/backend/css/app-V2aRcIkD.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/backend/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/backend/css/custom.css') }}">
  <style>
    :root {
      --zaira-primary: #F4796C;
      --zaira-navy: #183354;
      --bs-primary: #F4796C;
      --bs-primary-rgb: 244, 121, 108;
      --bs-link-color: #F4796C;
      --bs-link-hover-color: #E0675A;
    }
    
    /* Override Bootstrap Primary Color */
    .btn-primary { background-color: var(--zaira-primary); border-color: var(--zaira-primary); color: #fff; }
    .btn-primary:hover, .btn-primary:focus, .btn-primary:active { background-color: #e0675a !important; border-color: #e0675a !important; color: #fff !important; }
    .btn-outline-primary { color: var(--zaira-primary); border-color: var(--zaira-primary); }
    .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary:active { background-color: var(--zaira-primary) !important; border-color: var(--zaira-primary) !important; color: #fff !important; }
    .text-primary { color: var(--zaira-primary) !important; }
    .bg-primary { background-color: rgba(var(--bs-primary-rgb), var(--bs-bg-opacity, 1)) !important; }
    .border-primary { border-color: var(--zaira-primary) !important; }
    .page-link { color: var(--zaira-primary); }
    .page-item.active .page-link { background-color: var(--zaira-primary); border-color: var(--zaira-primary); }

    /* Filter Buttons Fix */
    .filter-btn {
      display: inline-flex; align-items: center; justify-content: center;
      padding: 8px 16px; font-size: 14px; font-weight: 500;
      border-radius: 6px; transition: all 0.2s;
      border: 1px solid #dee2e6; background-color: #fff; color: #495057;
      text-decoration: none; line-height: 1.5;
    }
    .filter-btn:hover { background-color: #f8f9fa; border-color: #ced4da; color: #495057; }
    
    .filter-btn.active-primary { background-color: var(--zaira-primary); border-color: var(--zaira-primary); color: #fff; }
    .filter-btn.active-primary:hover { background-color: #e0675a; color: #fff; }
    
    .filter-btn.active-success { background-color: #198754; border-color: #198754; color: #fff; }
    .filter-btn.active-warning { background-color: #ffc107; border-color: #ffc107; color: #000; }
    .filter-btn.active-secondary { background-color: #6c757d; border-color: #6c757d; color: #fff; }
    .filter-btn.active-danger { background-color: #dc3545; border-color: #dc3545; color: #fff; }

    .portal-badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .portal-badge.published, .portal-badge.approved, .portal-badge.active { background: rgba(23, 186, 58, 0.12); color: #15803d; }
    .portal-badge.pending { background: rgba(245, 158, 11, 0.15); color: #b45309; }
    .portal-badge.open, .portal-badge.in_progress { background: rgba(24, 51, 84, 0.1); color: var(--zaira-navy); }
    .portal-badge.closed { background: rgba(107, 114, 128, 0.14); color: #374151; }
    .portal-badge.draft { background: rgba(107, 114, 128, 0.14); color: #374151; }
    .portal-badge.rejected, .portal-badge.banned { background: rgba(220, 53, 69, 0.14); color: #b91c1c; }
    
    .kpi-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 20px; transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .kpi-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
    a { text-decoration: none; }
    .main-container { min-width: 0; }
    .portal-scroll-content { min-width: 0; max-width: 100%; overflow-x: hidden; }
    .portal-scroll-content .row { min-width: 0; }
    .nav-item:hover, .nav-item.active { color: var(--zaira-primary) !important; }
    .nav-item::before { border-color: var(--zaira-primary) !important; background-image: linear-gradient(90deg, #fff 0%, rgba(244, 121, 108, 0.12) 100%); }
  </style>
  @stack('styles')
</head>
<body class="flex flex-col-reverse sm:flex-row max-h-screen overflow-hidden bg-slate-50">
  @php $currentUser = auth()->user(); @endphp

  <section id="main-sidebar" class="left-side-bar h-screen group absolute xl:static bg-gray z-50 -left-[266px] collapse-sidebar:left-0 transition-all duration-300">
    <div class="relative bg-gray z-20 flex flex-col w-[265px] items-start h-full border-r border-border transition-all duration-300">
      <div class="flex justify-between items-center p-5 border-b border-border w-full">
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-2">
          <img src="{{ asset('assets/img/logo-dark.svg') }}" alt="Zaira" style="height: 36px;">
        </a>
        <button id="sidebar-toggler-2" class="text-headline hover:text-main xl:hidden"><i class="fas fa-times"></i></button>
      </div>

      <div class="py-4 px-3 flex flex-col gap-2 w-full flex-1 thin-scrollbar overflow-y-auto">
        <p class="text-xs px-3 text-gray-500 uppercase tracking-wider font-semibold mb-1">
          {{ $currentUser->isAdmin() ? 'Bảng điều khiển Quản trị' : ($currentUser->isAuthor() ? 'Studio Tác giả' : 'Trang Độc giả') }}
        </p>

        @if($currentUser->isAdmin())
          <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-chart-pie w-5 text-center"></i><span>Tổng quan</span></a>
          <a href="{{ route('admin.posts') }}" class="nav-item {{ request()->routeIs('admin.posts') ? 'active' : '' }}"><i class="fas fa-newspaper w-5 text-center"></i><span>Quản lý bài viết</span></a>
          <a href="{{ route('author.posts.create') }}" class="nav-item {{ request()->routeIs('author.posts.create') ? 'active' : '' }}"><i class="fas fa-plus-circle w-5 text-center"></i><span>Viết bài mới</span></a>
          <a href="{{ route('admin.categories') }}" class="nav-item {{ request()->routeIs('admin.categories') ? 'active' : '' }}"><i class="fas fa-folder-tree w-5 text-center"></i><span>Danh mục & Thẻ</span></a>
          <a href="{{ route('admin.comments') }}" class="nav-item {{ request()->routeIs('admin.comments') ? 'active' : '' }}"><i class="fas fa-comments w-5 text-center"></i><span>Quản lý bình luận</span></a>
          <a href="{{ route('admin.users') }}" class="nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }}"><i class="fas fa-users-cog w-5 text-center"></i><span>Người dùng & Phân quyền</span></a>
          <a href="{{ route('admin.messages') }}" class="nav-item {{ request()->routeIs('admin.messages') ? 'active' : '' }}"><i class="fas fa-envelope-open-text w-5 text-center"></i><span>Hộp thư Liên hệ</span></a>
          <a href="{{ route('admin.tickets') }}" class="nav-item {{ request()->routeIs('admin.tickets*') ? 'active' : '' }}"><i class="fas fa-headset w-5 text-center"></i><span>Yêu cầu hỗ trợ</span></a>
        @elseif($currentUser->isAuthor())
          <a href="{{ route('author.dashboard') }}" class="nav-item {{ request()->routeIs('author.dashboard') ? 'active' : '' }}"><i class="fas fa-chart-line w-5 text-center"></i><span>Tổng quan Tác giả</span></a>
          <a href="{{ route('author.posts') }}" class="nav-item {{ request()->routeIs('author.posts') ? 'active' : '' }}"><i class="fas fa-file-alt w-5 text-center"></i><span>Bài viết của tôi</span></a>
          <a href="{{ route('author.posts.create') }}" class="nav-item {{ request()->routeIs('author.posts.create') ? 'active' : '' }}"><i class="fas fa-pen-nib w-5 text-center"></i><span>Viết bài mới</span></a>
          <a href="{{ route('blogs.author', $currentUser->username) }}" class="nav-item" target="_blank"><i class="fas fa-id-badge w-5 text-center"></i><span>Trang cá nhân công khai</span></a>
        @endif

        <p class="text-xs px-3 text-gray-500 uppercase tracking-wider font-semibold mt-4 mb-1">Tài khoản cá nhân</p>
        
        @if($currentUser->isUser())
          <a href="{{ route('user.dashboard') }}" class="nav-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"><i class="fas fa-bookmark w-5 text-center"></i><span>Đã lưu & Tổng quan</span></a>
          <a href="{{ route('user.dashboard') }}#tickets-section" class="nav-item"><i class="fas fa-headset w-5 text-center"></i><span>Yêu cầu hỗ trợ</span></a>
          <a href="{{ route('user.settings') }}" class="nav-item {{ request()->routeIs('user.settings') ? 'active' : '' }}"><i class="fas fa-cog w-5 text-center"></i><span>Cài đặt tài khoản</span></a>
          
          @if(!$currentUser->authorProfile || !$currentUser->authorProfile->is_approved)
            <a href="{{ route('user.apply-author') }}" class="nav-item {{ request()->routeIs('user.apply-author') ? 'active' : '' }}"><i class="fas fa-pen-nib w-5 text-center"></i><span>Đăng ký làm Tác giả</span></a>
          @endif
        @else
          <a href="{{ route('user.dashboard') }}" class="nav-item"><i class="fas fa-user-cog w-5 text-center"></i><span>Cài đặt cá nhân</span></a>
        @endif

        <a href="{{ route('home') }}" class="nav-item"><i class="fas fa-globe w-5 text-center"></i><span>Về trang tin tức</span></a>

        <div class="mt-auto pt-4 border-t border-border">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-item w-full text-red-600"><i class="fas fa-sign-out-alt w-5 text-center"></i><span>Đăng xuất</span></button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <div class="main-container flex flex-col h-screen flex-1 overflow-hidden">
    <div class="header-wrapper w-full bg-white border-b border-border py-3 px-6 flex gap-4 justify-between items-center print:hidden">
      <div class="flex items-center gap-3">
        <button id="sidebar-toggler" class="text-headline hover:text-main cursor-pointer btn btn-sm btn-light" title="Mở/Đóng Menu"><i class="fas fa-bars"></i></button>
        <h5 class="mb-0 fw-bold text-dark d-none d-md-block">@yield('page_heading', 'Không gian làm việc Zaira')</h5>
      </div>

      <div class="flex items-center gap-3 flex-wrap">
        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-dark">
          <i class="fas fa-external-link-alt me-1"></i> Xem trang web
        </a>

        <div class="d-flex align-items-center gap-2 border-start ps-3">
          <img src="{{ asset($currentUser->avatar ?: 'assets/img/avatar-user.svg') }}" class="rounded-circle" style="width: 36px; height: 36px; object-fit: cover;" alt="{{ $currentUser->name }}" onerror="this.onerror=null; this.src='{{ asset('assets/img/default-post.svg') }}';">
          <div class="d-none d-sm-block lh-sm">
            <div class="fw-bold small text-dark">{{ $currentUser->name }}</div>
            <div class="text-muted" style="font-size: 11px;">{{ $currentUser->email }}</div>
          </div>
        </div>
      </div>
    </div>

    <div class="flex-1 thin-scrollbar overflow-y-auto p-4 sm:p-6 portal-scroll-content">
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
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/js/zaira-lite.js') }}"></script>
  @stack('scripts')
</body>
</html>
