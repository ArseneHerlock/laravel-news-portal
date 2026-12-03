@extends('layouts.portal')

@section('title', 'Tạo phiếu hỗ trợ — Góc Tác giả | ' . $globalSettings['site_name'])
@section('page_heading', 'Gửi yêu cầu hỗ trợ mới')

@section('content')
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="mb-3">
        <a href="{{ route('author.tickets') }}" class="btn btn-sm btn-outline-secondary">
          <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách
        </a>
      </div>

      <div class="mc-panel p-4">
        <h5 class="fw-bold mb-3 pb-2 border-bottom">Soạn yêu cầu gửi Ban biên tập</h5>

        <form action="{{ route('author.tickets.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row g-3 mb-3">
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Tiêu đề yêu cầu <span class="text-danger">*</span></label>
              <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" placeholder="VD: Hỗ trợ duyệt bài viết hoặc lỗi ảnh bìa..." required />
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Mức độ ưu tiên</label>
              <select name="priority" class="form-select" required>
                <option value="low">Thấp</option>
                <option value="medium" selected>Trung bình</option>
                <option value="high">Cao</option>
              </select>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Nội dung chi tiết <span class="text-danger">*</span></label>
            <textarea name="message" rows="5" class="form-control" placeholder="Nhập nội dung cần trao đổi..." required>{{ old('message') }}</textarea>
          </div>

          <div class="mb-4">
            <label class="form-label small fw-semibold">Đính kèm ảnh / PDF (Tùy chọn, tối đa 2MB)</label>
            <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.webp,.pdf" class="form-control form-control-sm" />
          </div>

          <button type="submit" class="btn btn-primary">
            <i class="fas fa-paper-plane me-1"></i> Gửi yêu cầu hỗ trợ
          </button>
        </form>
      </div>
    </div>
  </div>
@endsection
