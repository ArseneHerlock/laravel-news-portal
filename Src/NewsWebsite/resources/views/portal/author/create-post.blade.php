@extends('layouts.portal')

@section('title', ($post ? 'Sửa bài viết' : 'Tạo bài viết mới') . ' — Zaira News')
@section('page_heading', $post ? 'Sửa bài viết: ' . Str::limit($post->title, 45) : 'Tạo bài viết mới')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-1">{{ $post ? 'Chỉnh sửa bài viết' : 'Soạn bài viết mới' }}</h4>
      <p class="text-muted small mb-0">Tất cả dữ liệu được lưu trực tiếp vào cơ sở dữ liệu.</p>
    </div>
    <a href="{{ auth()->user()->isAdmin() ? route('admin.posts') : route('author.posts') }}" class="btn btn-outline-secondary btn-sm">
      <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách
    </a>
  </div>

  <div class="card border-0 shadow-sm p-4">
    <form action="{{ $post ? route('author.posts.update', $post) : route('author.posts.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @if($post)
        @method('PUT')
      @endif

      <div class="row g-4">
        <!-- Cột trái: Nội dung & SEO -->
        <div class="col-lg-8 border-end-lg pe-lg-4">
          <h5 class="fw-bold mb-3 pb-2 border-bottom">1. Nội dung biên tập</h5>

          <div class="mb-3">
            <label class="form-label fw-semibold" for="title">Tiêu đề bài viết <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" value="{{ old('title', $post?->title) }}" class="form-control form-control-lg" placeholder="Nhập tiêu đề thu hút..." required />
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold" for="slug">Đường dẫn tĩnh (URL Slug)</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug', $post?->slug) }}" class="form-control" placeholder="Để trống để tự động tạo từ tiêu đề" />
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold" for="summary">Tóm tắt / Trích đoạn</label>
            <textarea name="summary" id="summary" rows="3" class="form-control" placeholder="Tóm tắt ngắn gọn hiển thị trên trang chủ...">{{ old('summary', $post?->summary) }}</textarea>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold" for="content">Nội dung bài viết <span class="text-danger">*</span></label>
            <textarea name="content" id="content" rows="12" class="form-control" placeholder="Viết nội dung bài viết ở đây...">{{ old('content', $post?->content) }}</textarea>
          </div>

          <h5 class="fw-bold mb-3 pb-2 border-bottom">2. Tối ưu hóa Công cụ Tìm kiếm (SEO)</h5>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Tiêu đề SEO (Meta Title)</label>
              <input type="text" name="meta_title" value="{{ old('meta_title', $post?->meta_title) }}" class="form-control" placeholder="Mặc định giống tiêu đề bài viết" />
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Từ khóa SEO (Phân cách bằng dấu phẩy)</label>
              <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $post?->meta_keywords) }}" class="form-control" placeholder="laravel, tin tức, công nghệ" />
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Mô tả SEO (Meta Description)</label>
              <textarea name="meta_description" rows="2" class="form-control" placeholder="Mặc định giống phần tóm tắt">{{ old('meta_description', $post?->meta_description) }}</textarea>
            </div>
          </div>
        </div>

        <!-- Cột phải: Xuất bản & Phân loại -->
        <div class="col-lg-4">
          <h5 class="fw-bold mb-3 pb-2 border-bottom">3. Xuất bản & Quy trình</h5>

          <div class="mb-3">
            <label class="form-label fw-semibold">Trạng thái bài viết <span class="text-danger">*</span></label>
            <select name="status" class="form-select" required>
              <option value="pending" {{ old('status', $post?->status ?? 'pending') === 'pending' ? 'selected' : '' }}>Gửi duyệt (Chờ Ban biên tập)</option>
              <option value="draft" {{ old('status', $post?->status) === 'draft' ? 'selected' : '' }}>Lưu nháp</option>
              @if(auth()->user()->isAdmin())
                <option value="published" {{ old('status', $post?->status) === 'published' ? 'selected' : '' }}>Xuất bản ngay (Quản trị)</option>
              @endif
            </select>
            @if(! auth()->user()->isAdmin())
              <div class="form-text small">Tác giả phải gửi bài cho Quản trị viên duyệt trước khi hiển thị.</div>
            @endif
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Lên lịch xuất bản (Tùy chọn)</label>
            <input type="datetime-local" name="published_at" value="{{ old('published_at', $post?->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}" class="form-control" />
            <div class="form-text small">Để trống để xuất bản ngay khi được duyệt.</div>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label fw-semibold">Ngôn ngữ <span class="text-danger">*</span></label>
              <select name="language_id" class="form-select" required>
                @foreach($languages as $lang)
                  <option value="{{ $lang->id }}" {{ (int) old('language_id', $post?->language_id ?? 1) === $lang->id ? 'selected' : '' }}>
                    {{ $lang->name }} ({{ strtoupper($lang->code) }})
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Danh mục <span class="text-danger">*</span></label>
              <select name="category_id" class="form-select" required>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}" {{ (int) old('category_id', $post?->category_id) === $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="p-3 rounded border bg-light mb-3">
            <div class="fw-semibold small mb-2">Vị trí hiển thị (Dành cho Admin)</div>
            @if(auth()->user()->isAdmin())
              <div class="form-check mb-1">
                <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" {{ old('is_featured', $post?->is_featured) ? 'checked' : '' }} />
                <label class="form-check-label small" for="is_featured">Bài viết nổi bật (Trang chủ)</label>
              </div>
              <div class="form-check mb-1">
                <input class="form-check-input" type="checkbox" name="is_breaking" value="1" id="is_breaking" {{ old('is_breaking', $post?->is_breaking) ? 'checked' : '' }} />
                <label class="form-check-label small" for="is_breaking">Tin nóng (Chạy chữ)</label>
              </div>
              <div class="form-check mb-1">
                <input class="form-check-input" type="checkbox" name="is_slider" value="1" id="is_slider" {{ old('is_slider', $post?->is_slider) ? 'checked' : '' }} />
                <label class="form-check-label small" for="is_slider">Thanh trượt (Slider)</label>
              </div>
            @endif
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_recommended" value="1" id="is_recommended" {{ old('is_recommended', $post?->is_recommended) ? 'checked' : '' }} />
              <label class="form-check-label small" for="is_recommended">Đề xuất của Biên tập viên</label>
            </div>
          </div>

          <div class="mb-3">
            <div class="form-check mb-2">
              <input type="checkbox" id="is_video_blog" class="form-check-input" {{ old('video_url', $post?->video_url) ? 'checked' : '' }} />
              <label for="is_video_blog" class="form-check-label small fw-semibold">Đính kèm Video</label>
            </div>
            <div id="video_url" class="{{ old('video_url', $post?->video_url) ? '' : 'd-none' }}">
              <input type="url" name="video_url" id="video_url_input" value="{{ old('video_url', $post?->video_url) }}" class="form-control form-control-sm" placeholder="https://www.youtube.com/watch?v=..." {{ old('video_url', $post?->video_url) ? '' : 'disabled' }} />
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Thẻ chủ đề (Tags)</label>
            @php
              $selectedTags = old('tags', $post ? $post->tags->pluck('id')->all() : []);
            @endphp
            <div class="border rounded p-2 bg-white" style="max-height: 165px; overflow-y: auto;">
              @foreach($tags as $tag)
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag_{{ $tag->id }}"
                         {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }} />
                  <label class="form-check-label small" for="tag_{{ $tag->id }}">#{{ $tag->name }}</label>
                </div>
              @endforeach
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold" for="cover-image">Ảnh bìa bài viết</label>
            <input type="file" name="featured_image" id="cover-image" accept="image/*" class="form-control form-control-sm mb-2" />
            <img id="cover-image-preview" src="{{ $post ? $post->image_url : '' }}" alt="Cover Preview" class="img-fluid rounded border {{ $post ? '' : 'd-none' }}" style="max-height: 150px; width: 100%; object-fit: cover;" onerror="this.onerror=null; this.src='{{ asset('assets/img/default-post.svg') }}';" />
          </div>

          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary btn-lg">
              <i class="fas fa-save me-1"></i> {{ $post ? 'Lưu thay đổi' : 'Gửi bài viết' }}
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
@endsection

@push('scripts')
<!-- Đã chuyển sang CDN jsDelivr để không cần API Key -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    tinymce.init({
      selector: 'textarea#content',
      height: 500,
      menubar: false,
      plugins: 'advlist autolink lists link image charmap preview anchor pagebreak searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking save table directionality emoticons template paste',
      toolbar: 'undo redo | blocks | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | image link',
      content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
    });

    const checkbox = document.getElementById('is_video_blog');
    const container = document.getElementById('video_url');
    const input = document.getElementById('video_url_input');

    if(checkbox && container && input) {
      checkbox.addEventListener('change', function() {
        if (this.checked) {
          container.classList.remove('d-none');
          input.removeAttribute('disabled');
        } else {
          container.classList.add('d-none');
          input.setAttribute('disabled', 'disabled');
        }
      });
    }
  });
</script>
@endpush