<!doctype html>
<html class="no-js" lang="tr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Giriş Yap | 23 Studios Admin</title>
  <meta name="robots" content="noindex, nofollow">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" type="image/x-icon" href="../assets/img/logo/favicon.png">
  <link rel="stylesheet" href="../assets/css/font-awesome-pro.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

:root {
  --login-bg: #0d0e14;
  --login-card: #13141c;
  --login-border: #23252f;
  --login-border2: #2e3040;
  --login-text: #e8e9f0;
  --login-muted: #7b7d8c;
  --login-accent: #DC2626;
  --login-accent-hover: #b91c1c;
  --login-input-bg: #1a1b24;
  --login-radius: 14px;
  --login-radius-sm: 9px;
}

html, body {
  height: 100%;
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  background: var(--login-bg);
  color: var(--login-text);
  -webkit-font-smoothing: antialiased;
}

/* ── Grid desen arka plan ── */
body::before {
  content: '';
  position: fixed;
  inset: 0;
  background-image:
    linear-gradient(rgba(220,38,38,.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(220,38,38,.03) 1px, transparent 1px);
  background-size: 40px 40px;
  pointer-events: none;
  z-index: 0;
}

/* ── Glow efekti ── */
body::after {
  content: '';
  position: fixed;
  top: -180px;
  left: 50%;
  transform: translateX(-50%);
  width: 700px;
  height: 400px;
  background: radial-gradient(ellipse at center, rgba(220,38,38,.12) 0%, transparent 70%);
  pointer-events: none;
  z-index: 0;
}

/* ── Kapsayıcı ── */
.login-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 24px;
  position: relative;
  z-index: 1;
}

/* ── Logo & Başlık alanı ── */
.login-header {
  text-align: center;
  margin-bottom: 32px;
}
.login-logo {
  height: 72px;
  width: auto;
  margin: 0 auto 24px;
  display: block;
  filter: drop-shadow(0 0 24px rgba(220,38,38,.5)) brightness(1.05);
  transition: filter .3s, transform .3s;
}
.login-logo:hover {
  filter: drop-shadow(0 0 32px rgba(220,38,38,.7)) brightness(1.1);
  transform: scale(1.02);
}
.login-header h1 {
  font-size: 13px;
  font-weight: 600;
  color: var(--login-muted);
  letter-spacing: .06em;
  text-transform: none;
  opacity: .8;
}

/* ── Kart ── */
.login-card {
  width: 100%;
  max-width: 400px;
  background: var(--login-card);
  border: 1px solid var(--login-border);
  border-radius: var(--login-radius);
  padding: 36px 32px 32px;
  box-shadow: 0 24px 80px rgba(0,0,0,.5), 0 0 0 1px rgba(255,255,255,.03);
}

.login-card-title {
  font-size: 20px;
  font-weight: 700;
  color: var(--login-text);
  margin-bottom: 4px;
  letter-spacing: -.02em;
}
.login-card-sub {
  font-size: 13px;
  color: var(--login-muted);
  margin-bottom: 28px;
}

/* ── Form alanları ── */
.login-field {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin-bottom: 16px;
}
.login-label {
  font-size: 11.5px;
  font-weight: 600;
  color: var(--login-muted);
  text-transform: uppercase;
  letter-spacing: .07em;
}

.login-input-wrap {
  position: relative;
}
/* Sadece sol prefix ikonu — şifre alanındaki göz ikonuna pointer-events uygulanmamalı */
.login-input-wrap > i {
  position: absolute;
  left: 13px;
  top: 50%;
  transform: translateY(-50%);
  color: var(--login-muted);
  font-size: 14px;
  pointer-events: none;
}
.login-input {
  width: 100%;
  background: var(--login-input-bg);
  border: 1.5px solid var(--login-border);
  border-radius: var(--login-radius-sm);
  color: var(--login-text);
  font-size: 14px;
  padding: 10px 13px 10px 38px;
  outline: none;
  transition: border-color .15s, box-shadow .15s;
  font-family: inherit;
}
.login-input-wrap:has(.login-pw-toggle) .login-input {
  padding-right: 44px;
}
.login-input::placeholder { color: var(--login-muted); opacity: .7; }
.login-input:focus {
  border-color: var(--login-accent);
  box-shadow: 0 0 0 3px rgba(220,38,38,.15);
}

/* Şifre toggle */
.login-pw-toggle {
  position: absolute;
  right: 11px;
  top: 50%;
  transform: translateY(-50%);
  z-index: 2;
  background: none;
  border: none;
  color: var(--login-muted);
  cursor: pointer;
  font-size: 14px;
  padding: 4px;
  line-height: 1;
  transition: color .15s;
}
.login-pw-toggle:hover { color: var(--login-text); }

/* Beni hatırla */
.login-remember {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 22px;
  font-size: 13px;
  color: var(--login-muted);
  cursor: pointer;
  user-select: none;
}
.login-remember input[type="checkbox"] {
  width: 15px;
  height: 15px;
  accent-color: var(--login-accent);
  cursor: pointer;
}

/* ── Submit düğmesi ── */
.login-btn {
  width: 100%;
  padding: 11px;
  background: var(--login-accent);
  color: #fff;
  font-size: 14px;
  font-weight: 600;
  border: none;
  border-radius: var(--login-radius-sm);
  cursor: pointer;
  letter-spacing: .02em;
  transition: background .15s, transform .1s, box-shadow .15s;
  font-family: inherit;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}
.login-btn:hover {
  background: var(--login-accent-hover);
  box-shadow: 0 6px 20px rgba(220,38,38,.35);
  transform: translateY(-1px);
}
.login-btn:active { transform: translateY(0); }

/* ── Hata mesajı ── */
.login-error {
  display: none;
  background: rgba(220,38,38,.12);
  border: 1px solid rgba(220,38,38,.3);
  border-radius: var(--login-radius-sm);
  color: #f87171;
  font-size: 13px;
  padding: 10px 13px;
  margin-bottom: 16px;
  align-items: center;
  gap: 8px;
}
.login-error.is-visible {
  display: flex;
}

/* ── Divider ── */
.login-divider {
  height: 1px;
  background: var(--login-border);
  margin: 24px 0 20px;
}

/* ── Footer ── */
.login-footer {
  text-align: center;
  margin-top: 24px;
  font-size: 12px;
  color: var(--login-muted);
}
.login-footer a {
  color: var(--login-accent);
  text-decoration: none;
}
.login-footer a:hover { text-decoration: underline; }

/* ── Demo bilgisi ── */
.login-demo-tip {
  margin-top: 16px;
  padding: 10px 14px;
  background: rgba(255,255,255,.03);
  border: 1px solid var(--login-border);
  border-radius: var(--login-radius-sm);
  font-size: 12px;
  color: var(--login-muted);
  text-align: center;
}
.login-demo-tip strong { color: var(--login-text); }

/* ── Yükleniyor durumu ── */
.login-btn.is-loading {
  pointer-events: none;
  opacity: .7;
}
.login-btn .spin {
  display: none;
  animation: spin .7s linear infinite;
}
.login-btn.is-loading .spin { display: block; }
.login-btn.is-loading .btn-text { display: none; }
@keyframes spin { to { transform: rotate(360deg); } }

/* ── Responsive ── */
@media (max-width: 460px) {
  .login-card { padding: 28px 20px 24px; }
}
</style>
  <script src="../assets/js/admin-api.js"></script>
</head>
<body>

<div class="login-page">

  <!-- Logo -->
  <div class="login-header">
    <img src="../assets/img/logo/logo-orange.png" alt="23 Studios" class="login-logo">
    <h1>Yönetici</h1>
  </div>

  <!-- Kart -->
  <div class="login-card">
    <p class="login-card-title">Hoş geldiniz</p>
    <p class="login-card-sub">Devam etmek için giriş yapınız.</p>

    <!-- Hata mesajı -->
    <div class="login-error" id="loginError">
      <i class="fa-light fa-circle-exclamation"></i>
      <span id="loginErrorText">Kullanıcı adı veya şifre hatalı.</span>
    </div>

    <form id="loginForm" autocomplete="off" novalidate>

      <!-- Kullanıcı Adı -->
      <div class="login-field">
        <label class="login-label" for="loginUser">Kullanıcı Adı</label>
        <div class="login-input-wrap">
          <i class="fa-light fa-user"></i>
          <input
            class="login-input"
            type="text"
            id="loginUser"
            name="username"
            placeholder="admin"
            autocomplete="username"
            spellcheck="false"
            required
          >
        </div>
      </div>

      <!-- Şifre -->
      <div class="login-field">
        <label class="login-label" for="loginPass">Şifre</label>
        <div class="login-input-wrap">
          <i class="fa-light fa-lock"></i>
          <input
            class="login-input"
            type="password"
            id="loginPass"
            name="password"
            placeholder="••••••••"
            autocomplete="current-password"
            required
          >
          <button type="button" class="login-pw-toggle" id="pwToggle" title="Şifreyi göster">
            <i class="fa-light fa-eye" id="pwToggleIcon"></i>
          </button>
        </div>
      </div>

      <!-- Beni Hatırla -->
      <label class="login-remember">
        <input type="checkbox" id="rememberMe">
        Beni hatırla
      </label>

      <!-- Giriş Butonu -->
      <button type="submit" class="login-btn" id="loginBtn">
        <i class="fa-light fa-spinner spin"></i>
        <span class="btn-text"><i class="fa-light fa-arrow-right-to-bracket"></i>&nbsp; Giriş Yap</span>
      </button>

    </form>

  </div>

  <div class="login-footer">
    &copy; 2026 23 Studios &mdash; Yönetici
  </div>

</div>

<script>
(function() {
  var AUTH_KEY = 'adm-auth-v1';

  /* Önceki oturumu kontrol et */
  if (window.admApi) {
    window.admApi.checkAuth().then(function(ok) {
      if (ok) window.location.replace('index');
    });
  } else if (localStorage.getItem(AUTH_KEY) === '1') {
    window.location.replace('index');
    return;
  }

  var form    = document.getElementById('loginForm');
  var btnEl   = document.getElementById('loginBtn');
  var errEl   = document.getElementById('loginError');
  var errText = document.getElementById('loginErrorText');
  var pwInput = document.getElementById('loginPass');
  var pwToggle= document.getElementById('pwToggle');
  var pwIcon  = document.getElementById('pwToggleIcon');
  var remember= document.getElementById('rememberMe');

  /* Şifre göster/gizle */
  pwToggle.addEventListener('click', function() {
    var isPass = pwInput.type === 'password';
    pwInput.type = isPass ? 'text' : 'password';
    pwIcon.className = isPass ? 'fa-light fa-eye-slash' : 'fa-light fa-eye';
    pwToggle.setAttribute('title', isPass ? 'Şifreyi gizle' : 'Şifreyi göster');
  });

  /* Form submit */
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    errEl.classList.remove('is-visible');

    var user = document.getElementById('loginUser').value.trim();
    var pass = document.getElementById('loginPass').value;

    /* Boş alan kontrolü */
    if (!user || !pass) {
      showError('Lütfen kullanıcı adı ve şifrenizi giriniz.');
      return;
    }

    /* Yükleniyor animasyonu */
    btnEl.classList.add('is-loading');

    if (window.admApi) {
      window.admApi.login(user, pass).then(function(res) {
        if (res.ok) {
          localStorage.setItem(AUTH_KEY, '1');
          if (remember.checked) localStorage.setItem(AUTH_KEY + '-remember', '1');
          window.location.replace('index');
        } else {
          btnEl.classList.remove('is-loading');
          showError(res.error || 'Kullanıcı adı veya şifre hatalı.');
          pwInput.value = '';
          pwInput.focus();
        }
      }).catch(function() {
        btnEl.classList.remove('is-loading');
        showError('Sunucuya bağlanılamadı. Lütfen tekrar deneyin.');
      });
    } else {
      setTimeout(function() {
        btnEl.classList.remove('is-loading');
        showError('API bağlantısı kurulamadı.');
        pwInput.value = '';
        pwInput.focus();
      }, 700);
    }
  });

  function showError(msg) {
    errText.textContent = msg;
    errEl.classList.add('is-visible');
    /* Hafif sarsma animasyonu */
    var card = document.querySelector('.login-card');
    card.style.animation = 'none';
    card.offsetHeight;
    card.style.animation = 'shake .3s ease';
  }

  /* Sarsma keyframe (dinamik) */
  var style = document.createElement('style');
  style.textContent = '@keyframes shake{0%,100%{transform:translateX(0)}25%{transform:translateX(-6px)}75%{transform:translateX(6px)}}';
  document.head.appendChild(style);

  /* Enter tuşuyla gönder */
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') form.requestSubmit();
  });
})();
</script>

</body>
</html>
