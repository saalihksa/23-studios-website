<?php
$ft    = getFooter();
$nav   = getNav();
$ftLang = currentLang();
$marqueeItems = array_map('trim', explode(',', $ft['marquee'] ?? ''));
$navLabels = $nav['navLabels'] ?? [];
?>
            <!-- footer area start -->
            <div class="px-footer-area px-orange-style pt-125 pb-35">
               <div class="container container-1550">
                  <div class="row align-items-center">
                     <div class="col-xl-4 col-lg-4">
                        <div class="px-footer-widget px-footer-col-1 pb-40 px-fade-anim" data-delay=".3">
                           <h4 class="px-footer-widget-title"><?= e($ft['slogan'] ?? 'Bridging games and cultures worldwide') ?></h4>
                           <div class="px-footer-widget-social">
                              <?php if (!empty($ft['instagram'])): ?>
                              <a href="<?= e($ft['instagram']) ?>" target="_blank"><span><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.25 1.5H4.75C2.95507 1.5 1.5 2.95507 1.5 4.75V11.25C1.5 13.0449 2.95507 14.5 4.75 14.5H11.25C13.0449 14.5 14.5 13.0449 14.5 11.25V4.75C14.5 2.95507 13.0449 1.5 11.25 1.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.6016 7.5907C10.6818 8.13166 10.5894 8.68414 10.3375 9.16955C10.0856 9.65497 9.68711 10.0486 9.19862 10.2945C8.71014 10.5404 8.15656 10.6259 7.61663 10.5391C7.0767 10.4522 6.57791 10.1972 6.19121 9.81055C5.80451 9.42385 5.54959 8.92506 5.46271 8.38513C5.37583 7.8452 5.46141 7.29163 5.70728 6.80314C5.95315 6.31465 6.34679 5.91613 6.83221 5.66425C7.31763 5.41238 7.87011 5.31998 8.41107 5.4002C8.96287 5.48202 9.47372 5.73915 9.86817 6.1336C10.2626 6.52804 10.5197 7.0389 10.6016 7.5907Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.5742 4.42578H11.5842" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                              <?php endif; ?>
                              <?php if (!empty($ft['linkedin'])): ?>
                              <a href="<?= e($ft['linkedin']) ?>" target="_blank"><span><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.5 5.5H0.5V15.5H3.5V5.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M2 3.5C2.82843 3.5 3.5 2.82843 3.5 2C3.5 1.17157 2.82843 0.5 2 0.5C1.17157 0.5 0.5 1.17157 0.5 2C0.5 2.82843 1.17157 3.5 2 3.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M15.5 15.5H12.5V10.5C12.5 9.5 12 8.5 10.5 8.5C9 8.5 8.5 9.5 8.5 10.5V15.5H5.5V5.5H8.5V7C8.5 7 9.5 5.5 11.5 5.5C13.5 5.5 15.5 6.5 15.5 9.5V15.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg></span></a>
                              <?php endif; ?>
                              <?php if (!empty($ft['twitter'])): ?>
                              <a href="<?= e($ft['twitter']) ?>" target="_blank"><span><svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M4.41177 0H0L5.23083 6.87316L0.334618 12.6389H2.59681L6.29998 8.27809L9.58823 12.5988H14L8.6172 5.52593L8.62673 5.53813L13.2614 0.0802914H10.9992L7.55741 4.13336L4.41177 0ZM2.43522 1.20371H3.80866L11.5648 11.395H10.1913L2.43522 1.20371Z" fill="currentColor"/></svg></span></a>
                              <?php endif; ?>
                           </div>
                        </div>
                     </div>
                     <div class="col-xl-5 col-lg-4 col-md-6">
                        <div class="px-footer-widget px-footer-col-2 pb-40">
                           <h4 class="px-footer-widget-title-sm pre mb-25"><?= e($ft['qlLabel'] ?? 'Quick links') ?></h4>
                           <div class="px-footer-widget-menu">
                              <ul>
                                 <li><a href="<?= e(navUrl($ft['qlHome'] ?? '', $ftLang)) ?>"><?= e($navLabels['home'] ?? 'Home') ?></a></li>
                                 <li><a href="<?= e(navUrl($ft['qlAbout'] ?? 'about', $ftLang)) ?>"><?= e($navLabels['about'] ?? 'About Us') ?></a></li>
                                 <li><a href="<?= e(navUrl($ft['qlServices'] ?? 'services', $ftLang)) ?>"><?= e($navLabels['services'] ?? 'Services') ?></a></li>
                                 <li><a href="<?= e(navUrl($ft['qlProjects'] ?? 'projects', $ftLang)) ?>"><?= e($navLabels['projects'] ?? 'Projects') ?></a></li>
                                 <li><a href="<?= e(navUrl($ft['qlTeam'] ?? 'team', $ftLang)) ?>"><?= e($navLabels['team'] ?? 'Team') ?></a></li>
                                 <li><a href="<?= e(navUrl($ft['qlBlog'] ?? 'blog', $ftLang)) ?>"><?= e($navLabels['blog'] ?? 'Blog') ?></a></li>
                                 <li><a href="<?= e(navUrl($ft['qlContact'] ?? 'contact', $ftLang)) ?>"><?= e($navLabels['contact'] ?? 'Contact') ?></a></li>
                              </ul>
                           </div>
                        </div>
                     </div>
                     <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="px-footer-widget px-footer-col-3 pb-40 mb-30">
                           <h4 class="px-footer-widget-title-sm pre mb-20"><?= e($ft['contactLabel'] ?? 'Contact') ?></h4>
                           <div class="px-footer-widget-info">
                              <a href="mailto:<?= e($ft['email'] ?? '') ?>"><?= e($ft['email'] ?? '') ?></a>
                              <a href="tel:<?= e(preg_replace('/\s+/', '', $ft['phone'] ?? '')) ?>"><?= e($ft['phone'] ?? '') ?></a>
                           </div>
                           <div class="px-footer-widget-info">
                              <span><?= e($ft['address'] ?? '') ?></span>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="px-copyright-area px-orange-style">
               <div class="container container-1550">
                  <div class="row">
                     <div class="col-xl-12">
                        <div class="pxopyright-content text-center">
                           <h2 class="px-copyright-big-text"><?= e($ft['copyright'] ?? '23 Studios') ?></h2>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php if ($marqueeItems): ?>
            <div class="px-footer-marquee">
               <div class="px-footer-marquee-track">
                  <?php foreach ($marqueeItems as $item): ?>
                  <div class="px-footer-marquee-item"><span class="dot"></span><?= e($item) ?></div>
                  <?php endforeach; ?>
                  <?php foreach ($marqueeItems as $item): ?>
                  <div class="px-footer-marquee-item"><span class="dot"></span><?= e($item) ?></div>
                  <?php endforeach; ?>
               </div>
            </div>
            <?php endif; ?>

         </footer>
      </div>
   </div>

   <script src="assets/js/vendor/jquery.js" defer></script>
   <script src="assets/js/bootstrap-bundle.js" defer></script>
   <script src="assets/js/swiper-bundle.js" defer></script>
   <script src="assets/js/magnific-popup.js" defer></script>
   <script src="assets/js/nice-select.js" defer></script>
   <script src="assets/js/purecounter.js" defer></script>
   <script src="assets/js/plugin.js" defer></script>
   <script src="assets/js/ripple-2.js" defer></script>
   <script src="assets/js/slider-active.js" defer></script>
   <script src="assets/js/imagesloaded-pkgd.js" defer></script>
   <script src="assets/js/ajax-form.js" defer></script>
   <script src="assets/js/main.js" defer></script>
   <script src="assets/js/xp-achievement.js" defer></script>
   <!-- Koşullu yükleme: sayfa bu elementleri içeriyorsa ilgili JS yüklenir -->
   <script>
   (function(){
     function lazyScript(src) {
       var s = document.createElement('script'); s.src = src; s.defer = true;
       document.body.appendChild(s);
     }
     window.addEventListener('DOMContentLoaded', function() {
       /* matter.js + throwable.js: sadece throwable elementi varsa (iletişim sayfası) */
       if (document.querySelector('[data-px-throwable-scene]')) {
         lazyScript('assets/js/matter.js');
         lazyScript('assets/js/throwable.js');
       }
       /* pixel-panels.js: sadece hero pixel city panelleri varsa (anasayfa) */
       if (document.getElementById('heroPrevPanel') || document.getElementById('heroNextPanel') || document.querySelector('.px-hero-area.px-hero-bg')) {
         lazyScript('assets/js/pixel-panels.js');
       }
       /* isotope: sadece .grid elementi varsa (projeler sayfası) */
       if (document.querySelector('.grid')) {
         lazyScript('assets/js/isotope-pkgd.js');
       }
     });
   })();
   </script>

<!-- ── Cookie Consent ──────────────────────────────────────── -->
<div id="px-cookie-bar" role="dialog" aria-label="Cookie consent" style="display:none;">
  <div class="px-ck-inner">
    <p class="px-ck-text">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink:0;margin-right:6px;color:#dc2626;vertical-align:-2px"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10c0-.386-.022-.767-.064-1.143a2 2 0 0 1-2.572-2.572A9.96 9.96 0 0 0 18 8a2 2 0 1 1-2-2 9.98 9.98 0 0 0-1.857-.875A2 2 0 1 1 12 2Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="8.5" cy="13.5" r="1.2" fill="currentColor"/><circle cx="13" cy="16" r="1.2" fill="currentColor"/><circle cx="14.5" cy="10.5" r="1.2" fill="currentColor"/></svg>
      We use cookies to improve your experience.
    </p>
    <div class="px-ck-actions">
      <button id="px-cookie-accept" class="px-ck-btn px-ck-btn--ok">Accept</button>
      <button id="px-cookie-decline" class="px-ck-btn px-ck-btn--no">Decline</button>
    </div>
  </div>
</div>

<style>
#px-cookie-bar {
  position: fixed;
  bottom: 24px;
  left: 20px;
  z-index: 9980;
  max-width: 400px;
  width: calc(100vw - 40px);
  animation: px-ck-in .35s cubic-bezier(.22,1,.36,1) both;
}
@keyframes px-ck-in {
  from { opacity:0; transform:translateY(14px); }
  to   { opacity:1; transform:translateY(0); }
}
.px-ck-inner {
  display: flex;
  align-items: center;
  gap: 10px;
  background: rgba(10,10,14,.96);
  border: 1.5px solid #dc2626;
  border-radius: 10px;
  padding: 10px 12px;
  backdrop-filter: blur(18px);
  -webkit-backdrop-filter: blur(18px);
  box-shadow: 0 8px 32px rgba(0,0,0,.55);
}
.px-ck-text {
  flex: 1;
  min-width: 0;
  margin: 0;
  font-size: 11.5px;
  color: rgba(255,255,255,.52);
  line-height: 1.4;
  display: flex;
  align-items: center;
}
.px-ck-actions {
  display: flex;
  gap: 6px;
  flex-shrink: 0;
}
.px-ck-btn {
  padding: 6px 13px;
  font-size: 11.5px;
  font-weight: 600;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  font-family: inherit;
  white-space: nowrap;
  transition: background .15s, color .15s;
}
.px-ck-btn--ok  { background: #dc2626; color: #fff; }
.px-ck-btn--ok:hover  { background: #b91c1c; }
.px-ck-btn--no  { background: rgba(255,255,255,.07); color: rgba(255,255,255,.5); border: 1px solid rgba(255,255,255,.1); }
.px-ck-btn--no:hover  { background: rgba(255,255,255,.12); color: rgba(255,255,255,.75); }
@media (max-width: 480px) {
  #px-cookie-bar { bottom: 16px; left: 12px; width: calc(100vw - 24px); }
  .px-ck-inner { flex-direction: column; align-items: flex-start; gap: 8px; padding: 10px 12px; }
  .px-ck-actions { align-self: stretch; }
  .px-ck-btn { flex: 1; text-align: center; }
}
</style>

<script>
(function(){
  var bar = document.getElementById('px-cookie-bar');
  var KEY = 'px-cookie-consent';
  function dismiss(){
    bar.style.transition='opacity .28s,transform .28s';
    bar.style.opacity='0';
    bar.style.transform='translateY(10px)';
    setTimeout(function(){bar.style.display='none';},300);
  }
  if(!localStorage.getItem(KEY)) bar.style.display='block';
  document.getElementById('px-cookie-accept').onclick=function(){localStorage.setItem(KEY,'accepted');dismiss();};
  document.getElementById('px-cookie-decline').onclick=function(){localStorage.setItem(KEY,'declined');dismiss();};
})();
</script>
<!-- ── /Cookie Consent ─────────────────────────────────────── -->
</body>
</html>
