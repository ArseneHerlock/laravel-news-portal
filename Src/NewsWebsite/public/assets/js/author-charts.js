(() => {
  document.querySelectorAll('[data-swatch-color]').forEach((el) => {
    el.style.backgroundColor = el.dataset.swatchColor || '';
  });

  const dataEl = document.getElementById('author-analytics-data');
  if (!dataEl || typeof Chart === 'undefined') return;

  const payload = JSON.parse(dataEl.dataset.payload || '{}');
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
          data: payload.categories.map((c) => (c.views > 0 ? c.views : c.posts)),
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
