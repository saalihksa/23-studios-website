<!doctype html>
<html class="no-js" lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>23 Studios | Admin Panel</title>
  <meta name="robots" content="noindex, nofollow">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" type="image/x-icon" href="../assets/img/logo/favicon.png">
  <link rel="stylesheet" href="../assets/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/font-awesome-pro.css">
  <link rel="stylesheet" href="../assets/css/spacing.css">
</head>

<body class="px-admin-body">

  <div class="px-admin-layout">
    <aside class="px-admin-sidebar">
      <div class="px-admin-brand">
        <a href="index" class="px-admin-brand-link">
          <img src="../assets/img/logo/logo-orange.png" alt="23 Studios" class="px-admin-logo-img">
        </a>
      </div>
      <nav class="px-admin-nav" aria-label="Admin main navigation">
        <h6 class="px-admin-nav-title">İçerik Yönetimi</h6>
        <ul>
          <li><a href="index" class="active"><i class="fa-light fa-grid-2"></i> Genel Bakış</a></li>
          <li><a href="home"><i class="fa-light fa-house"></i> Anasayfa</a></li>
          <li><a href="about"><i class="fa-light fa-circle-info"></i> Hakkımızda</a></li>
          <li><a href="projects"><i class="fa-light fa-folder-open"></i> Projeler</a></li>
          <li><a href="indiesync"><i class="fa-light fa-gamepad"></i> IndieSync</a></li>
          <li><a href="blog"><i class="fa-light fa-newspaper"></i> Blog</a></li>
          <li><a href="services"><i class="fa-light fa-sparkles"></i> Hizmetler</a></li>
          <li><a href="team"><i class="fa-light fa-users"></i> Ekip</a></li>
          <li><a href="contact"><i class="fa-light fa-envelope"></i> İletişim</a></li>
        </ul>
        <h6 class="px-admin-nav-title mt-30">Genel Ayarlar</h6>
        <ul>
          <li><a href="navigation"><i class="fa-light fa-bars"></i> Navbar</a></li>
          <li><a href="footer"><i class="fa-light fa-border-bottom"></i> Footer</a></li>
          <li><a href="loader"><i class="fa-light fa-spinner"></i> Loader Mesajları</a></li>
          <li><a href="seo"><i class="fa-light fa-magnifying-glass-chart"></i> SEO / Meta</a></li>
        </ul>
      </nav>
    </aside>

    <main class="px-admin-main">
      <header class="px-admin-topbar">
        <div class="px-admin-topbar-left">
          <h1 class="px-admin-page-title">Genel Bakış</h1>
          <p class="px-admin-page-subtitle">Soldaki menüden bölüme tıklayarak ilgili sayfaya gidebilirsin.</p>
        </div>
        <div class="px-admin-topbar-right">
          <button class="px-admin-user-btn" type="button">
            <span class="px-admin-user-avatar">23</span>
            <span class="px-admin-user-name">Admin</span>
          </button>
        </div>
      </header>

      <section class="px-admin-section">
        <div class="px-admin-section-header">
          <h2>Genel Bakış</h2>
          <p>Her menü kendi sayfasında yönetilir. Aşağıdaki kartlardan ilgili sayfaya geçebilirsin.</p>
        </div>
        <div class="px-admin-grid">
          <article class="px-admin-card">
            <h3>Anasayfa İçeriği</h3>
            <p>Hero başlıkları, about bölümü ve servis ticker içeriklerini düzenle.</p>
            <a href="home" class="px-admin-btn-primary">Düzenlemeye Git</a>
          </article>
          <article class="px-admin-card">
            <h3>Projeler</h3>
            <p>Proje listesi, hero kartları ve yeni proje ekleme.</p>
            <a href="projects" class="px-admin-btn-primary">Düzenlemeye Git</a>
          </article>
          <article class="px-admin-card">
            <h3>Blog</h3>
            <p>Blog yazıları ve kategorileri yönet.</p>
            <a href="blog" class="px-admin-btn-primary">Düzenlemeye Git</a>
          </article>
          <article class="px-admin-card">
            <h3>Hizmetler</h3>
            <p>Hizmet sayfası ve navbar alt menüsü.</p>
            <a href="services" class="px-admin-btn-primary">Düzenlemeye Git</a>
          </article>
          <article class="px-admin-card">
            <h3>Ekip</h3>
            <p>Ekip üyelerini yönet.</p>
            <a href="team" class="px-admin-btn-primary">Düzenlemeye Git</a>
          </article>
          <article class="px-admin-card">
            <h3>İletişim</h3>
            <p>İletişim bilgileri ve form ayarları.</p>
            <a href="contact" class="px-admin-btn-primary">Düzenlemeye Git</a>
          </article>
          <article class="px-admin-card">
            <h3>Navbar</h3>
            <p>Logo ve menü linkleri.</p>
            <a href="navigation" class="px-admin-btn-primary">Düzenlemeye Git</a>
          </article>
          <article class="px-admin-card">
            <h3>Footer</h3>
            <p>Footer başlık, quick links, iletişim ve marquee.</p>
            <a href="footer" class="px-admin-btn-primary">Düzenlemeye Git</a>
          </article>
          <article class="px-admin-card">
            <h3>Loader Mesajları</h3>
            <p>Sayfa geçişlerinde görünen loader mesajlarını düzenle.</p>
            <a href="loader" class="px-admin-btn-primary">Düzenlemeye Git</a>
          </article>
          <article class="px-admin-card">
            <h3>SEO / Meta</h3>
            <p>Meta başlık, açıklama ve Open Graph ayarları.</p>
            <a href="seo" class="px-admin-btn-primary">Düzenlemeye Git</a>
          </article>
        </div>
      </section>
    </main>
  </div>

<script>
  /* Auth kontrolü */
  if (localStorage.getItem('adm-auth-v1') !== '1') {
    window.location.replace('login');
  }
  /* Çıkış butonu */
  document.addEventListener('DOMContentLoaded', function() {
    var btn = document.querySelector('.px-admin-user-btn');
    if (btn) {
      btn.style.cursor = 'pointer';
      btn.title = 'Çıkış Yap';
      btn.addEventListener('click', function() {
        if (confirm('Oturumu kapatmak istiyor musunuz?')) {
          localStorage.removeItem('adm-auth-v1');
          window.location.replace('login');
        }
      });
    }
  });
</script>
</body>

</html>
