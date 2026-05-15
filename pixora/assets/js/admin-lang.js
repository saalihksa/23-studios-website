/**
 * admin-lang.js — Çok Dil Desteği Yardımcı Modülü
 * TR / EN / AR dil seçimi; her sayfa kendi verisini ayrı
 * localStorage anahtarında depolar: "KEY::tr", "KEY::en", "KEY::ar"
 *
 * Dil tercihi: pixora-ui-lang — açık sitedeki ?lang= ile aynı (header.php senkronlar).
 * Eski adm-ui-lang otomatik taşınır.
 */
(function (win) {
  'use strict';

  var PREF_KEY   = 'pixora-ui-lang';
  var LEGACY_KEY = 'adm-ui-lang';
  var VALID      = ['tr', 'en', 'ar'];

  /* Admin sayfası ?lang=tr ile açıldıysa tercihi hemen yaz (inline scriptlerden önce) */
  (function syncLangFromQuery() {
    try {
      var q = new URLSearchParams(win.location.search).get('lang');
      if (!q) return;
      q = String(q).toLowerCase();
      if (VALID.indexOf(q) < 0) return;
      win.localStorage.setItem(PREF_KEY, q);
      try { win.localStorage.setItem(LEGACY_KEY, q); } catch (e2) {}
    } catch (e) { /* ignore */ }
  })();

  /* ── Dil Geçiş Loader ────────────────────────────────────────────────────
   * adm-langchange → loader aç
   * window.admLang.loaderDone() → loader kapat  (sayfalar bunu çağırır)
   * Sayfa çağırmazsa 3sn sonra otomatik kapanır (fallback)
   * ─────────────────────────────────────────────────────────────────────── */
  var _loaderEl    = null;
  var _loaderTimer = null;

  var LANG_NAMES = { tr: 'Türkçe', en: 'English', ar: 'العربية' };

  function getLoader() {
    if (_loaderEl) return _loaderEl;

    _loaderEl = document.createElement('div');
    _loaderEl.id = 'adm-lang-loader';
    _loaderEl.innerHTML =
      '<div class="adm-ll-box">' +
        '<div class="adm-ll-spinner">' +
          '<svg viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">' +
            '<circle cx="22" cy="22" r="18" stroke="rgba(230,57,70,0.18)" stroke-width="3.5"/>' +
            '<path d="M22 4a18 18 0 0 1 18 18" stroke="#e63946" stroke-width="3.5" stroke-linecap="round"/>' +
          '</svg>' +
        '</div>' +
        '<p class="adm-ll-msg">Yükleniyor…</p>' +
      '</div>';
    document.body.appendChild(_loaderEl);
    return _loaderEl;
  }

  function showLoader(toLang) {
    var el  = getLoader();
    var msg = el.querySelector('.adm-ll-msg');
    var name = LANG_NAMES[toLang] || toLang.toUpperCase();
    if (msg) msg.textContent = name + ' içeriği yükleniyor…';
    el.classList.remove('adm-ll-hide');
    el.classList.add('adm-ll-show');

    /* 4 saniyelik otomatik kapatma — sayfa daha önce loaderDone() çağırırsa iptal edilir */
    clearTimeout(_loaderTimer);
    _loaderTimer = setTimeout(function () { hideLoader(); }, 4000);
  }

  function hideLoader() {
    clearTimeout(_loaderTimer);
    if (!_loaderEl) return;
    _loaderEl.classList.remove('adm-ll-show');
    _loaderEl.classList.add('adm-ll-hide');
  }

  /** Seçili dili döndür (varsayılan: 'en') */
  function getLang() {
    var l = localStorage.getItem(PREF_KEY);
    if (l && VALID.indexOf(l) >= 0) return l;
    l = localStorage.getItem(LEGACY_KEY);
    if (l && VALID.indexOf(l) >= 0) {
      try { localStorage.setItem(PREF_KEY, l); } catch (e) {}
      return l;
    }
    return 'en';
  }

  /**
   * Dili değiştir.
   * 1) (Varsa) window.admBeforeLangChangeSave — mevcut dildeki async kayıt bitene kadar bekler
   *    (persist fetch tamamlanmadan yeni dil yüklenmesin diye).
   * 2) Yoksa: adm-lang-beforesave + hemen geçiş (eski sayfalar).
   * 3) Tercih yazılır → adm-langchange.
   * Dil değişiminde loader gösterilir; sayfa admLang.loaderDone() çağırarak kapatır.
   */
  function setLang(lang) {
    if (VALID.indexOf(lang) < 0) return;
    var prev = getLang();
    if (prev === lang) return;
    showLoader(lang);

    function finishSwitch() {
      try {
        localStorage.setItem(PREF_KEY, lang);
        localStorage.setItem(LEGACY_KEY, lang);
      } catch (e) { /* ignore */ }
      win.dispatchEvent(new CustomEvent('adm-langchange', { detail: { lang: lang, prev: prev } }));
      refreshBar();
    }

    var hook = win.admBeforeLangChangeSave;
    if (typeof hook === 'function') {
      Promise.resolve(hook(prev, lang)).then(finishSwitch).catch(finishSwitch);
      return;
    }

    win.dispatchEvent(new CustomEvent('adm-lang-beforesave', { detail: { from: prev, to: lang } }));
    finishSwitch();
  }

  /**
   * Temel depolama anahtarını dile özgü hale getirir.
   * Örn: langKey('adm-blog-v2') → 'adm-blog-v2::en'
   */
  function langKey(baseKey, overrideLang) {
    var l = overrideLang || getLang();
    return baseKey + '::' + l;
  }

  var LANG_LABELS = {
    tr: { short: 'TR', long: 'Türkçe',  flag: '🇹🇷' },
    en: { short: 'EN', long: 'English',  flag: '🇬🇧' },
    ar: { short: 'AR', long: 'العربية', flag: '🇸🇦' }
  };

  /** Dil çubuğundaki aktif butonu ve "şu an düzenleniyor" ibaresini güncelle */
  function refreshBar() {
    var bar = document.getElementById('adm-lang-bar');
    if (!bar) return;
    var cur = getLang();

    bar.querySelectorAll('.adm-lang-btn').forEach(function (btn) {
      btn.classList.toggle('is-active', btn.getAttribute('data-lang') === cur);
    });

    /* Rozeti üst satıra ekle (adm-lang-bar-top varsa oraya, yoksa bar'a) */
    var container = bar.querySelector('.adm-lang-bar-top') || bar;
    var badge = bar.querySelector('.adm-lang-active-badge');
    if (!badge) {
      badge = document.createElement('div');
      badge.className = 'adm-lang-active-badge';
      container.appendChild(badge);
    }
    var info = LANG_LABELS[cur] || { short: cur.toUpperCase(), long: '', flag: '' };
    badge.innerHTML =
      '<span class="adm-lang-active-dot"></span>' +
      '<span class="adm-lang-active-text">Düzenleniyor: ' +
        '<strong>' + info.flag + ' ' + info.short + ' — ' + info.long + '</strong>' +
      '</span>';
  }

  /** Dil çubuğunu başlat (click olaylarını bağla, yapıyı düzenle) */
  function initBar() {
    var bar = document.getElementById('adm-lang-bar');
    if (!bar) return;

    /* Mevcut çocukları (label + butonlar) adm-lang-bar-top içine taşı */
    if (!bar.querySelector('.adm-lang-bar-top')) {
      var top = document.createElement('div');
      top.className = 'adm-lang-bar-top';
      while (bar.firstChild) top.appendChild(bar.firstChild);
      bar.appendChild(top);
    }

    /* Bilgi satırı — henüz yoksa ekle */
    if (!bar.querySelector('.adm-lang-bar-info')) {
      var info = document.createElement('div');
      info.className = 'adm-lang-bar-info';
      info.innerHTML =
        '<i class="fa-light fa-circle-info"></i>' +
        '<span>' +
          'Seçtiğiniz dilde içerikleri düzenliyorsunuz. ' +
          'Her dil verisi ayrı kaydedilir — bir dilde yaptığınız değişiklik diğer dilleri etkilemez. ' +
          '<strong>Sayfa URL\'leri her zaman İngilizce başlıktan üretilir</strong>; ' +
          'dil değiştiğinde URL değişmez, yalnızca <code style="font-size:10.5px;background:rgba(255,255,255,.08);padding:1px 5px;border-radius:4px;">?lang=tr</code> / <code style="font-size:10.5px;background:rgba(255,255,255,.08);padding:1px 5px;border-radius:4px;">?lang=ar</code> parametresi eklenir.' +
        '</span>';
      bar.appendChild(info);
    }

    refreshBar();

    bar.querySelectorAll('.adm-lang-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        setLang(btn.getAttribute('data-lang'));
      });
    });
  }

  /* Global erişim */
  win.admLang = {
    getLang:    getLang,
    setLang:    setLang,
    langKey:    langKey,
    initBar:    initBar,
    refreshBar: refreshBar,
    loaderDone: hideLoader,   // ← sayfalar API yanıtı gelince bunu çağırır
    VALID:      VALID
  };

  /* Sayfa yüklendiğinde çubuğu başlat */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initBar);
  } else {
    initBar();
  }

})(window);
