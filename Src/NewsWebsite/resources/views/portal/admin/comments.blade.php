@extends('layouts.portal')

@section('title', 'Quản lý Bình luận — Admin')
@section('page_heading', 'Hệ thống Bình luận Độc giả')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <h5 class="mb-0 fw-bold"><i class="fas fa-comments text-success me-2"></i>Danh sách Bình luận</h5>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-4">Độc giả & Nội dung</th>
              <th>Bài viết</th>
              <th>Trạng thái</th>
              <th class="text-end pe-4">Hành động</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentComments as $c)
              <tr>
                <td class="ps-4">
                  <div class="fw-semibold small">{{ $c->user?->name ?? 'Độc giả' }}</div>
                  <div class="text-muted small">{{ Str::limit($c->comment, 100) }}</div>
                </td>
                <td class="small">
                  @if($c->post)
                    <a href="{{ route('blogs.show', $c->post->slug) }}" target="_blank">{{ Str::limit($c->post->title, 50) }}</a>
                  @endif
                </td>
                <td><span class="portal-badge {{ $c->status }}">{{ ucfirst($c->status) }}</span></td>
                <td class="text-end pe-4 text-nowrap">
                  @if($c->status !== 'approved')
                    <form action="{{ route('admin.comments.moderate', $c) }}" method="POST" class="d-inline">
                      @csrf
                      @method('PATCH')
                      <input type="hidden" name="status" value="approved" />
                      <button type="submit" class="btn btn-sm btn-outline-success py-1 px-2">Duyệt</button>
                    </form>
                  @endif
                  <form action="{{ route('admin.comments.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa bình luận này?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2"><i class="fas fa-trash-alt"></i></button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center py-5 text-muted">Không có bình luận nào.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
    @if($recentComments->hasPages())
      <div class="card-footer bg-white py-3">{{ $recentComments->links() }}</div>
    @endif
  </div>
@endsection