@extends('layouts.portal')

@section('title', 'Thống kê Tác giả — ' . $globalSettings['site_name'])
@section('page_heading', 'Thống kê Hiệu suất Tác giả')

@section('content')
  @php
    $palette = ['#5d9b3b', '#eab308', '#0284c7', '#dc2626', '#79553a', '#8b5cf6'];
    $kpis = [
      ['label' => 'Tổng lượt xem', 'value' => number_format($stats['total_views']), 'sub' => 'TB ' . number_format($stats['avg_views']) . ' lượt/bài · Tháng này: ' . number_format($stats['this_month_views']), 'color' => 'text-primary', 'icon' => 'torch'],
      ['label' => 'Lượt yêu thích & Lưu', 'value' => number_format($stats['total_likes']), 'sub' => 'Tháng này: +' . number_format($stats['this_month_likes']) . ' lượt lưu bài', 'color' => 'text-danger', 'icon' => 'emerald'],
      ['label' => 'Bình luận từ độc giả', 'value' => number_format($stats['total_comments']), 'sub' => 'Tháng này: +' . number_format($stats['this_month_comments']) . ' phản hồi mới', 'color' => 'text-info', 'icon' => 'book'],
      ['label' => "Bài đăng năm {$selectedYear}", 'value' => number_format($stats['year_published']), 'sub' => 'Tháng ' . now()->month . ': ' . $stats['this_month_published'] . ' bài · Tổng mọi năm: ' . $stats['total_published'], 'color' => 'text-success', 'icon' => 'chest'],
    ];
  @endphp

  {{-- Thanh lọc năm & thao tác nhanh --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
      <h4 class="fw-bold mb-1">Thống kê hiệu suất &amp; Tương tác</h4>
      <p class="text-muted small mb-0">Theo dõi lượt xem, lượt yêu thích/lưu, bình luận và sản lượng bài đăng theo tháng &amp; năm.</p>
    </div>

    <div class="d-flex align-items-center gap-2">
      <form method="GET" action="{{ route('author.dashboard') }}" class="d-flex align-items-center gap-2">
        <label for="year-select" class="small text-muted fw-semibold mb-0 text-nowrap">Năm thống kê:</label>
        <select name="year" id="year-select" class="form-select form-select-sm" style="min-width: 105px;" onchange="this.form.submit()">
          @foreach($availableYears as $yr)
            <option value="{{ $yr }}" {{ $yr === $selectedYear ? 'selected' : '' }}>{{ $yr }}</option>
          @endforeach
        </select>
      </form>
      <a href="{{ route('author.posts.create') }}" class="btn btn-sm btn-primary text-nowrap">
        <i class="fas fa-plus me-1"></i>Viết bài mới
      </a>
    </div>
  </div>

  {{-- 1. Hàng thẻ chỉ số KPI hiệu suất --}}
  <div class="row g-3 mb-4">
    @foreach($kpis as $kpi)
      <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
          <div class="card-body d-flex align-items-center justify-content-between gap-2">
            <div>
              <div class="text-muted small fw-semibold">{{ $kpi['label'] }}</div>
              <div class="h3 fw-bold my-1 {{ $kpi['color'] }}">{{ $kpi['value'] }}</div>
              <div class="text-muted" style="font-size: 11px;">{{ $kpi['sub'] }}</div>
            </div>
            <x-mc-icon :name="$kpi['icon']" :size="30" />
          </div>
        </div>
      </div>
    @endforeach
  </div>

  {{-- 2. Biểu đồ Lượt xem & Bài đăng hằng tháng + Phân bố lượt xem theo chuyên mục --}}
  <div class="row g-4 mb-4">
    <div class="col-lg-8">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h5 class="card-title mb-0 fw-bold">Lượt xem &amp; Bài đăng hằng tháng ({{ $selectedYear }})</h5>
              <span class="text-muted small">Đối chiếu số bài xuất bản và lượng lượt xem đạt được từng tháng</span>
            </div>
            <span class="badge bg-secondary">T1 – T12</span>
          </div>
          <div style="height: 265px;">
            <canvas id="authorMonthlyViewsPostsChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card h-100">
        <div class="card-body d-flex flex-column">
          <div class="mb-3">
            <h5 class="card-title mb-0 fw-bold">Lượt xem theo chuyên mục</h5>
            <span class="text-muted small">Mảng nội dung thu hút nhiều độc giả nhất</span>
          </div>
          @if(empty($categoryBreakdown))
            <div class="text-muted small my-auto text-center py-4">Chưa có dữ liệu bài xuất bản.</div>
          @else
            <div class="mx-auto mb-3" style="width: 180px; height: 180px;">
              <canvas id="authorCategoryViewsChart"></canvas>
            </div>
            <div class="d-flex flex-wrap gap-2 justify-content-center mt-auto pt-2 border-top">
              @foreach($categoryBreakdown as $idx => $cb)
                <span class="mc-count-badge d-inline-flex align-items-center gap-1">
                  <span style="display:inline-block;width:8px;height:8px;background:{{ $palette[$idx % count($palette)] }};"></span>
                  {{ $cb['name'] }} ({{ number_format($cb['views']) }})
                </span>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- 3. Biểu đồ Lượt yêu thích & Bình luận theo tháng + Tổng hợp hằng năm --}}
  <div class="row g-4 mb-4">
    <div class="col-lg-6">
      <div class="card h-100">
        <div class="card-body">
          <div class="mb-3">
            <h5 class="card-title mb-0 fw-bold">Lượt thích &amp; Bình luận hằng tháng ({{ $selectedYear }})</h5>
            <span class="text-muted small">Mức độ tương tác của độc giả theo từng tháng</span>
          </div>
          <div style="height: 230px;">
            <canvas id="authorEngagementChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card h-100">
        <div class="card-body">
          <div class="mb-3">
            <h5 class="card-title mb-0 fw-bold">Thống kê tăng trưởng hằng năm</h5>
            <span class="text-muted small">Tổng hợp sản lượng bài viết, lượt xem và tương tác qua các năm</span>
          </div>
          <div class="mb-3" style="height: 150px;">
            <canvas id="authorYearlyChart"></canvas>
          </div>
          <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
              <thead>
                <tr>
                  <th>Năm</th>
                  <th class="text-end">Bài đăng</th>
                  <th class="text-end">Lượt xem</th>
                  <th class="text-end">Yêu thích</th>
                  <th class="text-end">Bình luận</th>
                </tr>
              </thead>
              <tbody>
                @foreach(array_reverse($yearlyAnalytics) as $yrRow)
                  <tr class="{{ $yrRow['year'] === $selectedYear ? 'fw-bold' : '' }}">
                    <td>{{ $yrRow['year'] }}</td>
                    <td class="text-end">{{ number_format($yrRow['posts']) }}</td>
                    <td class="text-end text-primary">{{ number_format($yrRow['views']) }}</td>
                    <td class="text-end text-danger">{{ number_format($yrRow['likes']) }}</td>
                    <td class="text-end">{{ number_format($yrRow['comments']) }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- 4. Top bài viết nổi bật nhất & Phản hồi mới nhất --}}
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card h-100">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
          <h5 class="mb-0 fw-bold">Top bài viết nổi bật nhất</h5>
          <a href="{{ route('author.posts') }}" class="small fw-semibold text-primary">
            Quản lý bài viết <i class="fas fa-arrow-right ms-1"></i>
          </a>
        </div>
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th class="ps-3">Bài viết</th>
                <th class="text-end">Lượt xem</th>
                <th class="text-end">Yêu thích</th>
                <th class="text-end">Bình luận</th>
                <th class="text-end pe-3">Hot / Wilson</th>
              </tr>
            </thead>
            <tbody>
              @forelse($topPosts as $idx => $tp)
                <tr>
                  <td class="ps-3">
                    <div class="d-flex align-items-center gap-2">
                      <span class="news-rank-num {{ $idx < 3 ? 'news-rank-top' : '' }}">{{ $idx + 1 }}</span>
                      <div class="min-w-0">
                        <a href="{{ route('blogs.show', $tp->slug) }}" class="fw-semibold d-block text-truncate" style="max-width: 240px;">{{ $tp->title }}</a>
                        <span class="text-muted small">{{ $tp->category?->name ?? 'Tin tức' }} · {{ ($tp->published_at ?? $tp->created_at)?->format('d/m/Y') }}</span>
                      </div>
                    </div>
                  </td>
                  <td class="text-end fw-semibold text-primary">{{ number_format($tp->views_count) }}</td>
                  <td class="text-end text-danger">{{ number_format($tp->bookmarks_count) }}</td>
                  <td class="text-end">{{ number_format($tp->comments_count) }}</td>
                  <td class="text-end pe-3 text-nowrap">
                    <span class="badge bg-success text-white" title="Điểm Reddit Hot">{{ number_format($tp->hot_score, 1) }}</span>
                    <span class="badge bg-info text-dark" title="Độ tin cậy Wilson 95%">{{ round($tp->quality_score * 100, 1) }}%</span>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">Chưa có bài xuất bản nào để xếp hạng.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card h-100">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
          <h5 class="mb-0 fw-bold">Phản hồi mới nhất</h5>
          <a href="{{ route('author.comments') }}" class="small fw-semibold text-primary">
            Xem tất cả <i class="fas fa-arrow-right ms-1"></i>
          </a>
        </div>
        <div class="card-body d-flex flex-column gap-2">
          @forelse($recentComments as $rc)
            <div class="border p-2 bg-body-tertiary">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <strong class="small">{{ $rc->user?->name ?? 'Độc giả' }}</strong>
                <span class="text-muted" style="font-size: 11px;">{{ $rc->created_at->diffForHumans() }}</span>
              </div>
              <p class="small mb-1">{{ Str::limit($rc->comment, 90) }}</p>
              <a href="{{ $rc->post ? route('blogs.show', $rc->post->slug) : '#' }}" class="small text-primary fw-semibold">
                <i class="far fa-newspaper me-1"></i>{{ Str::limit($rc->post?->title, 45) }}
              </a>
            </div>
          @empty
            <p class="text-muted small mb-0 text-center my-auto py-4">Chưa có bình luận nào từ độc giả.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  @php
    $chartPayload = [
      'monthly' => $monthlyAnalytics,
      'yearly' => $yearlyAnalytics,
      'categories' => $categoryBreakdown,
      'palette' => $palette,
    ];
  @endphp
  <script type="application/json" id="author-analytics-data">@json($chartPayload)</script>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
  <script>
    (() => {
      const dataEl = document.getElementById('author-analytics-data');
      if (!dataEl || typeof Chart === 'undefined') return;

      const payload = JSON.parse(dataEl.textContent || '{}');
      const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
      const gridColor = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(24,24,27,0.08)';
      const tickColor = isDark ? '#a1a1aa' : '#52525b';
      const baseScales = {
        y: { beginAtZero: true, ticks: { precision: 0, color: tickColor }, grid: { color: gridColor } },
        x: { ticks: { color: tickColor }, grid: { display: false } },
      };

      const viewsPostsEl = document.getElementById('authorMonthlyViewsPostsChart');
      if (viewsPostsEl && payload.monthly) {
        new Chart(viewsPostsEl, {
          data: {
            labels: payload.monthly.labels,
            datasets: [
              {
                type: 'line',
                label: 'Lượt xem',
                data: payload.monthly.views,
                borderColor: '#5d9b3b',
                backgroundColor: 'rgba(93, 155, 59, 0.16)',
                fill: true,
                tension: 0.35,
                yAxisID: 'yViews',
              },
              {
                type: 'bar',
                label: 'Bài đăng',
                data: payload.monthly.posts,
                backgroundColor: '#eab308',
                borderColor: '#1e1e24',
                borderWidth: 1,
                yAxisID: 'yPosts',
              },
            ],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
              x: baseScales.x,
              yViews: { position: 'left', beginAtZero: true, ticks: { precision: 0, color: tickColor }, grid: { color: gridColor } },
              yPosts: { position: 'right', beginAtZero: true, ticks: { stepSize: 1, color: tickColor }, grid: { display: false } },
            },
            plugins: { legend: { labels: { color: tickColor } } },
          },
        });
      }

      const catEl = document.getElementById('authorCategoryViewsChart');
      if (catEl && Array.isArray(payload.categories) && payload.categories.length > 0) {
        new Chart(catEl, {
          type: 'doughnut',
          data: {
            labels: payload.categories.map((c) => c.name),
            datasets: [{
              data: payload.categories.map((c) => c.views > 0 ? c.views : c.posts),
              backgroundColor: payload.categories.map((_, i) => payload.palette[i % payload.palette.length]),
              borderColor: isDark ? '#1b1f29' : '#ffffff',
              borderWidth: 2,
            }],
          },
          options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } },
        });
      }

      const engageEl = document.getElementById('authorEngagementChart');
      if (engageEl && payload.monthly) {
        new Chart(engageEl, {
          type: 'bar',
          data: {
            labels: payload.monthly.labels,
            datasets: [
              { label: 'Lượt yêu thích / Lưu', data: payload.monthly.likes, backgroundColor: '#dc2626', borderColor: '#1e1e24', borderWidth: 1 },
              { label: 'Bình luận', data: payload.monthly.comments, backgroundColor: '#0284c7', borderColor: '#1e1e24', borderWidth: 1 },
            ],
          },
          options: { responsive: true, maintainAspectRatio: false, scales: baseScales, plugins: { legend: { labels: { color: tickColor } } } },
        });
      }

      const yearlyEl = document.getElementById('authorYearlyChart');
      if (yearlyEl && Array.isArray(payload.yearly)) {
        new Chart(yearlyEl, {
          type: 'bar',
          data: {
            labels: payload.yearly.map((r) => String(r.year)),
            datasets: [
              { label: 'Lượt xem', data: payload.yearly.map((r) => r.views), backgroundColor: '#5d9b3b' },
              { label: 'Yêu thích & Bình luận', data: payload.yearly.map((r) => r.likes + r.comments), backgroundColor: '#0284c7' },
            ],
          },
          options: { responsive: true, maintainAspectRatio: false, scales: baseScales, plugins: { legend: { labels: { color: tickColor } } } },
        });
      }
    })();
  </script>
@endpush
