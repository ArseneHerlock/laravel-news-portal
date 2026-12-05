<div class="tab-pane fade" id="tab-admin-users" role="tabpanel">
  <div class="mc-panel" id="users-section">
    <div class="p-3 border-bottom">
      <h5 class="mb-0 fw-bold">Người dùng &amp; Phân quyền ({{ $users->count() }})</h5>
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-3">Người dùng</th>
            <th>Tài khoản</th>
            <th>Số bài</th>
            <th>Vai trò &amp; Trạng thái</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $u)
            <tr>
              <td class="ps-3">
                <div class="d-flex align-items-center gap-2">
                  <img src="{{ $u->avatar_url }}"
                       class="border border-dark"
                       style="width: 34px; height: 34px; object-fit: cover;"
                       alt="{{ $u->name }}" />
                  <div>
                    <div class="fw-bold small">{{ $u->name }}</div>
                    @if($u->authorProfile && ! $u->authorProfile->is_approved)
                      <span class="badge bg-warning text-dark">Đang xin duyệt Tác giả</span>
                    @endif
                  </div>
                </div>
              </td>
              <td class="small">
                <div>{{ $u->email }}</div>
                <code class="text-muted">{{ '@' . $u->username }}</code>
              </td>
              <td><span class="mc-count-badge">{{ $u->posts_count }}</span></td>
              <td>
                <form action="{{ route('admin.users.role', $u) }}" method="POST" class="d-flex gap-2 align-items-center">
                  @csrf
                  @method('PATCH')
                  <select name="role_id" class="form-select form-select-sm" style="max-width: 155px;">
                    @foreach($roles as $r)
                      <option value="{{ $r->id }}" {{ (int) $u->role_id === $r->id ? 'selected' : '' }}>{{ $r->display_name }}</option>
                    @endforeach
                  </select>
                  <select name="status" class="form-select form-select-sm" style="max-width: 130px;">
                    <option value="active" {{ $u->status === 'active' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="pending" {{ $u->status === 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                    <option value="banned" {{ $u->status === 'banned' ? 'selected' : '' }}>Đã khóa</option>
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
