@extends('layouts.public')

@section('title', 'Chính sách Bảo mật & Điều khoản | Zaira News')

@section('content')
  <div class="breadcrumb-area py-3 bg-body-tertiary border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
          <li class="breadcrumb-item active" aria-current="page">Bảo mật & Điều khoản</li>
        </ol>
      </nav>
    </div>
  </div>

  <section class="pt-50 pb-60">
    <div class="container">
      <div class="card border-0 shadow-sm p-4 p-md-5">
        <h1 class="h3 fw-bold mb-3">{{ $page?->title ?? 'Chính sách Bảo mật & Điều khoản' }}</h1>
        <p class="text-muted small pb-3 border-bottom">Cập nhật lần cuối: Tháng 11 năm 2026 • Đồ án Mã nguồn mở (MIT License)</p>

        <div class="lh-lg">
          {!! $page?->content !!}

          <h4 class="h5 fw-bold mt-4">1. Thông tin chúng tôi thu thập</h4>
          <p>Chúng tôi thu thập thông tin cơ bản (tên, tên đăng nhập, email và tiểu sử tùy chọn) khi bạn đăng ký làm Độc giả, Tác giả hoặc Quản trị viên, hoặc khi bạn gửi bình luận và tin nhắn liên hệ.</p>

          <h4 class="h5 fw-bold mt-4">2. Cách chúng tôi sử dụng thông tin</h4>
          <ul>
            <li>Để cung cấp quyền truy cập theo vai trò vào các khu vực tương ứng.</li>
            <li>Để ghi nhận tác giả của các bài viết và bình luận.</li>
            <li>Để gửi bản tin đăng ký và phản hồi các yêu cầu hỗ trợ.</li>
          </ul>

          <h4 class="h5 fw-bold mt-4">3. Giấy phép Mã nguồn mở & Ghi công Học thuật</h4>
          <p>Hệ thống Zaira được phát triển cho môn học <strong>Lập trình Mã nguồn mở</strong> sử dụng các phần mềm mã nguồn mở bao gồm PHP, Laravel Framework (MIT), TiDB / MySQL, Bootstrap 5 (MIT) và Font Awesome.</p>

          <h4 class="h5 fw-bold mt-4">4. Liên hệ với chúng tôi</h4>
          <p>Nếu có thắc mắc về Chính sách Bảo mật này hoặc cách xử lý dữ liệu, vui lòng liên hệ tòa soạn qua email <a href="mailto:{{ $globalSettings['contact_email'] ?? 'editorial@zaira-news.org' }}" class="text-primary fw-semibold">{{ $globalSettings['contact_email'] ?? 'editorial@zaira-news.org' }}</a>.</p>
        </div>
      </div>
    </div>
  </section>
@endsection