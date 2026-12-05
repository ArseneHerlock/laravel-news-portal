@extends('layouts.portal')

@section('title', 'Trang Quản trị — Huit')
@section('page_heading', 'Trang Quản trị Biên tập')

@section('content')
  @php
    $cStatusMap = ['approved' => 'Đã duyệt', 'pending' => 'Chờ duyệt', 'rejected' => 'Từ chối'];
  @endphp

  <!-- Thống kê tổng quan gọn -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Đã xuất bản</div>
          <div class="h3 fw-bold mb-0 mt-1 text-primary">
            {{ $stats['published_posts'] }}
            <span class="text-muted fs-6 fw-normal">/ {{ $stats['total_posts'] }}</span>
          </div>
        </div>
        <x-mc-icon name="book" :size="28" />
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Tổng lượt đọc</div>
          <div class="h3 fw-bold mb-0 mt-1 text-success">{{ number_format($stats['total_views']) }}</div>
        </div>
        <x-mc-icon name="emerald" :size="28" />
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Thành viên ({{ $stats['total_authors'] }} Tác giả)</div>
          <div class="h3 fw-bold mb-0 mt-1">{{ $stats['total_users'] }}</div>
        </div>
        <x-mc-icon name="chest" :size="28" />
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Chờ duyệt / Bản tin</div>
          <div class="h3 fw-bold mb-0 mt-1 text-warning">
            {{ $stats['pending_posts'] }}
            <span class="text-muted fs-6 fw-normal">• {{ $stats['subscribers_count'] }} sub</span>
          </div>
        </div>
        <x-mc-icon name="redstone-torch" :size="28" />
      </div>
    </div>
  </div>

  <!-- Thanh Tab phân khu Admin -->
  <ul class="nav nav-tabs mc-portal-tabs mb-4" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-admin-pending" type="button" role="tab">
        <x-mc-icon name="redstone-torch" :size="14" class="me-1" />Kiểm duyệt bài ({{ $stats['pending_posts'] }})
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-admin-taxonomy" type="button" role="tab">
        <x-mc-icon name="chest" :size="14" class="me-1" />Chuyên mục &amp; Thẻ
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-admin-feedback" type="button" role="tab">
        <x-mc-icon name="book" :size="14" class="me-1" />Bình luận &amp; Liên hệ
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-admin-users" type="button" role="tab">
        <x-mc-icon name="emerald" :size="14" class="me-1" />Người dùng ({{ $users->count() }})
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-admin-settings" type="button" role="tab">
        <x-mc-icon name="clock" :size="14" class="me-1" />Cài đặt CMS
      </button>
    </li>
  </ul>

  <div class="tab-content">
    @include('portal.admin.partials.pending-tab')
    @include('portal.admin.partials.taxonomy-tab')
    @include('portal.admin.partials.feedback-tab')
    @include('portal.admin.partials.users-tab')
    @include('portal.admin.partials.settings-tab')
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>
  <script>
    (() => {
      const settingsForm = document.querySelector('#settings-section form');
      const settingsTabBtn = document.querySelector('[data-bs-target="#tab-admin-settings"]');
      const settingsPane = document.getElementById('tab-admin-settings');
      let initialized = false;

      const ensureMounted = () => {
        if (initialized || !window.HuitTinyMce) return;
        initialized = true;
        window.HuitTinyMce.mount([
          { selector: '#about_content', height: 290 },
          { selector: '#privacy_content', height: 290 },
        ], {
          uploadUrl: settingsForm?.dataset.uploadUrl || '',
          csrfToken: settingsForm?.dataset.csrfToken || '',
        });
      };

      if (settingsPane && settingsPane.classList.contains('show')) ensureMounted();
      settingsTabBtn?.addEventListener('shown.bs.tab', ensureMounted);
      settingsForm?.addEventListener('submit', () => {
        if (window.tinymce) window.tinymce.triggerSave();
      });
    })();
  </script>
@endpush
