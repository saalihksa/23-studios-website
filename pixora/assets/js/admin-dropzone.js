/**
 * Admin Panel — Paylaşımlı Drag-Drop Görsel Yükleme Bileşeni
 * Kullanım: makeAdminDz(element, options)
 *
 * Options:
 *   dims    {string}   "900×1200px" gibi öneri metni
 *   accept  {string}   "image/*" (varsayılan)
 *   onChange(fileName, previewSrc) — dosya değişince çağrılır
 */
(function (root) {
  'use strict';

  /**
   * Bir ".ap-dz" elementini tam dropzone'a dönüştürür.
   * @param {HTMLElement} el
   * @param {Object} opts
   * @returns {{ setPreview, clear }}
   */
  function makeAdminDz(el, opts) {
    if (!el) return;
    if (el._adm_dz_ready && el._adm_dz_api) return el._adm_dz_api;
    el._adm_dz_ready = true;

    opts = opts || {};
    var accept = opts.accept || 'image/*';
    var dims   = opts.dims   || el.getAttribute('data-dims') || '';

    /* ── HTML yapısı ── */
    var input = document.createElement('input');
    input.type   = 'file';
    input.accept = accept;
    input.style.cssText = 'position:absolute;width:0;height:0;opacity:0;pointer-events:none;';

    el.innerHTML =
      '<div class="ap-dz-placeholder">' +
        '<div class="ap-dz-icon"><i class="fa-light fa-image-landscape"></i></div>' +
        '<div class="ap-dz-title">Sürükle &amp; bırak veya tıkla</div>' +
        '<div class="ap-dz-sub">PNG &middot; JPG &middot; WebP</div>' +
        (dims ? '<div class="ap-dz-dims"><i class="fa-light fa-ruler-combined"></i> ' + dims + '</div>' : '') +
      '</div>' +
      '<div class="ap-dz-preview" style="display:none;">' +
        '<img alt="" class="ap-dz-preview-img">' +
        '<div class="ap-dz-overlay">' +
          '<span class="ap-dz-fname"></span>' +
          '<div class="ap-dz-actions">' +
            '<button type="button" class="ap-dz-change" title="Değiştir"><i class="fa-light fa-arrow-up-from-bracket"></i></button>' +
            '<button type="button" class="ap-dz-remove" title="Kaldır"><i class="fa-light fa-xmark"></i></button>' +
          '</div>' +
        '</div>' +
        (dims ? '<div class="ap-dz-dims-has"><i class="fa-light fa-ruler-combined"></i> ' + dims + '</div>' : '') +
      '</div>';

    el.appendChild(input);

    var placeholder = el.querySelector('.ap-dz-placeholder');
    var preview     = el.querySelector('.ap-dz-preview');
    var imgEl       = el.querySelector('.ap-dz-preview-img');
    var fnameEl     = el.querySelector('.ap-dz-fname');
    var btnChange   = el.querySelector('.ap-dz-change');
    var btnRemove   = el.querySelector('.ap-dz-remove');

    /* ── Dosya yükle ── */
    function loadFile(file) {
      if (!file) return;
      if (!file.type.match(/^image\//)) {
        alert('Lütfen bir görsel dosyası seçin (PNG, JPG, WebP).');
        return;
      }
      var reader = new FileReader();
      reader.onload = function (e) {
        var base64 = e.target.result;
        showPreview(base64, file.name);  // önizleme hemen göster

        if (opts.uploadUrl) {
          /* Dosyayı sunucuya yükle (multipart) */
          var fd = new FormData();
          fd.append('file', file);
          if (opts.uploadFolder) fd.append('folder', opts.uploadFolder);

          fetch(opts.uploadUrl, { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (json) {
              if (json.ok && json.path) {
                /* Başarılı: sunucu yolunu kullan, base64 sadece önizleme için */
                if (opts.onChange) opts.onChange(json.path, base64);
              } else {
                /* Yükleme başarısız: hata bildir, path=null → önizleme kalır ama DB'ye yol gitmez */
                if (opts.onUploadError) opts.onUploadError(json.error || 'Yükleme başarısız');
                if (opts.onChange) opts.onChange(null, base64);
              }
            })
            .catch(function () {
              if (opts.onUploadError) opts.onUploadError('Sunucuya bağlanılamadı');
              if (opts.onChange) opts.onChange(null, base64);
            });
        } else {
          if (opts.onChange) opts.onChange(file.name, base64);
        }
      };
      reader.readAsDataURL(file);
    }

    function showPreview(src, name) {
      imgEl.src = src;
      fnameEl.textContent = name || '';
      placeholder.style.display = 'none';
      preview.style.display     = '';
      el.classList.add('has-file');
    }

    function resetUi() {
      imgEl.src = '';
      fnameEl.textContent = '';
      placeholder.style.display = '';
      preview.style.display     = 'none';
      el.classList.remove('has-file');
      input.value = '';
    }

    function clear() {
      resetUi();
      if (opts.onChange) opts.onChange('', '');
    }

    /* ── Olaylar ── */
    el.addEventListener('click', function (e) {
      if (e.target.closest('.ap-dz-change') ||
          e.target.closest('.ap-dz-remove') ||
          el.classList.contains('has-file') && !e.target.closest('.ap-dz-change')) return;
      input.click();
    });

    btnChange && btnChange.addEventListener('click', function (e) {
      e.stopPropagation();
      input.click();
    });

    btnRemove && btnRemove.addEventListener('click', function (e) {
      e.stopPropagation();
      clear();
    });

    input.addEventListener('change', function () {
      if (input.files[0]) loadFile(input.files[0]);
    });

    el.addEventListener('dragover', function (e) {
      e.preventDefault();
      el.classList.add('is-dragover');
    });

    el.addEventListener('dragleave', function (e) {
      if (!el.contains(e.relatedTarget)) el.classList.remove('is-dragover');
    });

    el.addEventListener('drop', function (e) {
      e.preventDefault();
      el.classList.remove('is-dragover');
      var file = e.dataTransfer && e.dataTransfer.files[0];
      if (file) loadFile(file);
    });

    /* ── Public API ── */
    var api = {
      setPreview: function (src, name) {
        if (src) showPreview(src, name || (typeof src === 'string' && src.split('/').pop()));
      },
      clear: clear,
      resetPreview: resetUi
    };
    el._adm_dz_api = api;
    return api;
  }

  /**
   * Sayfadaki tüm ".ap-dz[data-dims]" elementlerini otomatik başlatır.
   * Eğer data-onchange özelliği yoksa sadece UI başlatılır.
   */
  function autoInitDz() {
    document.querySelectorAll('.ap-dz:not([data-no-auto])').forEach(function (el) {
      makeAdminDz(el);
    });
  }

  /* Global erişim */
  root.makeAdminDz  = makeAdminDz;
  root.autoInitDz   = autoInitDz;

})(window);
