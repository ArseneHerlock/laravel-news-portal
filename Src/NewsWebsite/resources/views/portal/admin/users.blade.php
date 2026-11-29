@extends('layouts.portal')

@section('title', 'Người dùng & Phân quyền — Admin')
@section('page_heading', 'Quản lý Người dùng & Phân quyền')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <h5 class="mb-0 fw-bold"><i class="fas fa-users-cog text-primary me-2"></i>Danh sách Người dùng ({{ $users->count() }})</h5>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-4">Người dùng</th>
              <th>Email / Tên ĐN</th>
              <th>Bài viết</th>
              <th class="pe-4">Vai trò & Trạng thái</th>
            </tr>
          </thead>
          <tbody>
            @foreach($users as $u)
              <tr>
                <td class="ps-4">
                  <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset($u->avatar ?: 'assets/img/avatar-user.svg') }}" class="rounded-circle" style="width: 34px; height: 34px;" alt="{{ $u->name }}" onerror="this.onerror=null; this.src='{{ asset('assets/img/default-post.svg') }}';" />
                    <div>
                      <div class="fw-bold small">{{ $u->name }}</div>
                      @if($u->authorProfile && ! $u->authorProfile->is_approved)
                        <span class="badge bg-warning text-dark">Chờ duyệt Tác giả</span>
                      @endif
                    </div>
                  </div>
                </td>
                <td class="small">
                  <div>{{ $u->email }}</div>
                  <code class="text-muted">{{ '@' . $u->username }}</code>
                </td>
                <td><span class="badge bg-secondary">{{ $u->posts_count }}</span></td>
                <td class="pe-4">
                  <form action="{{ route('admin.users.role', $u) }}" method="POST" class="d-flex gap-2 align-items-center">
                    @csrf
                    @method('PATCH')
                    <select name="role_id" class="form-select form-select-sm" style="max-width: 150px;">
                      <option value="1" {{ (int) $u->role_id === 1 ? 'selected' : '' }}>Quản trị viên</option>
                      <option value="2" {{ (int) $u->role_id === 2 ? 'selected' : '' }}>Tác giả / BTV</option>
                      <option value="3" {{ (int) $u->role_id === 3 ? 'selected' : '' }}>Độc giả</option>
                    </select>
                    <select name="status" class="form-select form-select-sm" style="max-width: 120px;">
                      <option value="active" {{ $u->status === 'active' ? 'selected' : '' }}>Hoạt động</option>
                      <option value="pending" {{ $u->status === 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                      <option value="banned" {{ $u->status === 'banned' ? 'selected' : '' }}>Bị khóa</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-primary">Lưu</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection