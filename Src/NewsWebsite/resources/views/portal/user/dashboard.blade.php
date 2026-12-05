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
        <x-mc-icon name="chest" :size="15" class="me-1" />Bài đã lưu &amp; Bình luận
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
    @include('portal.user.partials.library-tab')
    @include('portal.user.partials.support-tab')
    @include('portal.user.partials.profile-tab')
  </div>
@endsection
