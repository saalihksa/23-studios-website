/**
 * Projeler / IndieSync admin: tek kaynak proje kimliği eşlemesi.
 * Sunucu + localStorage + p_5 / 5 sapmalarında seçili proje ve editör tutarlı kalsın.
 */
(function (win) {
  'use strict';

  function normStr(x) {
    return x == null ? '' : String(x).trim();
  }

  /**
   * @param {'p'|'i'} prefix — portfolio: p_, indiesync: i_
   */
  function idsForPrefix(prefix) {
    var letter = prefix === 'i' ? 'i' : 'p';
    var re = new RegExp('^' + letter + '[_-]?(\\d+)$', 'i');

    function looselyMatch(a, b) {
      if (a == null || b == null) return false;
      var sa = normStr(a);
      var sb = normStr(b);
      if (sa === sb) return true;
      function numPart(x) {
        var m = re.exec(x);
        if (m) return m[1];
        if (/^\d+$/.test(x)) return x;
        return null;
      }
      var na = numPart(sa);
      var nb = numPart(sb);
      return na !== null && nb !== null && na === nb;
    }

    function findById(projects, sid) {
      if (!projects || !projects.length) return null;
      if (sid === undefined || sid === null || sid === '') return null;
      var s = String(sid);
      var hit = projects.find(function (x) { return String(x.id) === s; });
      if (hit) return hit;
      return projects.find(function (x) { return looselyMatch(x.id, s); }) || null;
    }

    function canonicalizeSelectedId(projects, rawSel) {
      if (!projects || !projects.length) return null;
      if (rawSel === undefined || rawSel === null || rawSel === '') {
        return String(projects[0].id);
      }
      var p = findById(projects, rawSel);
      return p ? String(p.id) : String(projects[0].id);
    }

    function indexById(projects, sid) {
      var p = findById(projects, sid);
      if (!p) return -1;
      return projects.findIndex(function (x) { return String(x.id) === String(p.id); });
    }

    return {
      looselyMatch: looselyMatch,
      findById: findById,
      canonicalizeSelectedId: canonicalizeSelectedId,
      indexById: indexById
    };
  }

  win.PxPortfolioAdmin = { idsForPrefix: idsForPrefix };
})(window);
