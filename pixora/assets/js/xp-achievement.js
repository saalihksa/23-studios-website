(function () {
  'use strict';

  /* Sayfa anahtarı (her sayfa kendi başarımlarını açar) */
  function getPageKey() {
    var p = (location.pathname || '').replace(/^\//, '').replace(/\.html$/, '') || 'index';
    return p || 'index';
  }

  /* Sayfa adı — başarım metninde kullanılır ({page} yerine) */
  function getPageLabel() {
    var key = getPageKey();
    var labels = {
      '': 'the page', 'index': 'the page',
      'about': 'About', 'services': 'Services', 'service-2': 'Services',
      'projects': 'Projects', 'portfolio-1': 'Portfolio',
      'team': 'Team', 'blog': 'Blog', 'contact': 'Contact',
      'indiesync': 'IndieSync', 'indiesync-detail': 'IndieSync',
      'witcher-3': 'The Witcher 3', 'cyberpunk-2077': 'Cyberpunk 2077',
      'stalker-2': 'S.T.A.L.K.E.R. 2', 'warhammer-40000': 'Warhammer 40K',
      'prince-of-persia': 'Prince of Persia', 'shin-megami-tensei-v': 'SMT V',
      'endless-legend-2': 'Endless Legend 2', 'two-point-museum': 'Two Point Museum',
      'blog-details': 'Blog', 'blog-details-2': 'Blog', 'blog-details-3': 'Blog',
      'blog-details-4': 'Blog', 'blog-details-5': 'Blog', 'blog-details-6': 'Blog',
      'blog-details-dark': 'Blog', 'blog-standard-dark': 'Blog',
      'portfolio-details-1-dark': 'Project'
    };
    return labels[key] || key.replace(/-/g, ' ');
  }

  /* SVG ikonlar — kırmızı/beyaz tema, 28x28 */
  var ICONS = {
    explore: '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="#e8312a" stroke-width="1.5"/><path d="M16.24 7.76 13.41 13.41 7.76 16.24l2.83-5.65 5.65-2.83z" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/><circle cx="12" cy="12" r="1.5" fill="#e8312a"/></svg>',
    sword:   '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24"><path d="M4 20 14 10M14 4h6v6L10 20l-3-1-1-3 8-10z" stroke="#e8312a" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.5 17.5 6 19M7 16.5 8.5 18" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg>',
    shield:  '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24"><path d="M12 3 4 6v6c0 4.42 3.36 8.56 8 9.93C17.64 20.56 21 16.42 21 12V6l-9-3z" stroke="#e8312a" stroke-width="1.5" stroke-linejoin="round"/><path d="M9 12l2 2 4-4" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    trophy:  '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24"><path d="M6 4h12v8a6 6 0 0 1-12 0V4z" stroke="#e8312a" stroke-width="1.5" stroke-linejoin="round"/><path d="M6 7H3a2 2 0 0 0 0 4h3M18 7h3a2 2 0 0 1 0 4h-3M12 18v3M9 21h6" stroke="#e8312a" stroke-width="1.5" stroke-linecap="round"/></svg>',
    crown:   '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24"><path d="M3 17h18L18 8l-4 5-2-6-2 6-4-5-3 9z" stroke="#e8312a" stroke-width="1.5" stroke-linejoin="round"/><rect x="3" y="17" width="18" height="2.5" rx="1" fill="#e8312a" opacity=".4"/><circle cx="12" cy="5" r="1.5" fill="#e8312a"/><circle cx="5"  cy="9" r="1.5" fill="#e8312a"/><circle cx="19" cy="9" r="1.5" fill="#e8312a"/></svg>'
  };

  var XP = {
    unlocked: {},   /* sayfa bazlı: unlocked[pageKey][at] */

    milestones: [
      { at: 10,  icon: ICONS.explore, title: 'First Look',      text: '10% of {page} read — curiosity unlocked.',        xp: 100,  barPct: 10  },
      { at: 25,  icon: ICONS.sword,   title: 'Deep Dive',        text: '25% through {page} — you\'re getting invested.',  xp: 250,  barPct: 25  },
      { at: 50,  icon: ICONS.shield,  title: 'Script Master',    text: '50% of {page} conquered — halfway legend.',       xp: 500,  barPct: 50  },
      { at: 75,  icon: ICONS.trophy,  title: 'Senior Localizer', text: '75% of {page} — almost a studio veteran!',       xp: 750,  barPct: 75  },
      { at: 100, icon: ICONS.crown,   title: 'Legend Localizer', text: '100% of {page} — you\'ve earned the full brief!', xp: 1000, barPct: 100 }
    ],

    init: function () {
      this.pill      = document.getElementById('xp-pill');
      this.fill      = document.getElementById('xp-pill-fill');
      this.pillText  = document.getElementById('xp-pill-text');
      this.toast     = document.getElementById('xp-toast');
      this.toastIcon = document.getElementById('xp-toast-icon');
      this.toastTitle= document.getElementById('xp-toast-title');
      this.toastText = document.getElementById('xp-toast-text');

      if (!this.pill) return;

      this.bind();

      var self = this;
      var shown = false;
      var showOnScroll = function () {
        if (!shown && window.scrollY > 60) {
          shown = true;
          self.pill.classList.add('visible');
          window.removeEventListener('scroll', showOnScroll);
        }
      };
      window.addEventListener('scroll', showOnScroll);

      if (window.scrollY > 60) {
        this.pill.classList.add('visible');
        shown = true;
      }
    },

    bind: function () {
      var self = this;
      var ticking = false;
      window.addEventListener('scroll', function () {
        if (!ticking) {
          requestAnimationFrame(function () {
            self.update();
            ticking = false;
          });
          ticking = true;
        }
      });
    },

    update: function () {
      var doc = document.documentElement;
      var scrollTop    = window.pageYOffset || doc.scrollTop;
      var scrollHeight = doc.scrollHeight - doc.clientHeight;
      var pct = scrollHeight > 0 ? Math.min(100, Math.round((scrollTop / scrollHeight) * 100)) : 0;

      if (this.fill)     this.fill.style.width = pct + '%';
      if (this.pillText) this.pillText.textContent = pct + '%';

      this.checkMilestones(pct);
    },

    checkMilestones: function (pct) {
      var pageKey = getPageKey();
      this.unlocked[pageKey] = this.unlocked[pageKey] || {};
      for (var i = 0; i < this.milestones.length; i++) {
        var m = this.milestones[i];
        if (pct >= m.at && !this.unlocked[pageKey][m.at]) {
          this.unlocked[pageKey][m.at] = true;
          this.showToast(m.icon, m.title, m.text, m.xp, m.barPct);
          break;
        }
      }
    },

    showToast: function (iconSVG, title, text, xp, barPct) {
      if (!this.toast) return;
      var self = this;
      var pageLabel = getPageLabel();
      var displayText = (text || '').replace(/\{page\}/g, pageLabel);

      if (this.toastIcon)  this.toastIcon.innerHTML   = iconSVG;
      if (this.toastTitle) this.toastTitle.textContent = title;
      if (this.toastText)  this.toastText.textContent  = displayText;

      var xpFill  = this.toast.querySelector('.xp-toast-xp-fill');
      var xpLabel = this.toast.querySelector('.xp-toast-xp-label');
      if (xpFill)  { xpFill.style.transition = 'none'; xpFill.style.width = '0%'; }
      if (xpLabel) xpLabel.textContent = '+' + (xp || 0) + ' XP';

      /* Göster — önce sıfırla, sonra canlandır */
      this.toast.style.transition  = 'none';
      this.toast.style.opacity     = '0';
      this.toast.style.transform   = 'translateY(14px)';
      this.toast.style.display     = 'block';
      this.toast.style.pointerEvents = 'auto';

      requestAnimationFrame(function () {
        requestAnimationFrame(function () {
          self.toast.style.transition = 'opacity 0.38s ease, transform 0.42s cubic-bezier(0.22,0.61,0.36,1)';
          self.toast.style.opacity    = '1';
          self.toast.style.transform  = 'translateY(0)';

          setTimeout(function () {
            if (xpFill) {
              xpFill.style.transition = 'width 0.9s cubic-bezier(0.4,0,0.2,1)';
              xpFill.style.width      = (barPct || 0) + '%';
            }
          }, 180);
        });
      });

      clearTimeout(this._timer);
      this._timer = setTimeout(function () {
        self.toast.style.transition  = 'opacity 0.38s ease, transform 0.38s ease';
        self.toast.style.opacity     = '0';
        self.toast.style.transform   = 'translateY(10px)';
        setTimeout(function () {
          self.toast.style.display     = 'none';
          self.toast.style.pointerEvents = 'none';
        }, 400);
      }, 4000);
    }
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { XP.init(); });
  } else {
    XP.init();
  }
})();
