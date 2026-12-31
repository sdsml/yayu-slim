(function () {
  if (typeof wp === 'undefined' || !wp.customize) return;

  function fetchMediaUrlById(id) {
    if (!id) return Promise.resolve('');
    const root = (window.wpApiSettings && wpApiSettings.root) ? wpApiSettings.root : '/wp-json/';
    return fetch(root + 'wp/v2/media/' + id)
      .then(function (res) { return res.ok ? res.json() : null; })
      .then(function (json) { return (json && json.source_url) ? json.source_url : ''; })
      .catch(function () { return ''; });
  }

  // CDN
  function updateCdnLink(href) {
    var link = document.querySelector('.cdn-brand-link');
    if (link) link.setAttribute('href', href || '#');
  }
  function updateCdnText(text) {
    var fallback = document.querySelector('.cdn-brand-fallback');
    if (fallback) fallback.textContent = text || '又拍云';
    var logo = document.querySelector('.cdn-brand-logo');
    if (logo) logo.setAttribute('alt', text || '又拍云');
  }
  function updateCdnLogoByAttachmentId(id) {
    var logo = document.querySelector('.cdn-brand-logo');
    var fallback = document.querySelector('.cdn-brand-fallback');
    if (!logo || !fallback) return;

    if (!id) {
      logo.style.display = 'none';
      fallback.style.display = 'inline';
      return;
    }

    fetchMediaUrlById(id).then(function (url) {
      if (!url) {
        logo.style.display = 'none';
        fallback.style.display = 'inline';
        return;
      }
      logo.src = url;
      logo.style.display = 'inline-block';
      fallback.style.display = 'none';
    });
  }

  wp.customize('footer_cdn_link', function (value) {
    value.bind(function (to) { updateCdnLink(to); });
  });
  wp.customize('footer_cdn_link_text', function (value) {
    value.bind(function (to) { updateCdnText(to); });
  });
  wp.customize('footer_cdn_logo', function (value) {
    value.bind(function (to) { updateCdnLogoByAttachmentId(to); });
  });

  // 备案
  function updateText(selector, text) {
    var el = document.querySelector(selector);
    if (el) el.textContent = text || '';
  }
  function updateLink(selector, href) {
    var el = document.querySelector(selector);
    if (el) el.setAttribute('href', href || '#');
  }
  function ensureIcon(selector, className, altText) {
    var img = document.querySelector(selector);
    if (img) return img;

    var link = className.indexOf('icp') > -1
      ? document.querySelector('.beian-icp-link')
      : document.querySelector('.beian-police-link');
    if (!link) return null;

    img = document.createElement('img');
    img.className = className;
    img.alt = altText || '';
    img.loading = 'lazy';
    img.style.marginRight = '4px';
    link.insertBefore(img, link.firstChild);
    return img;
  }
  function updateIconById(selector, className, id, altText) {
    var img = ensureIcon(selector, className, altText);
    if (!img) return;

    if (!id) {
      img.style.display = 'none';
      img.removeAttribute('src');
      return;
    }

    fetchMediaUrlById(id).then(function (url) {
      if (!url) {
        img.style.display = 'none';
        img.removeAttribute('src');
        return;
      }
      img.src = url;
      img.style.display = 'inline-block';
    });
  }

  wp.customize('footer_icp_text', function (value) {
    value.bind(function (to) { updateText('.beian-icp-text', to); });
  });
  wp.customize('footer_icp_link', function (value) {
    value.bind(function (to) { updateLink('.beian-icp-link', to); });
  });
  wp.customize('footer_icp_icon', function (value) {
    value.bind(function (to) {
      updateIconById('.beian-icp-icon', 'beian-icp-icon', to, 'ICP备案');
    });
  });

  wp.customize('footer_police_text', function (value) {
    value.bind(function (to) { updateText('.beian-police-text', to); });
  });
  wp.customize('footer_police_link', function (value) {
    value.bind(function (to) { updateLink('.beian-police-link', to); });
  });
  wp.customize('footer_police_icon', function (value) {
    value.bind(function (to) {
      updateIconById('.beian-police-icon', 'beian-police-icon', to, '公安网安备');
    });
  });
})();
