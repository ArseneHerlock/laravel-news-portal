/* ==========================================================================
   Huit Editorial Interactive Engine (Lightweight Vanilla JS)
   ========================================================================== */
(function () {
  const html = document.documentElement;
  const savedTheme = localStorage.getItem('huit_theme') || 'light';

  function applyTheme(theme) {
    const isDark = theme === 'dark';
    html.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
    localStorage.setItem('huit_theme', isDark ? 'dark' : 'light');

    document.querySelectorAll('.mc-theme-toggle').forEach((btn) => {
      const clock = btn.querySelector('.mc-theme-clock');
      const torch = btn.querySelector('.mc-theme-torch');
      const label = btn.querySelector('.mc-theme-label');
      btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
      btn.setAttribute('title', isDark ? 'Đuốc đang sáng — Bấm chuyển sang Ban ngày' : 'Trời sáng — Bấm đốt đuốc Ban đêm');
      if (clock) clock.classList.toggle('d-none', isDark);
      if (torch) torch.classList.toggle('d-none', !isDark);
      if (label) {
        label.textContent = isDark ? 'Ban ngày' : 'Ban đêm';
      }
    });
  }

  applyTheme(savedTheme);

  document.addEventListener('click', (e) => {
    const toggleBtn = e.target.closest('.mc-theme-toggle');
    if (toggleBtn) {
      const next = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
      applyTheme(next);
    }
  });

  // Reading progress bar on article detail page
  const progressBar = document.getElementById('reading-progress-bar');
  if (progressBar) {
    window.addEventListener('scroll', () => {
      const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      const pct = docHeight > 0 ? Math.min(100, Math.round((window.scrollY / docHeight) * 100)) : 0;
      progressBar.style.width = pct + '%';
    });
  }

  // Portal responsive sidebar toggle & hash-based tab activation
  document.addEventListener('click', (e) => {
    if (e.target.closest('#sidebar-toggler, #sidebar-toggler-2')) {
      document.body.classList.toggle('portal-sidebar-open');
    }
  });

  function activatePortalTabByHash(hash) {
    if (!hash || typeof bootstrap === 'undefined') return;
    const target = document.querySelector(hash);
    if (!target) return;
    const pane = target.classList.contains('tab-pane') ? target : target.closest('.tab-pane');
    if (pane && pane.id) {
      const tabBtn = document.querySelector(`[data-bs-target="#${pane.id}"]`);
      if (tabBtn) {
        new bootstrap.Tab(tabBtn).show();
      }
    }
  }
  activatePortalTabByHash(window.location.hash);
  window.addEventListener('hashchange', () => activatePortalTabByHash(window.location.hash));

  // Video blog checkbox toggle (#is_video_blog -> #video_url)
  const videoCheckbox = document.getElementById('is_video_blog');
  const videoUrlWrap = document.getElementById('video_url');
  if (videoCheckbox && videoUrlWrap) {
    const syncVideoVisibility = () => {
      videoUrlWrap.classList.toggle('d-none', !videoCheckbox.checked);
    };
    videoCheckbox.addEventListener('change', syncVideoVisibility);
    syncVideoVisibility();
  }

  // Featured image file preview (#cover-image)
  const coverInput = document.getElementById('cover-image');
  if (coverInput) {
    coverInput.addEventListener('change', (ev) => {
      const file = ev.target.files?.[0];
      const previewImg = document.getElementById('cover-image-preview');
      if (file && previewImg) {
        const reader = new FileReader();
        reader.onload = (loadEv) => {
          previewImg.src = loadEv.target.result;
          previewImg.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
      }
    });
  }

  // Auto-generate Table of Contents (TOC) on article detail page
  const articleBody = document.getElementById('article-content-body');
  const tocContainer = document.getElementById('article-toc-box');
  const tocList = document.getElementById('article-toc-list');
  if (articleBody && tocContainer && tocList) {
    const headings = articleBody.querySelectorAll('h2, h3');
    if (headings.length > 0) {
      tocContainer.classList.remove('d-none');
      headings.forEach((h, idx) => {
        if (!h.id) h.id = 'section-' + (idx + 1);
        const li = document.createElement('li');
        li.className = h.tagName === 'H3' ? 'ms-3 my-1' : 'my-1 fw-semibold';
        const a = document.createElement('a');
        a.href = '#' + h.id;
        a.textContent = h.textContent;
        a.className = 'text-decoration-none';
        li.appendChild(a);
        tocList.appendChild(li);
      });
    }
  }
})();

window.togglePassword = function (fieldId = 'password') {
  const input = document.getElementById(fieldId) || document.querySelector('input[name="password"]');
  if (!input) return;
  const isPassword = input.getAttribute('type') === 'password';
  input.setAttribute('type', isPassword ? 'text' : 'password');

  const eyeIcon = document.getElementById('eyeIcon-' + fieldId) || document.getElementById('eyeIcon');
  const eyeOffIcon = document.getElementById('eyeOffIcon-' + fieldId) || document.getElementById('eyeOffIcon');
  if (eyeIcon && eyeOffIcon) {
    eyeIcon.style.display = isPassword ? 'none' : 'block';
    eyeOffIcon.style.display = isPassword ? 'block' : 'none';
  }
};

window.fillDemoCredentials = function (email, password = 'password') {
  const emailInput = document.querySelector('input[name="email"]');
  const passInput = document.querySelector('input[name="password"]');
  if (emailInput) emailInput.value = email;
  if (passInput) passInput.value = password;
};

document.addEventListener('click', (e) => {
  const demoBtn = e.target.closest('[data-demo-email]');
  if (demoBtn) {
    window.fillDemoCredentials(demoBtn.dataset.demoEmail || '', demoBtn.dataset.demoPass || '');
    return;
  }

  const toggleBtn = e.target.closest('[data-toggle-password]');
  if (toggleBtn) {
    window.togglePassword(toggleBtn.dataset.togglePassword || 'password');
  }
});

window.toggleArticleSpeech = function (btnEl) {
  if (!('speechSynthesis' in window)) {
    alert('Trình duyệt của bạn chưa hỗ trợ tính năng đọc giọng nói.');
    return;
  }
  const synth = window.speechSynthesis;
  if (synth.speaking) {
    synth.cancel();
    if (btnEl) btnEl.innerHTML = '<i class="fas fa-headphones me-1"></i> Nghe bài viết';
    return;
  }
  const articleBody = document.getElementById('article-content-body');
  if (!articleBody) return;
  const utterance = new SpeechSynthesisUtterance(articleBody.innerText);
  utterance.lang = document.documentElement.dataset.speechLocale || 'vi-VN';
  utterance.rate = 1.0;
  utterance.onend = () => {
    if (btnEl) btnEl.innerHTML = '<i class="fas fa-headphones me-1"></i> Nghe bài viết';
  };
  if (btnEl) btnEl.innerHTML = '<i class="fas fa-stop-circle me-1"></i> Dừng đọc';
  synth.speak(utterance);
};

window.HuitTinyMce = (function () {
  let activeConfigs = [];
  let activeOpts = {};

  function buildInstances() {
    if (!window.tinymce || !activeConfigs.length) return;
    const dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
    const base = {
      promotion: false,
      branding: false,
      entity_encoding: 'raw',
      relative_urls: false,
      remove_script_host: false,
      skin: dark ? 'oxide-dark' : 'oxide',
      content_css: dark ? 'dark' : 'default',
      menubar: 'file edit view insert format tools table',
      plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table wordcount',
      toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | removeformat',
      toolbar_mode: 'floating',
      images_upload_handler: activeOpts.uploadUrl ? (blob) => new Promise((resolve, reject) => {
        const fd = new FormData();
        fd.append('upload', blob.blob(), blob.filename());
        fetch(activeOpts.uploadUrl, {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': activeOpts.csrfToken || '', Accept: 'application/json' },
          body: fd,
        })
          .then(async (r) => {
            const j = await r.json();
            r.ok && j.url ? resolve(j.url) : reject(j.message || 'Tải ảnh thất bại.');
          })
          .catch(() => reject('Lỗi kết nối khi tải ảnh lên máy chủ.'));
      }) : undefined,
    };

    activeConfigs.forEach(({ selector, height, plainText }) => {
      const target = document.querySelector(selector);
      if (!target) return;
      window.tinymce.init({
        ...base,
        selector,
        height: height || 320,
        setup: (ed) => {
          ed.on('init change keyup blur', () => {
            target.value = plainText ? ed.getContent({ format: 'text' }).trim() : ed.getContent();
          });
        },
      });
    });
  }

  document.addEventListener('click', (e) => {
    if (e.target.closest('.mc-theme-toggle') && window.tinymce && activeConfigs.length) {
      setTimeout(() => {
        window.tinymce.remove();
        buildInstances();
      }, 50);
    }
  });

  return {
    mount(configs, opts = {}) {
      activeConfigs = configs;
      activeOpts = opts;
      if (window.tinymce) window.tinymce.remove();
      buildInstances();
    },
  };
})();
