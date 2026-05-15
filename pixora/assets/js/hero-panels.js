/* ================================================================
   HERO SIDE PANELS — Space Door Starfield
   ================================================================ */
(function () {
  "use strict";

  var STAR_COUNT = 140;
  var DUST_COUNT = 40; // faint background dust

  function rand(min, max) { return min + Math.random() * (max - min); }

  function makeStars(w, h) {
    var stars = [];

    // Background dust — tiny, barely visible
    for (var i = 0; i < DUST_COUNT; i++) {
      stars.push({
        x: rand(0, w),
        y: rand(0, h),
        r: rand(0.15, 0.5),
        base: rand(0.08, 0.18),
        speed: rand(0.003, 0.007),
        phase: rand(0, Math.PI * 2),
        color: [255, 255, 255]
      });
    }

    // Main stars — varied brightness and color
    for (var j = 0; j < STAR_COUNT; j++) {
      var roll = Math.random();
      var color;
      if (roll < 0.12)      color = [160, 190, 255]; // blue-white
      else if (roll < 0.22) color = [255, 220, 180]; // warm
      else if (roll < 0.28) color = [180, 255, 220]; // teal
      else                  color = [255, 255, 255]; // pure white

      stars.push({
        x: rand(0, w),
        y: rand(0, h),
        r: rand(0.3, 1.4),
        base: rand(0.25, 0.85),
        speed: rand(0.005, 0.022),
        phase: rand(0, Math.PI * 2),
        color: color
      });
    }

    // A few brighter "featured" stars
    for (var k = 0; k < 8; k++) {
      stars.push({
        x: rand(0, w),
        y: rand(0, h),
        r: rand(1.5, 2.2),
        base: rand(0.5, 0.9),
        speed: rand(0.004, 0.01),
        phase: rand(0, Math.PI * 2),
        color: [220, 230, 255],
        glow: true
      });
    }

    return stars;
  }

  function initCanvas(canvas) {
    var W = canvas.offsetWidth || canvas.parentElement.offsetWidth || 200;
    var H = canvas.offsetHeight || canvas.parentElement.offsetHeight || 600;
    canvas.width  = W;
    canvas.height = H;

    var ctx   = canvas.getContext("2d");
    var stars = makeStars(W, H);
    var frame = 0;
    var raf   = null;

    // Pre-calculate a subtle gradient: darker at edges, slightly lighter in center
    var grad = ctx.createRadialGradient(W * 0.5, H * 0.42, 0, W * 0.5, H * 0.42, Math.max(W, H) * 0.72);
    grad.addColorStop(0,   "rgba(10,16,40,0)");
    grad.addColorStop(0.6, "rgba(2,5,14,0)");
    grad.addColorStop(1,   "rgba(0,0,0,0.45)");

    function draw() {
      ctx.clearRect(0, 0, W, H);

      // Very subtle center vignette
      ctx.fillStyle = grad;
      ctx.fillRect(0, 0, W, H);

      for (var i = 0; i < stars.length; i++) {
        var s = stars[i];
        var t = Math.sin(frame * s.speed + s.phase);
        var alpha = s.base + t * (s.base * 0.35);
        alpha = Math.max(0.04, Math.min(1, alpha));

        ctx.beginPath();
        ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
        ctx.fillStyle = "rgba(" + s.color[0] + "," + s.color[1] + "," + s.color[2] + "," + alpha.toFixed(3) + ")";
        ctx.fill();

        // Glow for featured stars
        if (s.glow) {
          ctx.beginPath();
          ctx.arc(s.x, s.y, s.r * 3, 0, Math.PI * 2);
          ctx.fillStyle = "rgba(" + s.color[0] + "," + s.color[1] + "," + s.color[2] + "," + (alpha * 0.08).toFixed(3) + ")";
          ctx.fill();
        }
      }

      frame++;
      raf = requestAnimationFrame(draw);
    }

    // Stop animation if panel is off-screen (performance)
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          if (!raf) raf = requestAnimationFrame(draw);
        } else {
          if (raf) { cancelAnimationFrame(raf); raf = null; }
        }
      });
    }, { threshold: 0 });

    observer.observe(canvas);
    raf = requestAnimationFrame(draw);

    // Resize handler
    window.addEventListener("resize", function () {
      W = canvas.offsetWidth || canvas.parentElement.offsetWidth || 200;
      H = canvas.offsetHeight || canvas.parentElement.offsetHeight || 600;
      canvas.width  = W;
      canvas.height = H;
      stars = makeStars(W, H);
      grad = ctx.createRadialGradient(W * 0.5, H * 0.42, 0, W * 0.5, H * 0.42, Math.max(W, H) * 0.72);
      grad.addColorStop(0,   "rgba(10,16,40,0)");
      grad.addColorStop(0.6, "rgba(2,5,14,0)");
      grad.addColorStop(1,   "rgba(0,0,0,0.45)");
    }, { passive: true });
  }

  function setup() {
    document.querySelectorAll(".px-side-stars").forEach(function (canvas) {
      initCanvas(canvas);
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", setup);
  } else {
    setup();
  }

}());
