@extends('layouts.public')

@section('title', 'Giới thiệu Nhóm thực hiện | Zaira News')

@section('content')
  <div class="breadcrumb-area py-3 bg-body-tertiary border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
          <li class="breadcrumb-item active" aria-current="page">Giới thiệu</li>
        </ol>
      </nav>
    </div>
  </div>

  <section class="pt-60 pb-60">
    <div class="container">
      <div class="row align-items-center g-5 mb-5">
        <div class="col-lg-6">
          <span class="badge bg-primary text-uppercase mb-2">Truyền thông Mã nguồn mở</span>
          <h1 class="h2 fw-bold mb-3">Hệ thống Xuất bản Tin tức Đa vai trò Zaira</h1>
          <p class="text-muted mb-3">
            <strong>Zaira News &amp; Magazine System</strong> là đồ án môn học được xây dựng bằng <strong>PHP / Laravel 13</strong>, <strong>TiDB Cloud (MySQL)</strong>, và <strong>Bootstrap 5.3</strong>.
          </p>
          <p class="text-muted mb-4">
            Hệ thống phân tách Độc giả, Tác giả cộng tác và Quản trị viên thành các không gian làm việc riêng biệt, đảm bảo quy trình kiểm duyệt nghiêm ngặt và tốc độ tải trang tối ưu.
          </p>
          <div class="row g-3 text-center">
            <div class="col-6 col-sm-3">
              <div class="p-3 border rounded bg-body-tertiary">
                <div class="h4 fw-bold text-primary mb-0">{{ $stats['published_posts'] }}</div>
                <div class="small text-muted">Bài viết</div>
              </div>
            </div>
            <div class="col-6 col-sm-3">
              <div class="p-3 border rounded bg-body-tertiary">
                <div class="h4 fw-bold text-primary mb-0">{{ number_format($stats['total_views']) }}</div>
                <div class="small text-muted">Lượt đọc</div>
              </div>
            </div>
            <div class="col-6 col-sm-3">
              <div class="p-3 border rounded bg-body-tertiary">
                <div class="h4 fw-bold text-primary mb-0">{{ $stats['categories_count'] }}</div>
                <div class="small text-muted">Danh mục</div>
              </div>
            </div>
            <div class="col-6 col-sm-3">
              <div class="p-3 border rounded bg-body-tertiary">
                <div class="h4 fw-bold text-primary mb-0">{{ $stats['authors_count'] }}</div>
                <div class="small text-muted">Tác giả</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <img src="{{ asset('assets/img/post-tech-1.svg') }}" alt="Zaira Newsroom" class="img-fluid rounded shadow" onerror="this.onerror=null; this.src='{{ asset('assets/img/default-post.svg') }}';" />
        </div>
      </div>

      <div class="section-heading mt-5 text-center">
        <h2 class="h3 mb-2">Nhóm Thực Hiện Đồ Án</h2>
        <p class="text-muted">Lớp 14DHTH07 - Môn Lập trình Mã nguồn mở</p>
      </div>
      
      <div class="row g-4 justify-content-center">
        <!-- Thành viên 1 -->
        <div class="col-md-6 col-lg-3">
          <div class="card border-0 shadow-sm h-100 text-center p-4">
            <div class="mx-auto mb-3">
              <img src="{{ asset('assets/img/avatar-author.svg') }}" alt="Trần Huỳnh Tuấn Anh" class="rounded-circle shadow-sm" style="width: 100px; height: 100px; object-fit: cover;" />
            </div>
            <h4 class="h5 fw-bold mb-1">Trần Huỳnh Tuấn Anh</h4>
            <span class="badge bg-primary bg-opacity-10 text-primary mb-2">MSSV: 2001230023</span>
            <p class="text-muted small mb-0">Thành viên</p>
          </div>
        </div>

        <!-- Thành viên 2 -->
        <div class="col-md-6 col-lg-3">
          <div class="card border-0 shadow-sm h-100 text-center p-4">
            <div class="mx-auto mb-3">
              <img src="{{ asset('assets/img/avatar-author.svg') }}" alt="Võ Anh Kiệt" class="rounded-circle shadow-sm" style="width: 100px; height: 100px; object-fit: cover;" />
            </div>
            <h4 class="h5 fw-bold mb-1">Võ Anh Kiệt</h4>
            <span class="badge bg-primary bg-opacity-10 text-primary mb-2">MSSV: 2001230348</span>
            <p class="text-muted small mb-0">Thành viên</p>
          </div>
        </div>

        <!-- Thành viên 3 -->
        <div class="col-md-6 col-lg-3">
          <div class="card border-0 shadow-sm h-100 text-center p-4">
            <div class="mx-auto mb-3">
              <img src="{{ asset('assets/img/avatar-author.svg') }}" alt="Trịnh Hoàng Thái" class="rounded-circle shadow-sm" style="width: 100px; height: 100px; object-fit: cover;" />
            </div>
            <h4 class="h5 fw-bold mb-1">Trịnh Hoàng Thái</h4>
            <span class="badge bg-primary bg-opacity-10 text-primary mb-2">MSSV: 2001230873</span>
            <p class="text-muted small mb-0">Thành viên</p>
          </div>
        </div>

        <!-- Thành viên 4 -->
        <div class="col-md-6 col-lg-3">
          <div class="card border-0 shadow-sm h-100 text-center p-4">
            <div class="mx-auto mb-3">
              <img src="{{ asset('assets/img/avatar-author.svg') }}" alt="Phạm Văn Tuấn" class="rounded-circle shadow-sm" style="width: 100px; height: 100px; object-fit: cover;" />
            </div>
            <h4 class="h5 fw-bold mb-1">Phạm Văn Tuấn</h4>
            <span class="badge bg-primary bg-opacity-10 text-primary mb-2">MSSV: 2001230854</span>
            <p class="text-muted small mb-0">Thành viên</p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection