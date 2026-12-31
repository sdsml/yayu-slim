(function () {
  const root = document.documentElement;
  const key = 'yayu-theme';

  try {
    const saved = localStorage.getItem(key);
    if (saved === 'dark' || saved === 'light') {
      root.setAttribute('data-theme', saved);
    }
  } catch (e) {}

  const themeBtn = document.querySelector('.theme-toggle');
  if (themeBtn) {
    themeBtn.addEventListener('click', () => {
      const isDark = root.getAttribute('data-theme') === 'dark';
      const next = isDark ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem(key, next); } catch (e) {}
    });
  }

  const drawer = document.querySelector('.mobile-drawer');
  const openBtn = document.querySelector('.mobile-menu-btn');
  const closeBtn = document.querySelector('.mobile-drawer-close');
  const mask = document.querySelector('.mobile-drawer-mask');

  function toggleDrawer(show) {
    if (!drawer) return;
    drawer.classList.toggle('show', show);
    drawer.setAttribute('aria-hidden', show ? 'false' : 'true');
    if (openBtn) openBtn.setAttribute('aria-expanded', show ? 'true' : 'false');
    document.body.classList.toggle('no-scroll', show);
  }

  openBtn && openBtn.addEventListener('click', () => toggleDrawer(true));
  closeBtn && closeBtn.addEventListener('click', () => toggleDrawer(false));
  mask && mask.addEventListener('click', () => toggleDrawer(false));

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') toggleDrawer(false);
  });

  const backTopBtn = document.querySelector('.back-to-top');
  if (backTopBtn) {
    backTopBtn.addEventListener('click', function (e) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // CDN logo 加载失败 -> 回退显示文字
  const cdnLogo = document.querySelector('.cdn-brand-logo');
  if (cdnLogo) {
    const fallback = cdnLogo.parentElement.querySelector('.cdn-brand-fallback');
    cdnLogo.addEventListener('error', function () {
      cdnLogo.style.display = 'none';
      if (fallback) {
        fallback.style.display = 'inline';
        fallback.setAttribute('aria-hidden', 'false');
      }
    });
  }

  // 正文图片点击放大
  (function () {
    var zone = document.querySelector('.single-content');
    if (!zone) return;
    var nodes = zone.querySelectorAll('img');
    if (!nodes.length) return;

    var box = document.createElement('div');
    box.className = 'img-zoom-overlay';
    box.setAttribute('role', 'dialog');
    box.setAttribute('aria-modal', 'true');
    box.setAttribute('aria-label', '查看大图');
    box.innerHTML = '<button class="img-zoom-close" type="button" aria-label="关闭">\u00d7</button>' +
                    '<img alt="">';
    document.body.appendChild(box);
    var big = box.querySelector('img');

    function open(src, alt) {
      big.src = src;
      big.alt = alt || '';
      box.classList.add('show');
      document.body.classList.add('no-scroll');
    }
    function close() {
      box.classList.remove('show');
      document.body.classList.remove('no-scroll');
      big.removeAttribute('src');
    }

    Array.prototype.forEach.call(nodes, function (img) {
      var a = img.closest('a');
      var href = a ? (a.getAttribute('href') || '') : '';
      var isImgLink = /\.(jpe?g|png|gif|webp|avif)(\?|$)/i.test(href);

      img.addEventListener('click', function (e) {
        if (img.naturalWidth && img.naturalWidth < 320) return;
        if (a && !isImgLink) return;      // 指向别的页面时保持原链接
        if (isImgLink) e.preventDefault();
        open(isImgLink ? href : (img.currentSrc || img.src), img.alt);
      });
    });

    box.addEventListener('click', function (e) {
      if (e.target === box || e.target.className.indexOf('img-zoom-close') > -1) close();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && box.classList.contains('show')) close();
    });
  })();
})();
