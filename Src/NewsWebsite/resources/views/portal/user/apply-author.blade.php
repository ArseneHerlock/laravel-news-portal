@extends('layouts.portal')

@section('title', 'Đăng ký Tác giả — Zaira News')
@section('page_heading', 'Đăng ký trở thành Tác giả')

@section('content')
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold"><i class="fas fa-pen-nib text-warning me-2"></i>Gửi yêu cầu cấp quyền Tác giả</h5>
        </div>
        <div class="card-body p-4">
          @if($user->authorProfile && !$user->authorProfile->is_approved)
            <div class="alert alert-info">
              <i class="fas fa-info-circle me-2"></i> Yêu cầu của bạn đang được Ban biên tập xem xét. Vui lòng chờ đợi!
            </div>
          @elseif($user->authorProfile && $user->authorProfile->is_approved)
             <div class="alert alert-success">
              <i class="fas fa-check-circle me-2"></i> Chúc mừng! Bạn đã trở thành Tác giả.
            </div>
          @else
            <p class="text-muted small mb-4">Bạn muốn xuất bản bài viết trên Zaira? Hãy điền thông tin chuyên môn dưới đây để Quản trị viên phê duyệt. Sau khi được duyệt, bạn sẽ có quyền truy cập vào Studio Tác giả.</p>
            <form action="{{ route('user.request-author') }}" method="POST">
              @csrf
              <div class="mb-3">
                <label class="form-label small fw-semibold">Chức danh / Chuyên môn <span class="text-danger">*</span></label>
                <input type="text" name="designation" value="{{ old('designation', $user->authorProfile?->designation) }}" class="form-control" placeholder="VD: Phóng viên Công nghệ" required />
              </div>
              <div class="mb-4">
                <label class="form-label small fw-semibold">Giới thiệu kinh nghiệm viết bài <span class="text-danger">*</span></label>
                <textarea name="about" rows="4" class="form-control" placeholder="Chia sẻ ngắn gọn về kinh nghiệm và lĩnh vực bạn muốn viết..." required>{{ old('about', $user->authorProfile?->about) }}</textarea>
              </div>
              <button type="submit" class="btn btn-primary w-100">Gửi yêu cầu</button>
            </form>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection