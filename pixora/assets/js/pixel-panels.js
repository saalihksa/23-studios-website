/* ================================================================
   PIXEL-ART CITY — Hero section cityscapes
   Side panels: residential towers
   Center bg:   industrial / mixed district (different building types)
   ================================================================ */
(function () {
  "use strict";

  var PX = 8;

  var C = {
    bldg1: "#07080c", bldg2: "#0a0b10", bldg3: "#0d0e16",
    bldg4: "#10111b", bldg5: "#141520", bldg6: "#181a28",
    winRed: "#dc2626", winDim: "#6b1515", winOrange: "#b83d00",
    winWarm: "#cc5500", winCyan: "#1a8a8a", winCyanDim: "#0d4a4a",
    towerTop: "#ff2222",
    edgeLine: "rgba(255,255,255,0.07)"
  };

  function rect(x, y, w, h, f) {
    return '<rect x="'+x+'" y="'+y+'" width="'+w+'" height="'+h+'" fill="'+f+'"/>';
  }

  function seededRng(seed) {
    return function () {
      seed = (seed * 16807 + 0) % 2147483647;
      return (seed - 1) / 2147483646;
    };
  }

  function bldg(col, topRow, wCols, ground, f) {
    var w = wCols * PX, h = (ground - topRow) * PX;
    var x = col * PX, y = topRow * PX;
    var s = rect(x, y, w, h, f);
    s += rect(x, y, 1, h, C.edgeLine);
    s += rect(x, y, w, 1, C.edgeLine);
    s += rect(x + w - 1, y, 1, h, C.edgeLine);
    return s;
  }

  function winGrid(rng, bCol, topRow, wCols, ground, density) {
    var s = "", ws = PX - 3;
    for (var row = topRow + 2; row < ground - 1; row += 2) {
      for (var c = bCol; c < bCol + wCols; c++) {
        if (rng() < density) {
          var color, roll = rng();
          if (roll < 0.18) color = C.winRed;
          else if (roll < 0.36) color = C.winDim;
          else if (roll < 0.52) color = C.winOrange;
          else if (roll < 0.68) color = C.winWarm;
          else if (roll < 0.82) color = C.winCyan;
          else color = C.winCyanDim;
          s += rect(c*PX + 2, row*PX + 1, ws, ws, color);
        }
      }
    }
    return s;
  }

  function stars(rng, cols, maxRow) {
    var s = "", count = Math.floor(cols * 0.8) + Math.floor(rng() * cols * 0.4);
    for (var i = 0; i < count; i++) {
      var sx = Math.floor(rng() * cols), sy = Math.floor(rng() * maxRow);
      var t = rng();
      var starColor = t < 0.2 ? "rgba(255,255,255,0.5)" : t < 0.5 ? "rgba(255,255,255,0.2)" : "rgba(255,255,255,0.1)";
      if (t > 0.85) starColor = "rgba(255,200,120,0.25)";
      else if (t > 0.92) starColor = "rgba(160,200,255,0.2)";
      s += rect(sx*PX+3, sy*PX+3, 2, 2, starColor);
    }
    return s;
  }

  // Kayan yıldız: her yüklemede farklı konum ve yön (Math.random)
  function shootingStars(rng, cols, maxRow, count) {
    var s = "", i, seg, len = 6;
    var n = (count || 2);
    for (i = 0; i < n; i++) {
      var dir = Math.random() < 0.5 ? 1 : -1;
      var sx = (Math.floor(Math.random() * (cols - 4)) + 1) * PX + 2;
      var sy = Math.floor(Math.random() * (maxRow - 6)) * PX + 2;
      s += '<g class="px-shooting-star" data-dir="' + dir + '">';
      for (seg = 0; seg < len; seg++) {
        var dx = dir * seg * 2, dy = seg * 2;
        var opacity = seg === 0 ? 0.5 : seg === 1 ? 0.28 : seg === 2 ? 0.15 : seg === 3 ? 0.08 : 0.04;
        s += rect(sx + dx, sy + dy, 2, 2, "rgba(255,255,255," + opacity + ")");
      }
      s += rect(sx + dir * len * 2, sy + len * 2, 2, 2, "rgba(255,255,255,0.65)");
      s += "</g>";
    }
    return s;
  }

  function skyDefs(id) {
    return '<defs>'
      + '<linearGradient id="sky'+id+'" x1="0" y1="0" x2="0" y2="1">'
      + '<stop offset="0%" stop-color="#03040a"/>'
      + '<stop offset="35%" stop-color="#060810"/>'
      + '<stop offset="65%" stop-color="#0c0a18"/>'
      + '<stop offset="85%" stop-color="#0f0c1a"/>'
      + '<stop offset="100%" stop-color="#0a0812"/>'
      + '</linearGradient>'
      + '<radialGradient id="glow'+id+'" cx="50%" cy="100%" r="70%">'
      + '<stop offset="0%" stop-color="rgba(220,38,38,0.06)"/>'
      + '<stop offset="50%" stop-color="rgba(184,61,0,0.03)"/>'
      + '<stop offset="100%" stop-color="rgba(26,138,138,0)"/>'
      + '</radialGradient>'
      + '</defs>';
  }

  function wrap(w, h, inner) {
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '+w+' '+h+'"'
      + ' shape-rendering="crispEdges" preserveAspectRatio="xMidYMax slice"'
      + ' style="width:100%;height:100%;display:block;">' + inner + '</svg>';
  }

  // ══════════════════════════════════════════════════════════════
  // SIDE PANELS — Residential towers
  // ══════════════════════════════════════════════════════════════
  var SC = 25, SG = 100, SW = SC*PX, SH = SG*PX;

  function buildLeft() {
    var rng = seededRng(23091), G = SG, s = '';
    s += skyDefs("L");
    s += rect(0,0,SW,SH,"url(#skyL)");
    s += stars(rng,SC,58);
    s += shootingStars(rng,SC,58,2);
    s += rect(0,55*PX,SW,45*PX,"url(#glowL)");

    s += bldg(0,84,8,G,C.bldg1); s += bldg(18,82,7,G,C.bldg1);
    s += bldg(0,78,5,G,C.bldg2); s += bldg(4,72,5,G,C.bldg3);
    s += winGrid(rng,5,74,3,G,0.22);
    s += bldg(9,80,3,G,C.bldg2); s += bldg(15,74,4,G,C.bldg3);
    s += winGrid(rng,16,76,2,G,0.18);
    s += bldg(19,76,6,G,C.bldg2); s += winGrid(rng,20,78,4,G,0.16);
    s += bldg(0,80,4,G,C.bldg3); s += winGrid(rng,1,82,2,G,0.28);
    s += bldg(3,68,4,G,C.bldg4); s += winGrid(rng,4,70,2,G,0.32);
    s += rect(4*PX,67*PX,2*PX,PX,C.bldg5);
    s += bldg(7,82,3,G,C.bldg3);

    // Tower
    s += bldg(10,58,5,G,C.bldg4); s += winGrid(rng,11,60,3,G,0.30);
    s += bldg(12,30,3,G,C.bldg5); s += winGrid(rng,12,32,3,G,0.35);
    s += rect(11*PX,30*PX,5*PX,2*PX,C.bldg6);
    s += bldg(13,20,1,G,C.bldg5); s += winGrid(rng,13,22,1,G,0.45);
    s += rect(13*PX+2,12*PX,PX-4,8*PX,C.bldg6);
    s += '<rect class="px-tower-light" x="'+(13*PX+1)+'" y="'+(11*PX)+'" width="'+(PX-2)+'" height="'+PX+'" fill="'+C.towerTop+'"/>';

    s += bldg(15,72,4,G,C.bldg4); s += winGrid(rng,15,74,3,G,0.26);
    s += bldg(18,66,4,G,C.bldg5); s += winGrid(rng,19,68,3,G,0.30);
    s += bldg(22,78,3,G,C.bldg3); s += winGrid(rng,22,80,2,G,0.20);
    s += rect(0,98*PX,SW,2*PX,C.bldg1);
    s += rect(0,98*PX,SW,1,C.edgeLine);
    return wrap(SW,SH,s);
  }

  function buildRight() {
    var rng = seededRng(20090), G = SG, s = '';
    s += skyDefs("R");
    s += rect(0,0,SW,SH,"url(#skyR)");
    s += stars(rng,SC,58);
    s += shootingStars(rng,SC,58,2);
    s += rect(0,55*PX,SW,45*PX,"url(#glowR)");

    s += bldg(0,82,7,G,C.bldg1); s += bldg(17,84,8,G,C.bldg1);
    s += bldg(0,76,6,G,C.bldg2); s += winGrid(rng,1,78,4,G,0.16);
    s += bldg(6,74,4,G,C.bldg3); s += winGrid(rng,7,76,2,G,0.18);
    s += bldg(12,80,3,G,C.bldg2); s += bldg(16,72,5,G,C.bldg3);
    s += winGrid(rng,17,74,3,G,0.22);
    s += bldg(20,78,5,G,C.bldg2);
    s += bldg(0,78,3,G,C.bldg3); s += winGrid(rng,0,80,2,G,0.20);
    s += bldg(3,66,4,G,C.bldg5); s += winGrid(rng,4,68,3,G,0.30);
    s += bldg(7,72,4,G,C.bldg4); s += winGrid(rng,7,74,3,G,0.26);

    // Tower
    s += bldg(10,58,5,G,C.bldg4); s += winGrid(rng,11,60,3,G,0.30);
    s += bldg(11,30,3,G,C.bldg5); s += winGrid(rng,11,32,3,G,0.35);
    s += rect(10*PX,30*PX,5*PX,2*PX,C.bldg6);
    s += bldg(12,20,1,G,C.bldg5); s += winGrid(rng,12,22,1,G,0.45);
    s += rect(12*PX+2,12*PX,PX-4,8*PX,C.bldg6);
    s += '<rect class="px-tower-light" x="'+(12*PX+1)+'" y="'+(11*PX)+'" width="'+(PX-2)+'" height="'+PX+'" fill="'+C.towerTop+'"/>';

    s += bldg(15,82,3,G,C.bldg3);
    s += bldg(17,68,4,G,C.bldg4); s += winGrid(rng,18,70,2,G,0.32);
    s += bldg(21,80,4,G,C.bldg3); s += winGrid(rng,22,82,2,G,0.28);
    s += rect(0,98*PX,SW,2*PX,C.bldg1);
    s += rect(0,98*PX,SW,1,C.edgeLine);
    return wrap(SW,SH,s);
  }

  // ══════════════════════════════════════════════════════════════
  // CENTER BACKGROUND — Industrial / mixed district
  // Different building types: warehouses, factories, domes, cranes
  // ══════════════════════════════════════════════════════════════
  var BC = 160, BG = 100, BW = BC*PX, BH = BG*PX;

  // Warehouse: wide & low, horizontal window strips
  function warehouse(rng, col, topRow, wCols, G) {
    var s = bldg(col, topRow, wCols, G, C.bldg3);
    // Horizontal window strip (industrial style)
    for (var row = topRow + 3; row < G - 2; row += 4) {
      s += rect(col*PX + 2, row*PX, (wCols*PX) - 4, 2, "rgba(255,255,255,0.025)");
      for (var c = col + 1; c < col + wCols - 1; c += 2) {
        if (rng() < 0.3) s += rect(c*PX + 1, row*PX, PX - 2, 2, rng() < 0.5 ? C.winDim : C.winOrange);
      }
    }
    // Roof edge
    s += rect(col*PX, topRow*PX, wCols*PX, PX, C.bldg5);
    return s;
  }

  // Smokestack: very thin, tall
  function smokestack(col, topRow, G) {
    var s = rect(col*PX + 2, topRow*PX, PX - 4, (G - topRow)*PX, C.bldg5);
    // Red warning band
    s += rect(col*PX + 2, (topRow + 2)*PX, PX - 4, PX, "rgba(220,38,38,0.2)");
    // Top light
    s += '<rect class="px-tower-light" x="'+(col*PX+1)+'" y="'+((topRow-1)*PX)+'" width="'+(PX-2)+'" height="'+PX+'" fill="'+C.towerTop+'"/>';
    return s;
  }

  // Dome: rounded top building (semicircle via rects)
  function dome(rng, col, topRow, wCols, G) {
    var s = bldg(col, topRow + 3, wCols, G, C.bldg4);
    var cx = col + Math.floor(wCols / 2);
    var r = Math.floor(wCols / 2);
    // Approximate dome with stepped rects
    for (var dy = 0; dy <= r; dy++) {
      var w = Math.round(Math.sqrt(r * r - dy * dy));
      if (w > 0) {
        s += rect((cx - w)*PX, (topRow + 3 - dy)*PX, w*2*PX, PX, C.bldg5);
      }
    }
    s += winGrid(rng, col + 1, topRow + 5, wCols - 2, G, 0.18);
    return s;
  }

  // Crane: skeletal frame structure
  function crane(col, topRow, G) {
    var base = G - 5;
    var s = '';
    // Vertical mast
    s += rect(col*PX + 3, topRow*PX, 2, (base - topRow)*PX, C.bldg6);
    // Horizontal jib
    s += rect((col - 3)*PX, (topRow + 2)*PX, 7*PX, 2, C.bldg6);
    // Counter jib
    s += rect((col + 1)*PX, (topRow + 2)*PX, 3*PX, 2, C.bldg5);
    // Diagonal support
    s += rect((col - 2)*PX, (topRow + 3)*PX, 2, 3*PX, "rgba(255,255,255,0.03)");
    // Hook line
    s += rect((col - 2)*PX + 3, (topRow + 3)*PX, 1, 5*PX, "rgba(255,255,255,0.04)");
    // Top light
    s += '<rect class="px-tower-light" x="'+(col*PX+1)+'" y="'+((topRow-1)*PX)+'" width="'+(PX-2)+'" height="'+PX+'" fill="'+C.towerTop+'"/>';
    // Base
    s += rect((col - 1)*PX, base*PX, 3*PX, (G - base)*PX, C.bldg4);
    return s;
  }

  // Water tower: tank on stilts
  function waterTower(col, topRow, G) {
    var s = '';
    var tankH = 4;
    // Stilts
    s += rect(col*PX + 1, (topRow + tankH)*PX, 2, (G - topRow - tankH)*PX, C.bldg5);
    s += rect((col + 2)*PX - 1, (topRow + tankH)*PX, 2, (G - topRow - tankH)*PX, C.bldg5);
    // Tank
    s += rect((col - 1)*PX, topRow*PX, 4*PX, tankH*PX, C.bldg6);
    // Rim
    s += rect((col - 1)*PX, topRow*PX, 4*PX, PX, "#1c1e30");
    return s;
  }

  // Stepped building: cascading rooftop
  function stepped(rng, col, topRow, wCols, G) {
    var s = '';
    var steps = Math.min(3, Math.floor(wCols / 2));
    for (var i = 0; i < steps; i++) {
      var sTop = topRow + i * 4;
      var sCol = col + i;
      var sW = wCols - i * 2;
      if (sW < 1) break;
      s += bldg(sCol, sTop, sW, G, i === 0 ? C.bldg4 : C.bldg5);
    }
    s += winGrid(rng, col + 1, topRow + 2, Math.max(1, wCols - 2), G, 0.22);
    return s;
  }

  // Neon sign on building face (red or cyan for variety)
  function neonSign(col, row, w, isCyan) {
    if (isCyan) {
      return rect(col*PX, row*PX, w*PX, 2, "rgba(26,138,138,0.22)")
        + rect(col*PX, row*PX - 2, w*PX, 1, "rgba(26,138,138,0.06)");
    }
    return rect(col*PX, row*PX, w*PX, 2, "rgba(220,38,38,0.25)")
      + rect(col*PX, row*PX - 2, w*PX, 1, "rgba(220,38,38,0.08)");
  }

  function buildHeroBg() {
    var rng = seededRng(23200), G = BG, s = '', i;

    s += skyDefs("BG");
    s += rect(0, 0, BW, BH, "url(#skyBG)");
    s += stars(rng, BC, 50);
    s += shootingStars(rng, BC, 50, 3);
    s += rect(0, 48*PX, BW, 8*PX, "rgba(12,10,20,0.25)");
    s += rect(0, 55*PX, BW, 45*PX, "url(#glowBG)");

    // ── FAR SILHOUETTES ──
    var far = [
      [0,78,12],[10,76,8],[16,80,6],[20,75,10],[28,78,8],[34,76,7],
      [40,80,6],[44,74,10],[52,78,8],[58,76,7],[64,80,6],[68,75,10],
      [76,78,8],[82,76,7],[88,80,6],[92,74,10],[100,78,8],[106,76,7],
      [112,80,6],[116,75,10],[124,78,8],[130,76,7],[136,80,6],[140,74,10],
      [148,78,8],[154,76,6]
    ];
    for (i = 0; i < far.length; i++) {
      s += bldg(far[i][0], far[i][1], far[i][2], G, C.bldg1);
    }

    // ── MID LAYER — warehouses, factories ──
    // Warehouses (wide, low)
    s += warehouse(rng, 2, 82, 10, G);
    s += warehouse(rng, 24, 80, 8, G);
    s += warehouse(rng, 50, 83, 12, G);
    s += warehouse(rng, 72, 81, 9, G);
    s += warehouse(rng, 95, 82, 11, G);
    s += warehouse(rng, 118, 80, 8, G);
    s += warehouse(rng, 140, 83, 10, G);

    // Medium factory buildings
    var mids = [
      [14,74,6,C.bldg2],[35,72,5,C.bldg3],[46,76,4,C.bldg2],
      [64,73,7,C.bldg3],[84,75,5,C.bldg2],[108,72,6,C.bldg3],
      [130,74,5,C.bldg2],[152,73,4,C.bldg3]
    ];
    for (i = 0; i < mids.length; i++) {
      var m = mids[i];
      s += bldg(m[0], m[1], m[2], G, m[3]);
      if (rng() < 0.6) s += winGrid(rng, m[0]+1, m[1]+2, Math.max(1, m[2]-2), G, 0.12);
    }

    // ── FRONT LAYER — diverse building types ──

    // Stepped/terraced buildings
    s += stepped(rng, 5, 68, 6, G);
    s += stepped(rng, 55, 66, 7, G);
    s += stepped(rng, 105, 67, 6, G);
    s += stepped(rng, 148, 68, 5, G);

    // Dome buildings
    s += dome(rng, 20, 70, 6, G);
    s += dome(rng, 78, 68, 8, G);
    s += dome(rng, 125, 70, 6, G);

    // Regular tall buildings (different heights for variety)
    var fronts = [
      [12,64,4,C.bldg4],[30,60,3,C.bldg5],[38,70,5,C.bldg4],
      [44,58,3,C.bldg5],[48,72,4,C.bldg3],[62,66,5,C.bldg4],
      [69,62,3,C.bldg5],[88,64,4,C.bldg4],[93,58,3,C.bldg5],
      [98,70,5,C.bldg4],[114,66,4,C.bldg4],[120,60,3,C.bldg5],
      [134,64,4,C.bldg4],[142,62,3,C.bldg5],[155,70,4,C.bldg4]
    ];
    for (i = 0; i < fronts.length; i++) {
      var f = fronts[i];
      s += bldg(f[0], f[1], f[2], G, f[3]);
      s += winGrid(rng, f[0], f[1]+2, f[2], G, 0.18);
      if (f[1] < 65 && rng() < 0.4) {
        s += rect((f[0]+1)*PX, (f[1]-1)*PX, (f[2]-2)*PX, PX, C.bldg6);
      }
    }

    // Neon signs on some buildings (mix red + cyan)
    s += neonSign(13, 72, 3, false);
    s += neonSign(63, 74, 4, true);
    s += neonSign(115, 74, 3, false);
    s += neonSign(143, 70, 2, true);

    // Smokestacks
    s += smokestack(17, 48, G);
    s += smokestack(42, 44, G);
    s += smokestack(90, 46, G);
    s += smokestack(137, 48, G);

    // Cranes
    s += crane(35, 38, G);
    s += crane(100, 36, G);
    s += crane(150, 40, G);

    // Water towers
    s += waterTower(25, 54, 70);
    s += waterTower(75, 52, 68);
    s += waterTower(112, 56, 72);

    // ── GROUND DETAIL ──
    s += rect(0, 98*PX, BW, 2*PX, C.bldg1);
    s += rect(0, 98*PX, BW, 1, C.edgeLine);
    for (i = 3; i < BC - 1; i += 4) {
      if (rng() < 0.35) {
        var t = rng();
        var dotColor = t < 0.5 ? "rgba(220,38,38,0.18)" : t < 0.8 ? "rgba(255,255,255,0.06)" : "rgba(26,138,138,0.12)";
        s += rect(i*PX+3, 97*PX+4, 2, 3, dotColor);
      }
    }

    return wrap(BW, BH, s);
  }

  // ══════════════════════════════════════════════════════════════
  // INJECT
  // ══════════════════════════════════════════════════════════════
  function inject() {
    var left = document.getElementById("heroPrevPanel");
    var right = document.getElementById("heroNextPanel");

    if (left && right) {
      [left, right].forEach(function (p) {
        var ph = p.querySelector(".px-ph-zone");
        if (ph) ph.style.display = "none";
      });
      var lW = document.createElement("div");
      lW.className = "px-pixel-city";
      lW.innerHTML = buildLeft();
      left.insertBefore(lW, left.firstChild);

      var rW = document.createElement("div");
      rW.className = "px-pixel-city";
      rW.innerHTML = buildRight();
      right.insertBefore(rW, right.firstChild);
    }

    var heroArea = document.querySelector(".px-hero-area.px-hero-bg");
    if (heroArea) {
      var phZones = heroArea.querySelectorAll(".px-ph-zone:not(.px-hero-area-size)");
      for (var i = 0; i < phZones.length; i++) phZones[i].style.display = "none";

      var bgW = document.createElement("div");
      bgW.className = "px-pixel-city-bg";
      bgW.innerHTML = buildHeroBg();
      heroArea.insertBefore(bgW, heroArea.firstChild);
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", inject);
  } else {
    inject();
  }

}());
