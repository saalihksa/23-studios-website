<!doctype html>
<html class="no-js" lang="tr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Blog | 23 Studios Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" type="image/x-icon" href="../assets/img/logo/favicon.png">
  <link rel="stylesheet" href="../assets/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/font-awesome-pro.css">
  <link rel="stylesheet" href="../assets/css/spacing.css">
  <link rel="stylesheet" href="../assets/css/admin-panel.css">
  <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.7/quill.snow.css">
  <script src="../assets/js/admin-dropzone.js"></script>
  <script src="../assets/js/admin-lang.js"></script>
  <script src="../assets/js/admin-api.js"></script>

<style>
/* ═══════════════════════════════════════════════════════
   BLOG YÖNETİM PANELİ — Zengin UI/UX
═══════════════════════════════════════════════════════ */

/* Ana düzen */
.blog-layout {
  display: grid;
  grid-template-columns: 340px 1fr;
  gap: 18px;
  align-items: start;
}
@media (max-width: 1100px) { .blog-layout { grid-template-columns: 290px 1fr; } }
@media (max-width: 860px)  { .blog-layout { grid-template-columns: 1fr; } }

/* ── İstatistik Çubuğu ── */
.blog-stats-bar {
  display: flex;
  gap: 10px;
  margin-bottom: 10px;
  flex-wrap: wrap;
}
.blog-stat-chip {
  display: flex;
  align-items: center;
  gap: 6px;
  background: var(--adm-card2);
  border: 1px solid var(--adm-border);
  border-radius: 20px;
  padding: 4px 12px;
  font-size: 11.5px;
  color: var(--adm-muted);
  cursor: pointer;
  transition: all .14s;
  font-weight: 600;
  white-space: nowrap;
}
.blog-stat-chip i { font-size: 11px; }
.blog-stat-chip:hover { border-color: var(--adm-border2); color: var(--adm-text); }
.blog-stat-chip.is-active { background: var(--adm-accent-bg); border-color: rgba(230,57,70,.4); color: var(--adm-accent); }
.blog-stat-chip .chip-count {
  background: rgba(255,255,255,.08);
  border-radius: 10px;
  padding: 0 6px;
  font-size: 10px;
  min-width: 18px;
  text-align: center;
  display: inline-block;
}
.blog-stat-chip.is-active .chip-count { background: rgba(230,57,70,.2); }

/* ── Filtre Satırı ── */
.blog-filter-row {
  display: flex;
  gap: 8px;
  margin-bottom: 10px;
  flex-wrap: wrap;
  align-items: center;
}
.blog-filter-select {
  background: var(--adm-input-bg);
  border: 1px solid var(--adm-border);
  border-radius: 7px;
  color: var(--adm-text);
  font-size: 11.5px;
  padding: 5px 10px;
  outline: none;
  font-family: inherit;
  cursor: pointer;
  flex: 1;
  min-width: 100px;
}
.blog-filter-select:focus { border-color: var(--adm-accent); }

/* ── Yazı Listesi Görünüm Toggle ── */
.blog-view-toggle {
  display: flex;
  gap: 3px;
  margin-left: auto;
}
.blog-view-btn {
  width: 28px; height: 28px;
  border: 1px solid var(--adm-border);
  border-radius: 6px;
  background: transparent;
  color: var(--adm-muted);
  display: flex; align-items: center; justify-content: center;
  font-size: 11px;
  cursor: pointer;
  transition: all .12s;
}
.blog-view-btn.is-active { background: var(--adm-accent-bg); border-color: rgba(230,57,70,.4); color: var(--adm-accent); }

/* ── Yazı Kart (normal) ── */
.blog-post-card {
  display: flex;
  gap: 10px;
  padding: 10px 12px;
  background: var(--adm-card2);
  border: 1.5px solid var(--adm-border);
  border-radius: 10px;
  cursor: pointer;
  transition: border-color .15s, background .15s, box-shadow .15s;
  position: relative;
  overflow: hidden;
}
.blog-post-card + .blog-post-card { margin-top: 6px; }
.blog-post-card::before {
  content: '';
  position: absolute;
  left: 0; top: 0; bottom: 0;
  width: 3px;
  background: transparent;
  border-radius: 10px 0 0 10px;
  transition: background .15s;
}
.blog-post-card:hover { border-color: var(--adm-border2); background: #1e2030; box-shadow: 0 2px 12px rgba(0,0,0,.2); }
.blog-post-card:hover::before { background: var(--adm-border2); }
.blog-post-card.is-active { border-color: var(--adm-accent); background: var(--adm-accent-bg); }
.blog-post-card.is-active::before { background: var(--adm-accent); }
.blog-post-card.is-dragging { opacity: .4; border-style: dashed; }
.blog-post-card.is-drag-over { border-color: var(--adm-accent); box-shadow: 0 0 0 3px var(--adm-accent-bg); }
.blog-post-card.is-draft { opacity: .75; }
.blog-post-card.is-draft::before { background: #fbbf24; }
.blog-post-card.is-draft.is-active { border-color: rgba(251,191,36,.5); background: rgba(251,191,36,.07); }

/* Küçük resim */
.blog-card-thumb {
  width: 52px; height: 52px;
  border-radius: 7px;
  object-fit: cover;
  flex-shrink: 0;
  background: var(--adm-input-bg);
  display: flex; align-items: center; justify-content: center;
  color: var(--adm-faint);
  font-size: 16px;
  overflow: hidden;
}
.blog-card-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }

/* Compact modda thumb */
.blog-list-compact .blog-card-thumb { width: 36px; height: 36px; border-radius: 5px; font-size: 13px; }
.blog-list-compact .blog-post-card { padding: 7px 10px; gap: 8px; }
.blog-list-compact .blog-card-title { font-size: 11.5px; -webkit-line-clamp: 1; margin-bottom: 2px; }
.blog-list-compact .blog-card-foot { gap: 4px; }
.blog-list-compact .blog-card-warn,
.blog-list-compact .blog-card-cat,
.blog-list-compact .blog-card-date { font-size: 9px; padding: 0 5px; }

.blog-card-body { flex: 1; min-width: 0; }
.blog-card-title {
  font-size: 12px;
  font-weight: 700;
  color: var(--adm-text);
  line-height: 1.35;
  margin-bottom: 5px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.blog-card-foot {
  display: flex;
  align-items: center;
  gap: 5px;
  flex-wrap: wrap;
}
.blog-card-cat {
  display: inline-block;
  background: var(--adm-accent-bg);
  border: 1px solid rgba(230,57,70,.25);
  color: var(--adm-accent);
  border-radius: 20px;
  padding: 1px 7px;
  font-size: 9.5px;
  font-weight: 700;
  white-space: nowrap;
}
.blog-card-date {
  font-size: 10px;
  color: var(--adm-muted);
  white-space: nowrap;
}
.blog-card-status {
  font-size: 9.5px;
  font-weight: 700;
  padding: 1px 6px;
  border-radius: 20px;
  white-space: nowrap;
}
.blog-card-status.is-draft {
  background: rgba(251,191,36,.12);
  color: #fbbf24;
  border: 1px solid rgba(251,191,36,.3);
}

/* Dil eksiklik uyarısı */
.blog-card-warn {
  display: inline-flex;
  align-items: center;
  gap: 2px;
  background: rgba(230,180,50,.15);
  border: 1px solid rgba(230,180,50,.4);
  color: #e6b432;
  border-radius: 20px;
  padding: 1px 6px;
  font-size: 9.5px;
  font-weight: 700;
  white-space: nowrap;
}
.blog-card-warn i { font-size: 8px; }

/* Silme butonu */
.blog-card-del {
  position: absolute;
  top: 7px; right: 7px;
  width: 20px; height: 20px;
  border-radius: 4px;
  background: transparent;
  border: none;
  color: rgba(230,57,70,.4);
  display: flex; align-items: center; justify-content: center;
  font-size: 10px;
  cursor: pointer;
  transition: color .12s, background .12s;
  opacity: 0;
}
.blog-post-card:hover .blog-card-del { opacity: 1; }
.blog-card-del:hover { color: #e63946; background: rgba(230,57,70,.12); }

/* Sürükle tutamacı */
.blog-drag-handle {
  color: var(--adm-faint);
  font-size: 11px;
  cursor: grab;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  margin-top: 2px;
}
.blog-drag-handle:active { cursor: grabbing; }

/* ── Dil Tamamlanma Paneli (editörde) ── */
.blog-lang-status-bar {
  display: flex;
  gap: 8px;
  align-items: center;
  flex-wrap: wrap;
}
.blog-lang-chip {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 700;
  border: 1px solid var(--adm-border);
  background: var(--adm-card2);
  color: var(--adm-muted);
  white-space: nowrap;
  cursor: default;
}
.blog-lang-chip i { font-size: 10px; }
.blog-lang-chip.is-done { background: rgba(34,197,94,.1); border-color: rgba(34,197,94,.35); color: #22c55e; }
.blog-lang-chip.is-missing { background: rgba(230,180,50,.12); border-color: rgba(230,180,50,.4); color: #e6b432; }
.blog-lang-chip.is-current { background: rgba(230,57,70,.1); border-color: rgba(230,57,70,.4); color: var(--adm-accent); }
.blog-lang-copy-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 5px 12px;
  border-radius: 7px;
  font-size: 11.5px;
  font-weight: 700;
  border: 1.5px solid rgba(99,179,237,.35);
  background: rgba(99,179,237,.08);
  color: #63b3ed;
  cursor: pointer;
  font-family: inherit;
  transition: all .14s;
  margin-left: auto;
}
.blog-lang-copy-btn:hover { background: rgba(99,179,237,.16); border-color: rgba(99,179,237,.55); }
.blog-lang-copy-btn i { font-size: 11px; }

/* ── Editör ── */
.blog-editor-wrap { display: flex; flex-direction: column; gap: 14px; }

.blog-title-input {
  width: 100%;
  background: transparent;
  border: none;
  border-bottom: 2px solid var(--adm-border2);
  color: var(--adm-text);
  font-size: 22px;
  font-weight: 800;
  line-height: 1.3;
  padding: 8px 2px 12px;
  outline: none;
  font-family: inherit;
  letter-spacing: -.02em;
  transition: border-color .15s;
}
.blog-title-input:focus { border-color: var(--adm-accent); }
.blog-title-input::placeholder { color: var(--adm-faint); }

.blog-meta-row {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr 1fr;
  gap: 10px;
}
@media (max-width: 700px) {
  .blog-meta-row { grid-template-columns: 1fr 1fr; }
  .blog-meta-field--date { grid-column: span 2; }
}
.blog-meta-field { display: flex; flex-direction: column; gap: 6px; }
.blog-meta-field .ap-label {
  font-size: 10.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .07em;
  color: var(--adm-muted);
}
.blog-meta-field .ap-input {
  border-radius: 8px;
  padding: 8px 12px;
  font-size: 13px;
}

/* Kapak görseli */
.blog-cover-dz-wrap { max-width: 420px; width: 100%; }

/* Kategoriler */
.blog-categories-wrap { max-width: 360px; }
.blog-categories-list { display: flex; flex-direction: column; gap: 3px; }
.blog-category-item { display: flex; align-items: center; gap: 6px; padding: 2px 0; }
.blog-category-item .ap-input {
  flex: 1; min-width: 0;
  padding: 6px 10px; font-size: 12px;
  line-height: 1.3; min-height: 32px; height: 32px;
  border-radius: 6px;
  background: var(--adm-card2);
  border: 1px solid var(--adm-border);
  color: var(--adm-text);
  transition: border-color .15s, background .15s;
}
.blog-category-item .ap-input:focus { border-color: var(--adm-accent); box-shadow: 0 0 0 2px var(--adm-accent-bg); }
.blog-category-item .ap-input::placeholder { color: var(--adm-faint); }
.blog-category-item-remove {
  width: 24px; height: 24px; flex-shrink: 0;
  border: none; border-radius: 5px;
  background: rgba(255,255,255,.04);
  color: var(--adm-muted);
  cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  font-size: 10px;
  transition: color .15s, background .15s;
}
.blog-category-item-remove:hover { background: rgba(230,57,70,.2); color: #e63946; }
.blog-category-add-btn { margin-top: 6px !important; padding: 5px 10px !important; font-size: 11px !important; }

/* Excerpt */
.blog-excerpt-wrap { position: relative; }
.blog-excerpt-counter {
  position: absolute; bottom: 10px; right: 12px;
  font-size: 10.5px; color: var(--adm-faint); pointer-events: none;
}
.blog-excerpt-counter.is-warn { color: #f59e0b; }
.blog-excerpt-counter.is-over { color: #e63946; }

/* Quill dark */
.blog-quill-wrap {
  border-radius: var(--adm-radius);
  overflow: hidden;
  border: 1.5px solid var(--adm-border2);
  transition: border-color .15s, box-shadow .15s;
}
.blog-quill-wrap:focus-within { border-color: var(--adm-accent); box-shadow: 0 0 0 3px var(--adm-accent-bg); }
.ql-toolbar.ql-snow {
  background: var(--adm-card) !important; border: none !important;
  border-bottom: 1px solid var(--adm-border2) !important;
  padding: 10px 12px !important;
  display: flex; flex-wrap: wrap; gap: 2px;
}
.ql-toolbar.ql-snow .ql-formats { display: flex; align-items: center; margin-right: 8px !important; }
.ql-toolbar.ql-snow button,
.ql-toolbar.ql-snow .ql-picker-label {
  color: var(--adm-muted) !important; padding: 5px 7px !important;
  border-radius: 6px !important; transition: background .12s, color .12s !important;
  height: 28px !important; display: flex !important; align-items: center !important; justify-content: center !important;
}
.ql-toolbar.ql-snow button:hover,
.ql-toolbar.ql-snow .ql-picker-label:hover { background: var(--adm-card2) !important; color: var(--adm-text) !important; }
.ql-toolbar.ql-snow button.ql-active,
.ql-toolbar.ql-snow .ql-picker-label.ql-active { background: var(--adm-accent-bg) !important; color: var(--adm-accent) !important; }
.ql-toolbar.ql-snow .ql-stroke { stroke: currentColor !important; }
.ql-toolbar.ql-snow .ql-fill  { fill:   currentColor !important; }
.ql-toolbar.ql-snow .ql-picker-options {
  background: var(--adm-card) !important; border: 1px solid var(--adm-border2) !important;
  border-radius: var(--adm-radius-sm) !important; box-shadow: 0 8px 24px rgba(0,0,0,.35) !important;
}
.ql-toolbar.ql-snow .ql-picker-item { color: var(--adm-text) !important; }
.ql-toolbar.ql-snow .ql-picker-item:hover { color: var(--adm-accent) !important; background: var(--adm-accent-bg) !important; }
.ql-toolbar.ql-snow .ql-separator { background: var(--adm-border2) !important; width: 1px !important; height: 18px !important; margin: 0 4px !important; }
.ql-container.ql-snow { background: var(--adm-input-bg) !important; border: none !important; font-family: inherit !important; font-size: 14px !important; }
.ql-editor { color: var(--adm-text) !important; min-height: 360px !important; padding: 18px 20px !important; line-height: 1.75 !important; }
.ql-editor.ql-blank::before { color: var(--adm-faint) !important; font-style: normal !important; font-size: 14px !important; }
.ql-editor h1,.ql-editor h2,.ql-editor h3,.ql-editor h4 { color: var(--adm-text) !important; font-weight: 700; }
.ql-editor h1 { font-size: 2em; margin: .5em 0; }
.ql-editor h2 { font-size: 1.5em; margin: .4em 0; }
.ql-editor h3 { font-size: 1.2em; margin: .35em 0; }
.ql-editor h4 { font-size: 1.05em; margin: .3em 0; }
.ql-editor img { max-width: 100%; height: auto; border-radius: 8px; display: block; margin: 12px 0; }
.ql-editor blockquote { border-left: 3px solid var(--adm-accent) !important; color: var(--adm-muted) !important; padding-left: 14px !important; margin: 12px 0 !important; font-style: italic; }
.ql-editor pre { background: var(--adm-card) !important; color: #6ee07a !important; border-radius: 7px !important; padding: 12px 14px !important; font-size: 12.5px !important; }
.ql-editor a { color: var(--adm-accent) !important; }
.ql-editor ul li, .ql-editor ol li { color: var(--adm-text) !important; }
.ql-editor ul li::before { color: var(--adm-accent) !important; }
.ql-snow .ql-tooltip { background: var(--adm-card) !important; border: 1px solid var(--adm-border2) !important; color: var(--adm-text) !important; border-radius: var(--adm-radius-sm) !important; box-shadow: 0 8px 24px rgba(0,0,0,.35) !important; }
.ql-snow .ql-tooltip input[type="text"] { background: var(--adm-input-bg) !important; border: 1px solid var(--adm-border2) !important; color: var(--adm-text) !important; border-radius: 5px !important; padding: 4px 8px !important; }
.ql-snow .ql-tooltip a.ql-action,
.ql-snow .ql-tooltip a.ql-remove { color: var(--adm-accent) !important; }

/* Content kart */
.blog-content-card {
  background: var(--adm-card); border: 1.5px solid var(--adm-border2);
  border-radius: var(--adm-radius); overflow: hidden;
  transition: border-color .15s, box-shadow .15s;
}
.blog-content-card:focus-within { border-color: var(--adm-accent); box-shadow: 0 0 0 3px var(--adm-accent-bg); }
.blog-content-header {
  display: flex; align-items: center; justify-content: space-between;
  flex-wrap: wrap; gap: 10px;
  padding: 12px 16px;
  background: linear-gradient(180deg,rgba(255,255,255,.03) 0%,transparent 100%);
  border-bottom: 1px solid var(--adm-border2);
}
.blog-content-header-left { display: flex; align-items: center; gap: 8px; }
.blog-content-header-left i { color: var(--adm-accent); font-size: 14px; }
.blog-content-stats { display: flex; align-items: center; gap: 14px; font-size: 11px; color: var(--adm-muted); }
.blog-content-stats span { white-space: nowrap; }
.blog-content-tips {
  margin-top: 10px; padding: 10px 14px;
  background: rgba(255,255,255,.03);
  border-radius: var(--adm-radius-sm);
  border: 1px solid var(--adm-border);
}
.blog-content-tips summary {
  font-size: 11px; color: var(--adm-muted); cursor: pointer;
  list-style: none; display: flex; align-items: center; gap: 6px; user-select: none;
}
.blog-content-tips summary::-webkit-details-marker { display: none; }
.blog-content-tips summary::before {
  content: ''; width: 0; height: 0;
  border-left: 4px solid transparent; border-right: 4px solid transparent;
  border-top: 5px solid var(--adm-muted); transition: transform .2s;
}
.blog-content-tips[open] summary::before { transform: rotate(-90deg); }
.blog-content-tips ul { margin: 8px 0 0 20px; padding: 0; font-size: 11px; color: var(--adm-faint); line-height: 1.7; }
.blog-content-tips li { margin: 3px 0; }
.blog-content-tips kbd { background: var(--adm-card2); border: 1px solid var(--adm-border2); border-radius: 4px; padding: 1px 5px; font-size: 10px; font-family: inherit; }

/* Label */
.blog-editor-label {
  font-size: 11px; font-weight: 700; color: var(--adm-muted);
  text-transform: uppercase; letter-spacing: .07em;
  margin-bottom: 7px; display: flex; align-items: center; justify-content: space-between;
}
.blog-editor-label span { font-weight: 400; color: var(--adm-faint); text-transform: none; letter-spacing: 0; }

/* Tag pills */
.blog-tags-wrap {
  display: flex; flex-wrap: wrap; gap: 6px;
  background: var(--adm-input-bg); border: 1.5px solid var(--adm-border);
  border-radius: var(--adm-radius-sm); padding: 8px 10px; min-height: 42px;
  cursor: text; transition: border-color .15s;
}
.blog-tags-wrap:focus-within { border-color: var(--adm-accent); box-shadow: 0 0 0 3px var(--adm-accent-bg); }
.blog-tag-pill {
  display: inline-flex; align-items: center; gap: 5px;
  background: var(--adm-card2); border: 1px solid var(--adm-border2);
  border-radius: 20px; padding: 2px 9px 2px 10px;
  font-size: 11.5px; color: var(--adm-text); white-space: nowrap;
}
.blog-tag-remove { background: transparent; border: none; color: var(--adm-muted); cursor: pointer; font-size: 10px; padding: 0; line-height: 1; display: flex; align-items: center; }
.blog-tag-remove:hover { color: #e63946; }
.blog-tag-input-hidden { border: none; background: transparent; outline: none; font-size: 12.5px; color: var(--adm-text); font-family: inherit; min-width: 100px; flex: 1; }
.blog-tag-input-hidden::placeholder { color: var(--adm-faint); }

/* Durum */
.blog-status-wrap { display: flex; gap: 8px; align-items: center; }
.blog-status-btn {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 6px 12px; border-radius: 7px;
  font-size: 11.5px; font-weight: 600;
  cursor: pointer; border: 1.5px solid var(--adm-border2);
  background: transparent; color: var(--adm-muted);
  transition: all .14s; font-family: inherit;
}
.blog-status-btn.is-active[data-status="published"] { background: rgba(34,197,94,.12); border-color: rgba(34,197,94,.4); color: #22c55e; }
.blog-status-btn.is-active[data-status="draft"] { background: rgba(251,191,36,.1); border-color: rgba(251,191,36,.35); color: #fbbf24; }
.blog-status-btn:hover:not(.is-active) { background: var(--adm-card2); border-color: var(--adm-border2); color: var(--adm-text); }

/* Editör alt çubuğu */
.blog-editor-footer {
  display: flex; align-items: center; justify-content: space-between; gap: 12px;
  padding-top: 14px; border-top: 1px solid var(--adm-border); margin-top: 4px; flex-wrap: wrap;
}

/* SEO önizleme */
.blog-seo-preview { background: var(--adm-card2); border: 1px solid var(--adm-border); border-radius: var(--adm-radius-sm); padding: 14px 16px; margin-top: 10px; }
.blog-seo-url { font-size: 11px; color: #4ade80; margin-bottom: 3px; }
.blog-seo-title { font-size: 14px; font-weight: 700; color: #93c5fd; margin-bottom: 3px; cursor: pointer; }
.blog-seo-desc-prev { font-size: 12px; color: var(--adm-muted); line-height: 1.5; }

/* Yazı sayısı badge */
.blog-count-badge {
  background: var(--adm-card2); border: 1px solid var(--adm-border);
  border-radius: 20px; padding: 2px 9px; font-size: 10.5px;
  color: var(--adm-muted); font-weight: 600; margin-left: 6px;
}

/* Excerpt textarea */
.blog-excerpt-area {
  width: 100%; background: var(--adm-input-bg); border: 1.5px solid var(--adm-border);
  border-radius: var(--adm-radius-sm); color: var(--adm-text); font-size: 13.5px;
  padding: 10px 13px; outline: none; font-family: inherit; line-height: 1.6;
  resize: none; transition: border-color .15s, box-shadow .15s; min-height: 90px;
}
.blog-excerpt-area:focus { border-color: var(--adm-accent); box-shadow: 0 0 0 3px var(--adm-accent-bg); }
.blog-excerpt-area::placeholder { color: var(--adm-faint); }

/* Kopyala modal/overlay */
.blog-copy-modal {
  position: fixed; inset: 0; z-index: 9999;
  background: rgba(0,0,0,.6); backdrop-filter: blur(6px);
  display: flex; align-items: center; justify-content: center;
  opacity: 0; pointer-events: none; transition: opacity .2s;
}
.blog-copy-modal.is-open { opacity: 1; pointer-events: all; }
.blog-copy-modal-box {
  background: var(--adm-card); border: 1.5px solid var(--adm-border2);
  border-radius: 16px; padding: 28px 32px;
  max-width: 460px; width: 90%; box-shadow: 0 24px 64px rgba(0,0,0,.5);
  transform: scale(.95); transition: transform .2s;
}
.blog-copy-modal.is-open .blog-copy-modal-box { transform: scale(1); }
.blog-copy-modal-title { font-size: 16px; font-weight: 800; color: var(--adm-text); margin-bottom: 6px; }
.blog-copy-modal-sub { font-size: 12px; color: var(--adm-muted); margin-bottom: 20px; line-height: 1.5; }
.blog-copy-lang-options { display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px; }
.blog-copy-lang-option {
  display: flex; align-items: center; gap: 10px;
  padding: 10px 14px;
  background: var(--adm-card2); border: 1.5px solid var(--adm-border);
  border-radius: 10px; cursor: pointer; transition: all .14s;
}
.blog-copy-lang-option:hover { border-color: var(--adm-border2); background: #1e2030; }
.blog-copy-lang-option.is-checked { border-color: rgba(99,179,237,.45); background: rgba(99,179,237,.08); }
.blog-copy-lang-option input[type="checkbox"] { accent-color: #63b3ed; width: 15px; height: 15px; cursor: pointer; }
.blog-copy-lang-flag { font-size: 18px; }
.blog-copy-lang-name { font-size: 13px; font-weight: 700; color: var(--adm-text); flex: 1; }
.blog-copy-lang-status { font-size: 11px; }
.blog-copy-lang-status.has-content { color: #f59e0b; }
.blog-copy-lang-status.no-content { color: var(--adm-muted); }
.blog-copy-modal-actions { display: flex; gap: 8px; justify-content: flex-end; }

/* Progress çubuğu kopyala için */
.blog-copy-progress {
  height: 3px; background: var(--adm-border); border-radius: 3px;
  margin-bottom: 16px; overflow: hidden; display: none;
}
.blog-copy-progress-bar {
  height: 100%; background: #63b3ed; border-radius: 3px;
  width: 0%; transition: width .3s;
}
</style>
</head>
<body class="px-admin-body">

<div class="px-admin-layout">

  <!-- ─── Sidebar ──────────────────────────────────────────── -->
  <aside class="px-admin-sidebar">
    <div class="px-admin-brand">
      <a href="index" class="px-admin-brand-link">
        <img src="../assets/img/logo/logo-orange.png" alt="23 Studios" class="px-admin-logo-img">
      </a>
    </div>
    <nav class="px-admin-nav">
      <h6 class="px-admin-nav-title">İçerik Yönetimi</h6>
      <ul>
        <li><a href="index"><i class="fa-light fa-grid-2"></i> Genel Bakış</a></li>
        <li><a href="home"><i class="fa-light fa-house"></i> Anasayfa</a></li>
        <li><a href="about"><i class="fa-light fa-circle-info"></i> Hakkımızda</a></li>
        <li><a href="projects"><i class="fa-light fa-folder-open"></i> Projeler</a></li>
        <li><a href="indiesync"><i class="fa-light fa-gamepad"></i> IndieSync</a></li>
        <li><a href="blog" class="active"><i class="fa-light fa-newspaper"></i> Blog</a></li>
        <li><a href="services"><i class="fa-light fa-sparkles"></i> Hizmetler</a></li>
        <li><a href="team"><i class="fa-light fa-users"></i> Ekip</a></li>
        <li><a href="contact"><i class="fa-light fa-envelope"></i> İletişim</a></li>
      </ul>
      <h6 class="px-admin-nav-title mt-30">Genel Ayarlar</h6>
      <ul>
        <li><a href="navigation"><i class="fa-light fa-bars"></i> Navbar</a></li>
        <li><a href="footer"><i class="fa-light fa-border-bottom"></i> Footer</a></li>
        <li><a href="seo"><i class="fa-light fa-magnifying-glass-chart"></i> SEO / Meta</a></li>
      </ul>
    </nav>
  </aside>

  <!-- ─── Ana İçerik ──────────────────────────────────────── -->
  <main class="px-admin-main">

    <header class="px-admin-topbar">
      <div class="px-admin-topbar-left">
        <h1 class="px-admin-page-title">Blog</h1>
        <p class="px-admin-page-subtitle">Yazıları düzenle, yeni içerik ekle, tüm dillere kopyala.</p>
      </div>
      <div class="px-admin-topbar-right" style="display:flex;align-items:center;gap:10px;">
        <a href="../blog" target="_blank" class="ap-preview-link">
          <i class="fa-light fa-arrow-up-right-from-square"></i> Önizleme
        </a>
        <button class="px-admin-user-btn" type="button">
          <span class="px-admin-user-avatar">23</span>
          <span class="px-admin-user-name">Admin</span>
        </button>
      </div>
    </header>

    <section class="px-admin-section">

      <!-- ── Dil Seçici ── -->
      <div id="adm-lang-bar" class="adm-lang-bar">
        <span class="adm-lang-bar-label"><i class="fa-light fa-language"></i> Dil / Language</span>
        <button type="button" class="adm-lang-btn" data-lang="tr">TR — Türkçe</button>
        <button type="button" class="adm-lang-btn" data-lang="en">EN — English</button>
        <button type="button" class="adm-lang-btn" data-lang="ar">AR — العربية</button>
      </div>

      <!-- ── Sayfa Ayarları ── -->
      <div class="ap-card" style="margin-bottom:18px;">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-sliders" style="color:var(--adm-accent);margin-right:7px;"></i>Sayfa Ayarları</h3>
            <p>Blog listesi sayfasının genel ayarları</p>
          </div>
          <button type="button" class="ap-btn ap-btn-primary ap-btn-sm" id="blog-save-page-btn">
            <i class="fa-light fa-floppy-disk"></i> Kaydet
          </button>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <div class="ap-field">
            <label class="ap-label">Hero Başlığı <span class="ap-hint">kırmızı kısım hariç</span></label>
            <input type="text" class="ap-input" id="blog-hero-title" placeholder="Insights & Industry">
          </div>
          <div class="ap-field">
            <label class="ap-label">Hero Vurgulu Kelime <span class="ap-hint">kırmızı renkte görünür</span></label>
            <input type="text" class="ap-input" id="blog-hero-highlight" placeholder="News">
          </div>
          <div class="ap-field">
            <label class="ap-label">Arama Placeholder</label>
            <input type="text" class="ap-input" id="blog-search-placeholder" placeholder="Search...">
          </div>
          <div class="ap-field">
            <label class="ap-label">Sayfa Başına Yazı</label>
            <input type="number" class="ap-input" id="blog-per-page" min="1" max="50" value="6">
          </div>
          <div class="ap-field blog-categories-wrap" style="grid-column: span 2;">
            <label class="ap-label">Kategoriler</label>
            <p class="ap-hint" style="margin-bottom:6px;">Her satıra bir kategori.</p>
            <div id="blog-categories-list" class="blog-categories-list"></div>
            <button type="button" class="ap-btn ap-btn-ghost ap-btn-sm blog-category-add-btn" id="blog-category-add-btn">
              <i class="fa-light fa-plus"></i> Kategori Ekle
            </button>
          </div>
          <!-- Metin Etiketleri -->
          <div style="grid-column:span 2;border-top:1px solid var(--adm-border);padding-top:14px;margin-top:4px;">
            <div class="ap-section-label" style="margin-bottom:12px;"><i class="fa-light fa-language" style="color:var(--adm-accent);margin-right:6px;"></i>Metin Etiketleri <span class="ap-hint" style="margin-left:6px;">Blog liste & detay sayfasında görünen metinler</span></div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
              <div class="ap-field"><label class="ap-label">"Tümü" buton metni</label><input type="text" class="ap-input" id="blog-lbl-allLabel" placeholder="All"></div>
              <div class="ap-field"><label class="ap-label">Sonuç bulunamadı metni</label><input type="text" class="ap-input" id="blog-lbl-noResultsText" placeholder="No posts found."></div>
              <div class="ap-field"><label class="ap-label">Sidebar Yazar Adı</label><input type="text" class="ap-input" id="blog-lbl-sidebarAuthorName" placeholder="23 Studios"></div>
              <div class="ap-field"><label class="ap-label">Sidebar Yazar Unvanı</label><input type="text" class="ap-input" id="blog-lbl-sidebarAuthorRole" placeholder="Game localization studio"></div>
              <div class="ap-field ap-span-2"><label class="ap-label">Sidebar Yazar Biyografisi</label><input type="text" class="ap-input" id="blog-lbl-sidebarAuthorBio" placeholder="Making games speak Turkish"></div>
              <div class="ap-field"><label class="ap-label">"Tüm Yazılar" buton metni</label><input type="text" class="ap-input" id="blog-lbl-allPostsLabel" placeholder="All Posts"></div>
              <div class="ap-field"><label class="ap-label">Kategoriler başlığı</label><input type="text" class="ap-input" id="blog-lbl-categoryTitle" placeholder="Category"></div>
              <div class="ap-field"><label class="ap-label">Son Yazılar başlığı</label><input type="text" class="ap-input" id="blog-lbl-latestPostsTitle" placeholder="Latest Posts"></div>
              <div class="ap-field"><label class="ap-label">Etiketler başlığı</label><input type="text" class="ap-input" id="blog-lbl-tagsTitle" placeholder="Tags"></div>
              <div class="ap-field"><label class="ap-label">İlgili Yazılar başlığı</label><input type="text" class="ap-input" id="blog-lbl-relatedTitle" placeholder="Related Posts"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- ── İki Sütun: Liste + Editör ── -->
      <div class="blog-layout">

        <!-- ─── Sol: Yazı Listesi ─── -->
        <div>
          <div class="ap-card">
            <div class="ap-card-head">
              <div class="ap-card-head-info">
                <h3>
                  <i class="fa-light fa-newspaper" style="color:var(--adm-accent);margin-right:7px;"></i>
                  Yazılar <span class="blog-count-badge" id="blog-count">0</span>
                </h3>
                <p id="blog-list-subtitle">Sürükle ile sırala</p>
              </div>
              <button type="button" class="ap-btn ap-btn-primary ap-btn-sm" id="blog-add-btn">
                <i class="fa-light fa-plus"></i> Yeni Yazı
              </button>
            </div>

            <!-- İstatistik chip'leri -->
            <div class="blog-stats-bar" id="blog-stats-bar">
              <button class="blog-stat-chip is-active" data-filter="all">
                <i class="fa-light fa-list"></i> Tümü <span class="chip-count" id="chip-all">0</span>
              </button>
              <button class="blog-stat-chip" data-filter="published">
                <i class="fa-light fa-circle-check"></i> Yayında <span class="chip-count" id="chip-published">0</span>
              </button>
              <button class="blog-stat-chip" data-filter="draft">
                <i class="fa-light fa-circle-dashed"></i> Taslak <span class="chip-count" id="chip-draft">0</span>
              </button>
              <button class="blog-stat-chip" data-filter="missing">
                <i class="fa-light fa-triangle-exclamation"></i> Eksik Dil <span class="chip-count" id="chip-missing">0</span>
              </button>
            </div>

            <!-- Filtre satırı -->
            <div class="blog-filter-row">
              <div style="position:relative;flex:1;">
                <i class="fa-light fa-magnifying-glass" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--adm-muted);font-size:11px;pointer-events:none;"></i>
                <input type="search" class="ap-input" id="blog-search" placeholder="Yazılarda ara..." style="padding-left:30px;font-size:12px;padding-top:6px;padding-bottom:6px;">
              </div>
              <select class="blog-filter-select" id="blog-cat-filter">
                <option value="">Tüm kategoriler</option>
              </select>
              <div class="blog-view-toggle">
                <button class="blog-view-btn is-active" id="view-normal" title="Normal görünüm"><i class="fa-light fa-list-ul"></i></button>
                <button class="blog-view-btn" id="view-compact" title="Kompakt görünüm"><i class="fa-light fa-bars"></i></button>
              </div>
            </div>

            <div id="blog-list"></div>
          </div>
        </div>

        <!-- ─── Sağ: Editör ─── -->
        <div id="blog-editor-col">

          <!-- Boş durum -->
          <div class="ap-card" id="blog-editor-empty-card">
            <div class="ap-editor-empty" style="min-height:400px;">
              <i class="fa-light fa-pen-nib"></i>
              <span>Sol listeden bir yazı seç<br>veya <strong>Yeni Yazı</strong> butonuna tıkla.</span>
            </div>
          </div>

          <!-- Editör -->
          <div id="blog-editor-main" style="display:none;" class="blog-editor-wrap">

            <!-- Üst bar: durum + kaydet -->
            <div class="ap-card" style="padding:14px 18px;">
              <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                <div class="blog-status-wrap">
                  <button type="button" class="blog-status-btn is-active" data-status="published" id="blog-status-published">
                    <i class="fa-light fa-circle-check"></i> Yayında
                  </button>
                  <button type="button" class="blog-status-btn" data-status="draft" id="blog-status-draft">
                    <i class="fa-light fa-circle-dashed"></i> Taslak
                  </button>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                  <a href="#" class="ap-btn ap-btn-ghost ap-btn-sm" id="blog-open-link" target="_blank" rel="noopener">
                    <i class="fa-light fa-arrow-up-right-from-square"></i> Sayfada Aç
                  </a>
                  <button type="button" class="ap-btn ap-btn-danger ap-btn-sm" id="blog-delete-btn">
                    <i class="fa-light fa-trash"></i> Sil
                  </button>
                  <button type="button" class="ap-btn ap-btn-primary ap-btn-sm" id="blog-post-save-btn">
                    <i class="fa-light fa-floppy-disk"></i> Kaydet
                  </button>
                </div>
              </div>
            </div>

            <!-- Dil Tamamlama Paneli -->
            <div class="ap-card" id="blog-lang-panel" style="padding:14px 18px;">
              <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:10px;">
                <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--adm-muted);">
                  <i class="fa-light fa-language" style="margin-right:5px;color:var(--adm-accent);"></i>Dil Tamamlanma
                </span>
                <button type="button" class="blog-lang-copy-btn" id="blog-copy-to-langs-btn">
                  <i class="fa-light fa-copy"></i> Tüm Dillere Kopyala
                </button>
              </div>
              <div class="blog-lang-status-bar" id="blog-lang-status-bar">
                <!-- JS tarafından doldurulur -->
              </div>
              <p style="font-size:11px;color:var(--adm-faint);margin-top:8px;margin-bottom:0;">
                <i class="fa-light fa-circle-info" style="margin-right:3px;"></i>
                Yeşil = bu yazı o dilde mevcut · Sarı = eksik · Kırmızı = şu an düzenlenen dil
              </p>
            </div>

            <!-- Başlık + Meta -->
            <div class="ap-card">
              <input type="text" class="blog-title-input" id="bf-title" placeholder="Yazı başlığını buraya girin...">
              <div class="blog-meta-row" style="margin-top:14px;">
                <div class="blog-meta-field">
                  <label class="ap-label">Kategori</label>
                  <select class="ap-select" id="bf-category">
                    <option value="">— Kategori seç —</option>
                  </select>
                </div>
                <div class="blog-meta-field">
                  <label class="ap-label">Yazar</label>
                  <input type="text" class="ap-input" id="bf-author" placeholder="23 Studios">
                </div>
                <div class="blog-meta-field">
                  <label class="ap-label">Okuma Süresi</label>
                  <input type="text" class="ap-input" id="bf-read-time" placeholder="5 min read">
                </div>
                <div class="blog-meta-field blog-meta-field--date">
                  <label class="ap-label">Yayın Tarihi</label>
                  <input type="date" class="ap-input" id="bf-date">
                </div>
              </div>
            </div>

            <!-- Kapak Görseli -->
            <div class="ap-card">
              <div class="blog-editor-label">
                <span style="color:var(--adm-muted);font-weight:700;text-transform:uppercase;font-size:11px;letter-spacing:.07em;">
                  <i class="fa-light fa-image" style="margin-right:5px;color:var(--adm-accent);"></i>Kapak Görseli
                </span>
                <span>1200×800px · JPG/PNG/WebP</span>
              </div>
              <div class="blog-cover-dz-wrap">
                <div class="ap-dz ap-dz-landscape" id="bf-image-dz" data-dims="1200×800px · JPG/PNG/WebP"></div>
              </div>
            </div>

            <!-- Kısa Özet -->
            <div class="ap-card">
              <div class="blog-editor-label" style="margin-bottom:8px;">
                <span style="color:var(--adm-muted);font-weight:700;text-transform:uppercase;font-size:11px;letter-spacing:.07em;">
                  <i class="fa-light fa-align-left" style="margin-right:5px;color:var(--adm-accent);"></i>Kısa Özet
                </span>
                <span id="excerpt-counter">0 / 180 karakter</span>
              </div>
              <div class="blog-excerpt-wrap">
                <textarea class="blog-excerpt-area" id="bf-excerpt" placeholder="Blog kartında gösterilecek kısa tanıtım metni..." rows="3" maxlength="220"></textarea>
              </div>
              <p style="font-size:11px;color:var(--adm-faint);margin-top:6px;"><i class="fa-light fa-circle-info" style="margin-right:4px;"></i>Blog listesindeki kart önizlemesinde görünür. 160 karakter önerilir.</p>
            </div>

            <!-- İçerik -->
            <div class="ap-card blog-content-card">
              <div class="blog-content-header">
                <div class="blog-content-header-left">
                  <i class="fa-light fa-pen-nib"></i>
                  <span style="font-weight:700;font-size:12px;color:var(--adm-text);text-transform:uppercase;letter-spacing:.06em;">İçerik</span>
                </div>
                <div class="blog-content-stats" id="content-stats">
                  <span id="content-word-count">0 kelime</span>
                  <span id="content-char-count">0 karakter</span>
                </div>
              </div>
              <div class="blog-quill-wrap">
                <div id="blog-quill-editor"></div>
              </div>
              <div style="padding:10px 16px 14px;">
                <p style="font-size:11px;color:var(--adm-faint);margin:0 0 8px 0;"><i class="fa-light fa-circle-info" style="margin-right:4px;"></i>Blog detay sayfasında gösterilir. Görsel, video, başlık, liste ve alıntı ekleyebilirsin.</p>
                <details class="blog-content-tips">
                  <summary>Formatlama ipuçları ve kısayollar</summary>
                  <ul>
                    <li><kbd>Ctrl+B</kbd> Kalın · <kbd>Ctrl+I</kbd> İtalik · <kbd>Ctrl+U</kbd> Altı çizili</li>
                    <li><kbd>Ctrl+K</kbd> Bağlantı ekle · <kbd>Ctrl+Z</kbd> Geri al · <kbd>Ctrl+S</kbd> Kaydet</li>
                    <li>Görsel: Araç çubuğundan ekle veya URL yapıştır</li>
                    <li>Video: YouTube / Vimeo linki yapıştır</li>
                  </ul>
                </details>
              </div>
              <input type="file" accept="image/*" id="blog-content-image-input" style="display:none;">
            </div>

            <!-- Etiketler -->
            <div class="ap-card">
              <div class="blog-editor-label" style="margin-bottom:10px;">
                <span style="color:var(--adm-muted);font-weight:700;text-transform:uppercase;font-size:11px;letter-spacing:.07em;">
                  <i class="fa-light fa-tags" style="margin-right:5px;color:var(--adm-accent);"></i>Etiketler
                </span>
                <span>Enter veya virgül ile ekle</span>
              </div>
              <div class="blog-tags-wrap" id="bf-tags-wrap">
                <input type="text" class="blog-tag-input-hidden" id="bf-tag-input" placeholder="Etiket ekle...">
              </div>
            </div>

            <!-- SEO -->
            <div class="ap-card">
              <div class="blog-editor-label" style="margin-bottom:12px;">
                <span style="color:var(--adm-muted);font-weight:700;text-transform:uppercase;font-size:11px;letter-spacing:.07em;">
                  <i class="fa-light fa-magnifying-glass-chart" style="margin-right:5px;color:var(--adm-accent);"></i>SEO & Meta
                </span>
              </div>
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div class="ap-field">
                  <label class="ap-label">URL Slug</label>
                  <div style="display:flex;align-items:center;background:var(--adm-input-bg);border:1.5px solid var(--adm-border);border-radius:var(--adm-radius-sm);overflow:hidden;" title="İngilizce başlıktan otomatik oluşur — tüm dillerde aynı URL">
                    <span style="padding:9px 10px;font-size:11.5px;color:var(--adm-faint);border-right:1px solid var(--adm-border);white-space:nowrap;">blog/</span>
                    <input type="text" class="ap-input" id="bf-slug" readonly style="border:none;background:rgba(255,255,255,.05);border-radius:0;cursor:default;color:#aaa;" placeholder="post-title-in-english">
                  </div>
                </div>
                <div class="ap-field">
                  <label class="ap-label">SEO Açıklaması <span style="color:var(--adm-faint);font-weight:400;text-transform:none;" id="seo-desc-counter">(0/160)</span></label>
                  <textarea class="ap-textarea" id="bf-seo-desc" rows="2" placeholder="Arama motorları için açıklama..." maxlength="160"></textarea>
                </div>
              </div>
              <div class="blog-seo-preview">
                <div class="blog-seo-url" id="seo-prev-url">23studios.org › blog › ...</div>
                <div class="blog-seo-title" id="seo-prev-title">Yazı başlığı burada görünecek</div>
                <div class="blog-seo-desc-prev" id="seo-prev-desc">SEO açıklaması burada görünecek...</div>
              </div>
            </div>

            <!-- Alt çubuk -->
            <div class="ap-card">
              <div class="blog-editor-footer">
                <div style="font-size:12px;color:var(--adm-muted);" id="blog-last-saved">
                  <i class="fa-light fa-clock" style="margin-right:5px;"></i>Henüz kaydedilmedi
                </div>
                <div style="display:flex;gap:8px;">
                  <button type="button" class="ap-btn ap-btn-danger ap-btn-sm" id="blog-delete-btn-2">
                    <i class="fa-light fa-trash"></i> Sil
                  </button>
                  <button type="button" class="ap-btn ap-btn-ghost ap-btn-sm" id="blog-duplicate-btn">
                    <i class="fa-light fa-copy"></i> Çoğalt
                  </button>
                  <button type="button" class="ap-btn ap-btn-primary" id="blog-save-post-btn">
                    <i class="fa-light fa-floppy-disk"></i> Yazıyı Kaydet
                  </button>
                </div>
              </div>
            </div>

          </div><!-- /blog-editor-main -->
        </div>
      </div><!-- /blog-layout -->

    </section>
  </main>
</div>

<!-- Toast -->
<div class="ap-toast" id="blog-toast">
  <i class="fa-light fa-check"></i>
  <span>Kaydedildi</span>
</div>

<!-- Tüm Dillere Kopyala Modal -->
<div class="blog-copy-modal" id="blog-copy-modal">
  <div class="blog-copy-modal-box">
    <div class="blog-copy-modal-title"><i class="fa-light fa-copy" style="color:#63b3ed;margin-right:8px;"></i>Tüm Dillere Kopyala</div>
    <p class="blog-copy-modal-sub">Seçili yazıyı hangi dillere kopyalamak istiyorsunuz? <strong>Mevcut içerik üzerine yazılacak.</strong></p>
    <div class="blog-copy-progress" id="copy-progress"><div class="blog-copy-progress-bar" id="copy-progress-bar"></div></div>
    <div class="blog-copy-lang-options" id="copy-lang-options">
      <!-- JS ile doldurulur -->
    </div>
    <div class="blog-copy-modal-actions">
      <button type="button" class="ap-btn ap-btn-ghost ap-btn-sm" id="copy-modal-cancel">İptal</button>
      <button type="button" class="ap-btn ap-btn-primary" id="copy-modal-confirm">
        <i class="fa-light fa-copy"></i> Kopyala
      </button>
    </div>
  </div>
</div>

<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>

<script>
(function () {
  var BASE_KEY = 'adm-blog-v2';
  function getKey(langOverride) {
    var lang = langOverride || (window.admLang ? window.admLang.getLang() : 'en');
    return BASE_KEY + '::' + lang;
  }
  function getCurLang() { return window.admLang ? window.admLang.getLang() : 'en'; }

  var ALL_LANGS = ['tr', 'en', 'ar'];
  var LANG_META = {
    tr: { label: 'TR — Türkçe', flag: '🇹🇷' },
    en: { label: 'EN — English', flag: '🇺🇸' },
    ar: { label: 'AR — العربية', flag: '🇸🇦' }
  };

  function uid() { return 'b_' + Math.random().toString(16).slice(2); }
  function parse(s) { try { return JSON.parse(s); } catch (_) { return null; } }

  function jsSlugify(text) {
    var map = {'ğ':'g','Ğ':'g','ş':'s','Ş':'s','ı':'i','İ':'i','ö':'o','Ö':'o','ü':'u','Ü':'u','ç':'c','Ç':'c','—':'-','–':'-','™':'','®':'','©':'',':':'','\'':'','\u2019':'','"':''};
    text = text.replace(/[ğĞşŞıİöÖüÜçÇ—–™®©:'"]/g, function(c){ return map[c] !== undefined ? map[c] : c; });
    text = text.toLowerCase().replace(/[^a-z0-9]+/g, '-');
    return text.replace(/^-+|-+$/g, '');
  }
  /* EN blog post önbelleği — SEO URL her zaman EN başlığından üretilir */
  var enPostsById = {};

  function loadEnPosts() {
    if (!window.admApi) return Promise.resolve();
    var enKey = window.admLang ? window.admLang.langKey(BASE_KEY, 'en') : BASE_KEY + '::en';
    return window.admApi.loadSection(enKey).then(function(d) {
      enPostsById = {};
      if (d && d.posts) {
        d.posts.forEach(function(p) { if (p.id) enPostsById[p.id] = p; });
      }
      renderEditor();
    });
  }

  function getEnPostTitle(post) {
    var enP = enPostsById[post && post.id];
    return enP ? (enP.title || post.title || '') : ((post && post.title) || '');
  }

  function blogSeoUrl(post) {
    var title = getEnPostTitle(post);
    return title ? '/blog/' + jsSlugify(title) : '/blog/post';
  }

  var MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];
  function toInputDate(str) {
    if (!str) return '';
    if (/^\d{4}-\d{2}-\d{2}$/.test(str)) return str;
    var m = str.match(/(\w+)\s+(\d+),?\s+(\d{4})/);
    if (!m) return '';
    var mon = MONTHS.indexOf(m[1]);
    if (mon < 0) return '';
    return m[3] + '-' + String(mon + 1).padStart(2,'0') + '-' + String(m[2]).padStart(2,'0');
  }
  function fromInputDate(val) {
    if (!val) return '';
    var p = val.split('-');
    if (p.length !== 3) return val;
    return MONTHS[parseInt(p[1],10)-1] + ' ' + parseInt(p[2],10) + ', ' + p[0];
  }

  function defaultPost(o) {
    var base = {
      id: uid(), status: 'published',
      title: 'Yeni Blog Yazısı', category: 'Localization',
      date: 'January 1, 2026', slug: '',
      image: '', imageSrc: '', excerpt: '', content: '',
      author: '23 Studios', readTime: '5 min read',
      tags: [], seoDesc: ''
    };
    var merged = Object.assign(base, o || {});
    merged.slug = blogSeoUrl(merged);
    return merged;
  }

  function defaultState() {
    return {
      heroTitle: 'Insights & Industry', heroHighlight: 'News',
      categories: ['All','Localization','Voice-Over','Game Industry','Studio News','Tips & Guides','Case Studies'],
      searchPlaceholder: 'Search...', perPage: 6,
      allLabel: 'All',
      noResultsText: 'No posts found.',
      sidebarAuthorName: '23 Studios',
      sidebarAuthorRole: 'Game localization studio',
      sidebarAuthorBio: 'Making games speak Turkish',
      allPostsLabel: 'All Posts',
      categoryTitle: 'Category',
      latestPostsTitle: 'Latest Posts',
      tagsTitle: 'Tags',
      relatedTitle: 'Related Posts',
      posts: [
        defaultPost({ title:'Why Cultural Adaptation Matters More Than Direct Translation in Games', category:'Localization', date:'January 22, 2026', image:'assets/img/blog/blog-1.png', author:'23 Studios', readTime:'6 min read', tags:['localization','culture','game'], excerpt:'Localization is far more than word-for-word translation. We explore why cultural adaptation is the true art form behind great game localization.', content:'<h2>Introduction</h2><p>Game localization has evolved far beyond simply translating text from one language to another.</p>' }),
        defaultPost({ title:'Behind the Mic: Inside Our Turkish Voice-Over Studio', category:'Voice-Over', date:'February 3, 2026', image:'assets/img/blog/blog-2.png', author:'Selin Arslan', readTime:'4 min read', tags:['voice-over','studio','production'], excerpt:'A behind-the-scenes look at our professional voice-over production workflow, from casting to final delivery.', content:'<h2>Our Studio</h2><p>Step inside our state-of-the-art voice recording facility in Istanbul.</p>' }),
        defaultPost({ title:'The Future of AI in Game Localization', category:'Game Industry', date:'December 20, 2025', image:'assets/img/blog/blog-4.png', author:'Ali Kaya', readTime:'5 min read', tags:['AI','localization','future'], excerpt:'How artificial intelligence is changing the landscape of game localization and what it means for studios like ours.', content:'<p>Artificial intelligence is reshaping our industry.</p>' })
      ],
      selectedId: null, search: ''
    };
  }

  function load(langOverride) {
    var s = parse(localStorage.getItem(getKey(langOverride)));
    if (!s || !s.posts) return defaultState();
    var cat = s.categories;
    if (!Array.isArray(cat)) cat = typeof cat === 'string' ? cat.split(',').map(function(x){ return x.trim(); }).filter(Boolean) : defaultState().categories;
    return Object.assign(defaultState(), s, {
      categories: cat,
      posts: (s.posts || []).map(function(p) {
        var d = defaultPost(p);
        if (!Array.isArray(d.tags)) d.tags = typeof d.tags === 'string' ? d.tags.split(',').map(function(t){return t.trim();}).filter(Boolean) : [];
        return d;
      })
    });
  }

  var state = load();
  if (!state.selectedId && state.posts[0]) state.selectedId = state.posts[0].id;

  /* Dil başına post ID setleri */
  var langPostIds         = { tr: new Set(), en: new Set(), ar: new Set() };
  var langPostsWithContent = { tr: new Set(), en: new Set(), ar: new Set() };

  /* Bir post'un "gerçek içerik" sayılabilmesi için başlığı dolu ve varsayılan değil olmalı */
  function hasRealContent(post) {
    var title = (post.title || '').trim();
    return title.length > 0 && title !== 'Yeni Blog Yazısı' && title !== 'New Blog Post';
  }

  function loadAllLangIds() {
    var curLang = getCurLang();
    var curPosts = state.posts || [];
    langPostIds[curLang]          = new Set(curPosts.map(function(p) { return p.id; }));
    langPostsWithContent[curLang] = new Set(curPosts.filter(hasRealContent).map(function(p) { return p.id; }));
    if (!window.admApi) return Promise.resolve();
    var promises = ALL_LANGS.filter(function(l) { return l !== curLang; }).map(function(l) {
      return window.admApi.loadSection(BASE_KEY + '::' + l).then(function(d) {
        var posts = (d && d.posts) ? d.posts : [];
        langPostIds[l]          = new Set(posts.map(function(p) { return p.id; }));
        langPostsWithContent[l] = new Set(posts.filter(hasRealContent).map(function(p) { return p.id; }));
      }).catch(function() {
        langPostIds[l]          = new Set();
        langPostsWithContent[l] = new Set();
      });
    });
    return Promise.all(promises);
  }

  /**
   * Mevcut dilde var olup diğer dil veritabanlarında hiç kaydı olmayan yazılar için
   * otomatik boş iskelet oluşturur. Böylece TR/AR görünümünde tüm yazılar listelenir
   * ve çeviriye hazır hâle gelir.
   */
  function bootstrapMissingSkeletons() {
    if (!window.admApi || !state.posts || !state.posts.length) return;
    var curLang = getCurLang();
    var otherLangs = ALL_LANGS.filter(function(l) { return l !== curLang; });
    otherLangs.forEach(function(lang) {
      var key = BASE_KEY + '::' + lang;
      /* Taze sunucu verisi al — stale localStorage'a düşme */
      var loadFn = window.admApi.loadSectionFromServer
        ? window.admApi.loadSectionFromServer(key)
        : window.admApi.loadSection(key);
      loadFn.then(function(d) {
        var ts = d || { posts: [], categories: state.categories };
        if (!Array.isArray(ts.posts)) ts.posts = [];
        var existingIds = new Set(ts.posts.map(function(x) { return x.id; }));
        var toAdd = state.posts.filter(function(p) { return !existingIds.has(p.id); });
        if (!toAdd.length) return;
        toAdd.forEach(function(p) {
          /* Paylaşılan alanlar korunur; çeviri gerektiren alanlar boş bırakılır */
          var skeleton = Object.assign({}, p, { title: '', content: '', excerpt: '', seoDesc: '', slug: '' });
          ts.posts.push(Object.assign({}, skeleton));
        });
        langPostIds[lang] = new Set(ts.posts.map(function(x) { return x.id; }));
        window.admApi.saveSection(key, stateForApi(ts)).then(function() {
          renderLangStatusBar();
          updateStatsBar();
        }).catch(function() {});
      }).catch(function() {});
    });
  }

  function missingLangs(postId) {
    var curLang = getCurLang();
    return ALL_LANGS.filter(function(l) {
      if (l === curLang) return false;
      /* Eksik = o dilde gerçek içerik (çevrilmiş başlık) yok */
      return !(langPostsWithContent[l] && langPostsWithContent[l].has(postId));
    });
  }

  /**
   * Bir postu diğer tüm dillerde sil.
   * Eşleşme: önce ID, sonra normalize başlık (bağımsız dil listeleri için).
   * loadSectionFromServer kullanılır — localStorage'daki bayat veri görmezden gelinir.
   */
  function deleteFromOtherLangs(postId, postTitle) {
    var normTitle = (postTitle || '').toLowerCase().replace(/\s+/g, ' ').trim();
    var otherLangs = ALL_LANGS.filter(function(l) { return l !== getCurLang(); });
    var promises = otherLangs.map(function(lang) {
      var key = BASE_KEY + '::' + lang;
      /* Taze sunucu verisi al — eski localStorage karışmasın */
      var loadFn = (window.admApi && window.admApi.loadSectionFromServer)
        ? window.admApi.loadSectionFromServer(key)
        : (window.admApi ? window.admApi.loadSection(key) : Promise.resolve(null));
      return loadFn.then(function(d) {
        if (!d || !Array.isArray(d.posts) || d.posts.length === 0) return;
        var before = d.posts.length;
        d.posts = d.posts.filter(function(q) {
          if (q.id === postId) return false;
          if (normTitle && (q.title || '').toLowerCase().replace(/\s+/g, ' ').trim() === normTitle) return false;
          return true;
        });
        if (d.posts.length === before) return; /* bu dilde eşleşen post yoktu */
        langPostIds[lang]          = new Set(d.posts.map(function(x) { return x.id; }));
        langPostsWithContent[lang] = new Set(d.posts.filter(hasRealContent).map(function(x) { return x.id; }));
        if (window.admApi) return window.admApi.saveSection(key, stateForApi(d));
      }).catch(function() {});
    });
    return Promise.all(promises);
  }

  /* Aktif filtre */
  var activeFilter = 'all';
  var activeCatFilter = '';
  var compactView = false;

  /* ── Quill ── */
  var quill = null, quillChanging = false;

  var BlockEmbed = Quill.import('blots/block/embed');
  var DividerBlot = function(node) { BlockEmbed.call(this, node); };
  DividerBlot.prototype = Object.create(BlockEmbed.prototype);
  DividerBlot.create = function() {
    var node = document.createElement('div');
    node.setAttribute('contenteditable', false);
    node.setAttribute('data-divider', '1');
    node.style.cssText = 'display:block;border:none;border-top:1px solid #3d3f4d;margin:20px 0;height:0;';
    return node;
  };
  DividerBlot.blotName = 'divider';
  DividerBlot.tagName = 'div';
  Quill.register(DividerBlot);

  function initQuill() {
    if (quill) return;
    quill = new Quill('#blog-quill-editor', {
      theme: 'snow',
      placeholder: 'Yazınızı buraya girin…',
      modules: {
        toolbar: [
          [{ header: [1,2,3,4,false] }],
          ['bold','italic','underline','strike'],
          [{ color:[] },{ background:[] }],
          [{ list:'ordered' },{ list:'bullet' }],
          ['blockquote','code-block'],
          ['link','image','video'],
          ['divider'],
          [{ align:[] }],
          ['clean']
        ]
      }
    });
    var toolbar = quill.getModule('toolbar');
    var imgInput = document.getElementById('blog-content-image-input');
    toolbar.addHandler('image', function() {
      if (imgInput) {
        imgInput.onchange = function() {
          var file = imgInput.files && imgInput.files[0];
          if (file && file.type.match(/^image\//)) {
            var fd = new FormData();
            fd.append('file', file);
            fd.append('folder', 'blog');
            fetch('../api/upload.php', { method: 'POST', body: fd })
              .then(function(r) { return r.json(); })
              .then(function(json) {
                var range = quill.getSelection(true);
                var idx = range ? range.index : quill.getLength();
                var src = (json.ok && json.path) ? ('../' + json.path) : null;
                if (src) {
                  quill.insertEmbed(idx, 'image', src);
                  quill.setSelection(idx + 1);
                } else {
                  alert('Görsel yüklenemedi: ' + (json.error || 'Sunucu hatası'));
                }
              })
              .catch(function() {
                alert('Görsel yüklenemedi: Sunucuya bağlanılamadı');
              });
          }
          imgInput.value = '';
        };
        imgInput.click();
      } else {
        var url = prompt('Görsel URL\'si yapıştırın:');
        if (url) {
          var range = quill.getSelection(true);
          var idx = range ? range.index : quill.getLength();
          quill.insertEmbed(idx, 'image', url);
        }
      }
    });
    toolbar.addHandler('divider', function() {
      var range = quill.getSelection(true);
      if (range) quill.insertEmbed(range.index, 'divider', true);
    });
    toolbar.addHandler('video', function() {
      var url = prompt('YouTube veya Vimeo video URL\'si:', '');
      if (!url) return;
      var embedUrl = url;
      if (url.indexOf('youtube.com/watch') >= 0 || url.indexOf('youtu.be/') >= 0) {
        var m = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\s]+)/);
        embedUrl = m ? 'https://www.youtube.com/embed/' + m[1] : url;
      } else if (url.indexOf('vimeo.com') >= 0) {
        var v = url.match(/vimeo\.com\/(\d+)/);
        embedUrl = v ? 'https://player.vimeo.com/video/' + v[1] : url;
      }
      var range = quill.getSelection(true);
      var idx = range ? range.index : quill.getLength();
      quill.insertEmbed(idx, 'video', embedUrl);
    });
    quill.on('text-change', function() {
      if (quillChanging) return;
      var p = selected(); if (!p) return;
      p.content = quill.root.innerHTML === '<p><br></p>' ? '' : quill.root.innerHTML;
      updateWordCount();
      persist();
    });
  }

  function updateWordCount() {
    var text = quill ? quill.getText() : '';
    var words = text.trim() ? text.trim().split(/\s+/).length : 0;
    var wEl = document.getElementById('content-word-count');
    var cEl = document.getElementById('content-char-count');
    if (wEl) wEl.textContent = words + ' kelime';
    if (cEl) cEl.textContent = text.length + ' karakter';
  }

  /* ── Element referansları ── */
  var elHeroTitle = document.getElementById('blog-hero-title');
  var elCategoriesList = document.getElementById('blog-categories-list');
  var elCategoryAdd = document.getElementById('blog-category-add-btn');
  var elSearchPh = document.getElementById('blog-search-placeholder');
  var elPerPage = document.getElementById('blog-per-page');
  var elSearch = document.getElementById('blog-search');
  var elList = document.getElementById('blog-list');
  var elEditorEmpty = document.getElementById('blog-editor-empty-card');
  var elEditorMain = document.getElementById('blog-editor-main');
  var elOpenLink = document.getElementById('blog-open-link');
  var elLastSaved = document.getElementById('blog-last-saved');
  var elCount = document.getElementById('blog-count');

  var f = {
    title:    document.getElementById('bf-title'),
    category: document.getElementById('bf-category'),
    date:     document.getElementById('bf-date'),
    author:   document.getElementById('bf-author'),
    readTime: document.getElementById('bf-read-time'),
    excerpt:  document.getElementById('bf-excerpt'),
    slug:     document.getElementById('bf-slug'),
    seoDesc:  document.getElementById('bf-seo-desc')
  };
  var imageDz = null;

  /* ── Persist ── */
  function stateForApi(data) {
    var d = JSON.parse(JSON.stringify(data));
    d.posts = (d.posts || []).map(function(p) {
      var clone = Object.assign({}, p);
      delete clone.imageSrc;
      return clone;
    });
    return d;
  }

  function persist(onDone) {
    var curLang = getCurLang();
    var data = {
      heroTitle: state.heroTitle, heroHighlight: state.heroHighlight,
      categories: state.categories, searchPlaceholder: state.searchPlaceholder,
      perPage: state.perPage,
      allLabel: state.allLabel, noResultsText: state.noResultsText,
      sidebarAuthorName: state.sidebarAuthorName, sidebarAuthorRole: state.sidebarAuthorRole,
      sidebarAuthorBio: state.sidebarAuthorBio, allPostsLabel: state.allPostsLabel,
      categoryTitle: state.categoryTitle, latestPostsTitle: state.latestPostsTitle,
      tagsTitle: state.tagsTitle, relatedTitle: state.relatedTitle,
      posts: state.posts, selectedId: state.selectedId, search: state.search
    };
    localStorage.setItem(getKey(), JSON.stringify(data));
    langPostIds[curLang]          = new Set(state.posts.map(function(p) { return p.id; }));
    langPostsWithContent[curLang] = new Set(state.posts.filter(hasRealContent).map(function(p) { return p.id; }));
    if (window.admApi) {
      window.admApi.saveSection(getKey(), stateForApi(data)).then(function(ok) {
        /* Çeviri gerektirmeyen paylaşılan alanları diğer dillere senkronize et */
        var curLang = getCurLang();
        var sharedFields = ['image', 'author', 'date', 'category', 'readTime', 'tags'];
        var otherLangs = ALL_LANGS.filter(function(l) { return l !== curLang; });
        if (otherLangs.length && state.posts.length) {
          otherLangs.forEach(function(lang) {
            var key = BASE_KEY + '::' + lang;
            /* Taze sunucu verisi al */
            var loadFn = window.admApi.loadSectionFromServer
              ? window.admApi.loadSectionFromServer(key)
              : window.admApi.loadSection(key);
            loadFn.then(function(d) {
              if (!d || !Array.isArray(d.posts)) return;
              var changed = false;
              d.posts.forEach(function(lp) {
                var src = state.posts.find(function(p) { return p.id === lp.id; });
                if (!src) return;
                sharedFields.forEach(function(field) {
                  if (JSON.stringify(lp[field]) !== JSON.stringify(src[field])) {
                    lp[field] = src[field];
                    changed = true;
                  }
                });
              });
              if (changed) window.admApi.saveSection(key, stateForApi(d));
            }).catch(function() {});
          });
        }
        if (onDone) onDone(ok !== false);
      });
    } else {
      if (onDone) onDone(true);
    }
  }

  function selected() {
    return state.posts.find(function(p) { return p.id === state.selectedId; }) || null;
  }

  /* ── Toast ── */
  function toast(msg, icon) {
    var el = document.getElementById('blog-toast');
    var ic = el.querySelector('i');
    el.querySelector('span').textContent = msg || 'Kaydedildi';
    if (ic) ic.className = 'fa-light fa-' + (icon || 'check');
    el.classList.add('is-visible');
    setTimeout(function() { el.classList.remove('is-visible'); }, 2600);
  }

  function updateLastSaved() {
    var now = new Date();
    var h = String(now.getHours()).padStart(2,'0');
    var m = String(now.getMinutes()).padStart(2,'0');
    if (elLastSaved) elLastSaved.innerHTML = '<i class="fa-light fa-check" style="margin-right:5px;color:var(--adm-accent);"></i>Son kayıt: ' + h + ':' + m;
  }

  /* ── Kategori yönetimi ── */

  /**
   * Tüm yazıların kategorilerini tarar; resmi listede olmayan değerleri
   * state.categories'e ekler. Böylece kategori yöneticisi ile dropdown her
   * zaman tutarlı kalır — gizli "orphan" kategoriler oluşmaz.
   */
  function reconcileCategories() {
    if (!state.posts || !state.posts.length) return;
    var cats = state.categories || [];
    state.posts.forEach(function(p) {
      var c = (p.category || '').trim();
      if (c && cats.indexOf(c) < 0) {
        cats.push(c);
      }
    });
    state.categories = cats;
  }

  function getCategoriesFromDom() {
    if (!elCategoriesList) return [];
    return Array.from(elCategoriesList.querySelectorAll('.blog-category-item input')).map(function(inp) { return (inp.value||'').trim(); });
  }

  function refreshCategorySelect(currentValue) {
    var sel = document.getElementById('bf-category');
    if (!sel) return;
    var cats = state.categories || [];
    var opts = cats.slice();
    /* Yazının kategorisi listede yoksa artık sessizce eklemiyoruz;
       reconcileCategories() bunu state yüklenirken düzeltiyor. */
    sel.innerHTML = '<option value="">— Kategori seç —</option>';
    opts.forEach(function(c) {
      if (!c) return;
      var opt = document.createElement('option');
      opt.value = c; opt.textContent = c;
      sel.appendChild(opt);
    });
    /* Filtre select de güncelle */
    var catFilter = document.getElementById('blog-cat-filter');
    if (catFilter) {
      catFilter.innerHTML = '<option value="">Tüm kategoriler</option>';
      opts.forEach(function(c) {
        if (!c) return;
        var opt = document.createElement('option');
        opt.value = c; opt.textContent = c;
        catFilter.appendChild(opt);
      });
    }
  }

  function renderCategoriesList() {
    if (!elCategoriesList) return;
    elCategoriesList.innerHTML = '';
    (state.categories || []).forEach(function(val, i) {
      var row = document.createElement('div');
      row.className = 'blog-category-item';
      row.innerHTML =
        '<input type="text" class="ap-input" value="' + (val||'').replace(/"/g,'&quot;') + '" placeholder="Kategori adı">' +
        '<button type="button" class="blog-category-item-remove" title="Kaldır"><i class="fa-light fa-trash"></i></button>';
      var input = row.querySelector('input');
      var btn = row.querySelector('button');
      input.addEventListener('input', function() { state.categories[i] = input.value.trim(); persist(); });
      input.addEventListener('blur', function() { state.categories[i] = input.value.trim(); persist(); refreshCategorySelect(selected() ? selected().category : ''); });
      btn.addEventListener('click', function() { state.categories.splice(i,1); persist(); renderCategoriesList(); refreshCategorySelect(selected() ? selected().category : ''); });
      elCategoriesList.appendChild(row);
    });
    refreshCategorySelect(selected() ? selected().category : '');
  }

  function renderPage() {
    elHeroTitle.value = state.heroTitle || '';
    var elHeroHL = document.getElementById('blog-hero-highlight');
    if (elHeroHL) elHeroHL.value = state.heroHighlight || '';
    renderCategoriesList();
    elSearchPh.value = state.searchPlaceholder || '';
    elPerPage.value = state.perPage || 6;
    /* Metin etiketleri */
    var labelFields = ['allLabel','noResultsText','sidebarAuthorName','sidebarAuthorRole','sidebarAuthorBio','allPostsLabel','categoryTitle','latestPostsTitle','tagsTitle','relatedTitle'];
    var ds = defaultState();
    labelFields.forEach(function(k) { var el = document.getElementById('blog-lbl-' + k); if (el) el.value = state[k] !== undefined ? state[k] : (ds[k] || ''); });
  }

  /* ── Dropzone ── */
  function initImageDz() {
    var el = document.getElementById('bf-image-dz');
    if (!el || imageDz) return;
    imageDz = makeAdminDz(el, {
      dims: '1200×800px · JPG/PNG/WebP',
      uploadUrl: '../api/upload.php',
      uploadFolder: 'blog',
      onUploadError: function(err) { alert('Görsel yüklenemedi: ' + err); },
      onChange: function(serverPath, base64Preview) {
        var p = selected(); if (!p) return;
        p.image = serverPath || '';
        p.imageSrc = '';
        persist(); renderList();
      }
    });
  }

  /* ── Excerpt sayacı ── */
  function updateExcerptCounter() {
    var len = (f.excerpt.value||'').length;
    var el = document.getElementById('excerpt-counter');
    if (!el) return;
    el.textContent = len + ' / 180 karakter';
    el.className = len > 180 ? 'is-over' : len > 150 ? 'is-warn' : '';
  }

  /* ── SEO önizleme ── */
  function updateSeoPreview() {
    var title  = f.title.value  || 'Yazı başlığı';
    var slug   = f.slug.value   || '...';
    var desc   = f.seoDesc.value || 'SEO açıklaması burada görünecek...';
    var urlEl  = document.getElementById('seo-prev-url');
    var titEl  = document.getElementById('seo-prev-title');
    var descEl = document.getElementById('seo-prev-desc');
    if (urlEl)  urlEl.textContent  = '23studios.org' + (slug || '/blog/post');
    if (titEl)  titEl.textContent  = title + ' | 23 Studios';
    if (descEl) descEl.textContent = desc;
    var cnt = document.getElementById('seo-desc-counter');
    if (cnt) cnt.textContent = '(' + (f.seoDesc.value||'').length + '/160)';
  }

  /* ── Dil Tamamlama Paneli ── */
  function renderLangStatusBar() {
    var bar = document.getElementById('blog-lang-status-bar');
    if (!bar) return;
    var p = selected();
    var pid = p ? p.id : '__none__';
    var curLang = getCurLang();
    var html = '';
    ALL_LANGS.forEach(function(lang) {
      var meta = LANG_META[lang];
      var isCurrent = lang === curLang;
      /* "Mevcut" = o dilde bu post gerçek içerikle kaydedilmiş */
      var hasId      = langPostIds[lang] && langPostIds[lang].has(pid);
      var hasContent = langPostsWithContent[lang] && langPostsWithContent[lang].has(pid);
      var cls   = isCurrent ? 'is-current' : hasContent ? 'is-done' : 'is-missing';
      var icon  = isCurrent ? 'fa-pencil'  : hasContent ? 'fa-check' : (hasId ? 'fa-language' : 'fa-triangle-exclamation');
      var label = isCurrent ? 'Düzenleniyor' : hasContent ? 'Mevcut' : (hasId ? 'Çeviri Bekleniyor' : 'Eksik');
      html += '<span class="blog-lang-chip ' + cls + '">' +
        meta.flag + ' ' + lang.toUpperCase() +
        '<i class="fa-light fa-' + icon + '"></i>' +
        '<span style="opacity:.7;font-size:9.5px;">' + label + '</span>' +
        '</span>';
    });
    bar.innerHTML = html;
  }

  /* ── Stats bar güncelle ── */
  function updateStatsBar() {
    var all = state.posts.length;
    var published = state.posts.filter(function(p) { return (p.status||'published') === 'published'; }).length;
    var draft = state.posts.filter(function(p) { return p.status === 'draft'; }).length;
    var missing = state.posts.filter(function(p) { return missingLangs(p.id).length > 0; }).length;
    var ca = document.getElementById('chip-all');
    var cp = document.getElementById('chip-published');
    var cd = document.getElementById('chip-draft');
    var cm = document.getElementById('chip-missing');
    if (ca) ca.textContent = all;
    if (cp) cp.textContent = published;
    if (cd) cd.textContent = draft;
    if (cm) cm.textContent = missing;
    if (elCount) elCount.textContent = all;
  }

  /* ── Tags ── */
  function renderTags(tags) {
    var wrap  = document.getElementById('bf-tags-wrap');
    var input = document.getElementById('bf-tag-input');
    if (!wrap || !input) return;
    wrap.querySelectorAll('.blog-tag-pill').forEach(function(el) { el.remove(); });
    (tags||[]).forEach(function(tag) {
      var pill = document.createElement('span');
      pill.className = 'blog-tag-pill';
      pill.innerHTML = tag + '<button type="button" class="blog-tag-remove" data-tag="' + tag + '"><i class="fa-light fa-xmark"></i></button>';
      pill.querySelector('.blog-tag-remove').addEventListener('click', function() {
        var p = selected(); if (!p) return;
        p.tags = (p.tags||[]).filter(function(t) { return t !== tag; });
        persist(); renderTags(p.tags);
      });
      wrap.insertBefore(pill, input);
    });
  }

  function addTag(val) {
    var tag = val.trim().replace(/,+$/,'').trim();
    if (!tag) return;
    var p = selected(); if (!p) return;
    if (!Array.isArray(p.tags)) p.tags = [];
    if (p.tags.indexOf(tag) < 0) { p.tags.push(tag); persist(); renderTags(p.tags); }
  }

  /* ── Durum ── */
  function renderStatus(status) {
    var btnP = document.getElementById('blog-status-published');
    var btnD = document.getElementById('blog-status-draft');
    if (btnP) btnP.classList.toggle('is-active', status === 'published');
    if (btnD) btnD.classList.toggle('is-active', status === 'draft');
  }

  /* ── Editör render ── */
  function renderEditor() {
    var p = selected();
    if (!p) {
      elEditorEmpty.style.display = '';
      elEditorMain.style.display  = 'none';
      return;
    }
    elEditorEmpty.style.display = 'none';
    elEditorMain.style.display  = '';

    var _seoUrl = blogSeoUrl(p);
    elOpenLink.href = '..' + _seoUrl;

    refreshCategorySelect(p.category || '');
    f.title.value    = p.title || '';
    f.category.value = p.category || '';
    f.date.value     = toInputDate(p.date) || '';
    f.author.value   = p.author || '';
    f.readTime.value = p.readTime || '';
    f.excerpt.value  = p.excerpt || '';
    f.slug.value     = _seoUrl;
    f.seoDesc.value  = p.seoDesc || '';

    renderStatus(p.status || 'published');
    updateExcerptCounter();
    updateSeoPreview();
    renderLangStatusBar();

    initQuill();
    quillChanging = true;
    quill.root.innerHTML = p.content || '';
    quillChanging = false;
    updateWordCount();

    initImageDz();
    if (imageDz) {
      if (p.imageSrc) {
        imageDz.setPreview(p.imageSrc, p.image ? p.image.split('/').pop() : '');
      } else if (p.image) {
        imageDz.setPreview('../' + p.image, p.image.split('/').pop());
      } else {
        imageDz.clear();
      }
    }

    renderTags(p.tags || []);
    if (elLastSaved) elLastSaved.innerHTML = '<i class="fa-light fa-clock" style="margin-right:5px;"></i>Henüz kaydedilmedi';
  }

  /* ── Liste render ── */
  var dragId = null;
  function renderList() {
    updateStatsBar();
    var q = (state.search || '').toLowerCase();
    var items = state.posts.filter(function(p) {
      /* Metin filtresi */
      if (q && !(p.title||'').toLowerCase().includes(q) && !(p.category||'').toLowerCase().includes(q) && !(p.author||'').toLowerCase().includes(q)) return false;
      /* Durum filtresi */
      if (activeFilter === 'published' && (p.status||'published') !== 'published') return false;
      if (activeFilter === 'draft' && p.status !== 'draft') return false;
      if (activeFilter === 'missing' && missingLangs(p.id).length === 0) return false;
      /* Kategori filtresi */
      if (activeCatFilter && (p.category||'') !== activeCatFilter) return false;
      return true;
    });

    var listEl = elList;
    if (compactView) listEl.classList.add('blog-list-compact');
    else listEl.classList.remove('blog-list-compact');

    /* Alt yazı */
    var subtitle = document.getElementById('blog-list-subtitle');
    if (subtitle) {
      if (q || activeFilter !== 'all' || activeCatFilter) {
        subtitle.textContent = items.length + ' / ' + state.posts.length + ' yazı gösteriliyor';
      } else {
        subtitle.textContent = 'Sürükle ile sırala';
      }
    }

    if (!items.length) {
      listEl.innerHTML = '<div class="ap-empty"><i class="fa-light fa-search"></i>Eşleşen yazı bulunamadı</div>';
      return;
    }

    listEl.innerHTML = '';
    items.forEach(function(p) {
      var isDraft = p.status === 'draft';
      var card = document.createElement('div');
      card.className = 'blog-post-card' +
        (p.id === state.selectedId ? ' is-active' : '') +
        (isDraft ? ' is-draft' : '');
      card.setAttribute('data-id', p.id);
      card.setAttribute('draggable', 'true');

      /* Thumbnail */
      var thumbHtml;
      if (p.imageSrc) {
        thumbHtml = '<div class="blog-card-thumb"><img src="' + p.imageSrc + '" alt=""></div>';
      } else if (p.image) {
        thumbHtml = '<div class="blog-card-thumb"><img src="../' + p.image + '" alt="" onerror="this.parentNode.innerHTML=\'<i class=\\\'fa-light fa-image\\\'></i>\'"></div>';
      } else {
        thumbHtml = '<div class="blog-card-thumb"><i class="fa-light fa-image"></i></div>';
      }

      var dateDisplay = p.date ? p.date.split(',')[0].split(' ').slice(0,2).join(' ') : '';

      /* Dil eksiklik uyarıları — mevcut dilin ötesi */
      var missing = missingLangs(p.id).filter(function(l) { return l !== getCurLang(); });
      var warnHtml = missing.map(function(l) {
        return '<span class="blog-card-warn" title="' + LANG_META[l].label + ' eksik"><i class="fa-light fa-triangle-exclamation"></i>' + l.toUpperCase() + ' eksik</span>';
      }).join('');

      var statusBadge = isDraft ? '<span class="blog-card-status is-draft">Taslak</span>' : '';

      card.innerHTML =
        '<i class="fa-light fa-grip-vertical blog-drag-handle"></i>' +
        thumbHtml +
        '<div class="blog-card-body">' +
          '<div class="blog-card-title">' + (p.title || 'Başlıksız') + '</div>' +
          '<div class="blog-card-foot">' +
            (p.category ? '<span class="blog-card-cat">' + p.category + '</span>' : '') +
            (dateDisplay ? '<span class="blog-card-date">' + dateDisplay + '</span>' : '') +
            statusBadge +
            warnHtml +
          '</div>' +
        '</div>' +
        '<button class="blog-card-del" data-del="' + p.id + '" title="Sil"><i class="fa-light fa-xmark"></i></button>';

      listEl.appendChild(card);

      card.addEventListener('click', function(e) {
        if (e.target.closest('[data-del]')) return;
        state.selectedId = p.id;
        persist(); renderList(); renderEditor();
        document.getElementById('blog-editor-col').scrollIntoView({ behavior: 'smooth', block: 'start' });
      });

      card.querySelector('[data-del]').addEventListener('click', function(e) {
        e.stopPropagation();
        if (!confirm('"' + (p.title||'Yazı') + '" tüm dillerden silinsin mi?')) return;
        var delId = p.id; var delTitle = p.title;
        var idx = state.posts.findIndex(function(x) { return x.id === delId; });
        if (idx >= 0) state.posts.splice(idx, 1);
        if (state.selectedId === delId) state.selectedId = (state.posts[0] && state.posts[0].id) || null;
        persist(); renderList(); renderEditor();
        deleteFromOtherLangs(delId, delTitle).then(function() {
          toast('Yazı tüm dillerden silindi', 'trash-can');
          updateStatsBar();
        });
      });

      /* Drag & Drop */
      card.addEventListener('dragstart', function(e) {
        dragId = p.id; e.dataTransfer.effectAllowed = 'move'; card.classList.add('is-dragging');
      });
      card.addEventListener('dragend', function() {
        card.classList.remove('is-dragging');
        listEl.querySelectorAll('.is-drag-over').forEach(function(x) { x.classList.remove('is-drag-over'); });
        dragId = null;
      });
      card.addEventListener('dragover', function(e) {
        if (!dragId || dragId === p.id) return; e.preventDefault(); card.classList.add('is-drag-over');
      });
      card.addEventListener('dragleave', function(e) {
        if (!card.contains(e.relatedTarget)) card.classList.remove('is-drag-over');
      });
      card.addEventListener('drop', function(e) {
        e.preventDefault(); card.classList.remove('is-drag-over');
        if (!dragId || dragId === p.id) return;
        var fi = state.posts.findIndex(function(x) { return x.id === dragId; });
        var ti = state.posts.findIndex(function(x) { return x.id === p.id; });
        if (fi < 0 || ti < 0) return;
        var moved = state.posts.splice(fi,1)[0];
        state.posts.splice(ti,0,moved);
        persist(); renderList();
      });
    });
  }

  /* ── Editör input bağlama ── */
  function bindEditor() {
    function upd(fn) {
      return function() { var p = selected(); if (!p) return; fn(p); persist(); renderList(); };
    }
    f.title.addEventListener('input', upd(function(p) {
      p.title = f.title.value;
      var isEn = !window.admLang || window.admLang.getLang() === 'en';
      if (isEn) {
        p.slug = blogSeoUrl(p);
        /* EN önbelleği güncelle */
        if (p.id) { enPostsById[p.id] = enPostsById[p.id] || {}; enPostsById[p.id].title = p.title; }
      }
      var displayUrl = blogSeoUrl(p);
      f.slug.value = displayUrl; elOpenLink.href = '..' + displayUrl; updateSeoPreview();
    }));
    f.category.addEventListener('change', upd(function(p) { p.category = f.category.value; }));
    f.date.addEventListener('input', upd(function(p) { p.date = fromInputDate(f.date.value); }));
    f.author.addEventListener('input', upd(function(p) { p.author = f.author.value; }));
    f.readTime.addEventListener('input', upd(function(p) { p.readTime = f.readTime.value; }));
    f.excerpt.addEventListener('input', upd(function(p) { p.excerpt = f.excerpt.value; updateExcerptCounter(); }));
    f.seoDesc.addEventListener('input', upd(function(p) { p.seoDesc = f.seoDesc.value; updateSeoPreview(); }));

    /* Tags */
    var tagsWrap = document.getElementById('bf-tags-wrap');
    if (tagsWrap) tagsWrap.addEventListener('click', function(e) { if (!e.target.closest('.blog-tag-pill')) document.getElementById('bf-tag-input').focus(); });
    var tagInput = document.getElementById('bf-tag-input');
    if (tagInput) {
      tagInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); addTag(tagInput.value); tagInput.value = ''; }
        else if (e.key === 'Backspace' && !tagInput.value) { var p = selected(); if (!p||!p.tags||!p.tags.length) return; p.tags.pop(); persist(); renderTags(p.tags); }
      });
      tagInput.addEventListener('blur', function() { if (tagInput.value.trim()) { addTag(tagInput.value); tagInput.value = ''; } });
    }

    /* Durum butonları */
    var btnP = document.getElementById('blog-status-published');
    var btnD = document.getElementById('blog-status-draft');
    if (btnP) btnP.addEventListener('click', function() { var p = selected(); if (!p) return; p.status = 'published'; persist(); renderStatus('published'); renderList(); });
    if (btnD) btnD.addEventListener('click', function() { var p = selected(); if (!p) return; p.status = 'draft'; persist(); renderStatus('draft'); renderList(); });

    /* Stats bar filtreler */
    document.querySelectorAll('.blog-stat-chip').forEach(function(btn) {
      btn.addEventListener('click', function() {
        activeFilter = btn.dataset.filter;
        document.querySelectorAll('.blog-stat-chip').forEach(function(b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');
        renderList();
      });
    });

    /* Kategori filtresi */
    var catFilter = document.getElementById('blog-cat-filter');
    if (catFilter) catFilter.addEventListener('change', function() { activeCatFilter = catFilter.value; renderList(); });

    /* Görünüm toggle */
    document.getElementById('view-normal').addEventListener('click', function() {
      compactView = false;
      document.getElementById('view-normal').classList.add('is-active');
      document.getElementById('view-compact').classList.remove('is-active');
      renderList();
    });
    document.getElementById('view-compact').addEventListener('click', function() {
      compactView = true;
      document.getElementById('view-compact').classList.add('is-active');
      document.getElementById('view-normal').classList.remove('is-active');
      renderList();
    });
  }

  /* ── Kaydet ── */
  function savePost() {
    var btn1 = document.getElementById('blog-post-save-btn');
    var btn2 = document.getElementById('blog-save-post-btn');
    [btn1, btn2].forEach(function(b) { if (b) { b.disabled = true; b.innerHTML = '<i class="fa-light fa-spinner fa-spin"></i> Kaydediliyor…'; } });
    persist(function(ok) {
      if (btn1) { btn1.disabled = false; btn1.innerHTML = '<i class="fa-light fa-floppy-disk"></i> Kaydet'; }
      if (btn2) { btn2.disabled = false; btn2.innerHTML = '<i class="fa-light fa-floppy-disk"></i> Yazıyı Kaydet'; }
      updateLastSaved();
      ok ? toast('Yazı kaydedildi', 'check') : toast('Kayıt hatası!', 'triangle-exclamation');
    });
  }

  /* ── Tüm Dillere Kopyala ── */
  function openCopyModal() {
    var p = selected(); if (!p) return;
    var curLang = getCurLang();
    var optionsEl = document.getElementById('copy-lang-options');
    optionsEl.innerHTML = '';
    ALL_LANGS.filter(function(l) { return l !== curLang; }).forEach(function(lang) {
      var meta = LANG_META[lang];
      var hasContent = langPostIds[lang].has(p.id);
      var opt = document.createElement('label');
      opt.className = 'blog-copy-lang-option' + (hasContent ? '' : ' is-checked');
      opt.innerHTML =
        '<input type="checkbox" value="' + lang + '"' + (hasContent ? '' : ' checked') + '>' +
        '<span class="blog-copy-lang-flag">' + meta.flag + '</span>' +
        '<span class="blog-copy-lang-name">' + meta.label + '</span>' +
        '<span class="blog-copy-lang-status ' + (hasContent ? 'has-content' : 'no-content') + '">' +
          (hasContent ? '<i class="fa-light fa-triangle-exclamation" style="margin-right:3px;"></i>Üzerine yazılacak' : '<i class="fa-light fa-plus" style="margin-right:3px;"></i>Yeni eklenecek') +
        '</span>';
      var cb = opt.querySelector('input');
      cb.addEventListener('change', function() { opt.classList.toggle('is-checked', cb.checked); });
      optionsEl.appendChild(opt);
    });
    document.getElementById('blog-copy-modal').classList.add('is-open');
  }

  function closeCopyModal() {
    document.getElementById('blog-copy-modal').classList.remove('is-open');
  }

  function executeCopy() {
    var p = selected(); if (!p) return;
    var curLang = getCurLang();
    var checked = Array.from(document.querySelectorAll('#copy-lang-options input:checked')).map(function(cb) { return cb.value; });
    if (!checked.length) { toast('Hiç dil seçilmedi', 'exclamation-triangle'); return; }

    var progress = document.getElementById('copy-progress');
    var progressBar = document.getElementById('copy-progress-bar');
    var confirmBtn = document.getElementById('copy-modal-confirm');
    progress.style.display = 'block';
    progressBar.style.width = '0%';
    confirmBtn.disabled = true;

    var done = 0;
    var copyPost = JSON.parse(JSON.stringify(p));

    function copyToLang(lang, cb) {
      var key = BASE_KEY + '::' + lang;
      var loadPromise = (window.admApi && window.admApi.loadSectionFromServer)
        ? window.admApi.loadSectionFromServer(key)
        : (window.admApi ? window.admApi.loadSection(key) : Promise.resolve(null));
      loadPromise.then(function(d) {
        var targetState = d || { posts: [], categories: state.categories };
        if (!Array.isArray(targetState.posts)) targetState.posts = [];
        var existingIdx = targetState.posts.findIndex(function(x) { return x.id === copyPost.id; });
        if (existingIdx >= 0) {
          targetState.posts[existingIdx] = Object.assign({}, copyPost);
        } else {
          targetState.posts.unshift(Object.assign({}, copyPost));
        }
        if (!Array.isArray(targetState.categories) || targetState.categories.length === 0) {
          targetState.categories = state.categories;
        }
        function _updateLangSets(posts) {
          langPostIds[lang]          = new Set(posts.map(function(x) { return x.id; }));
          langPostsWithContent[lang] = new Set(posts.filter(hasRealContent).map(function(x) { return x.id; }));
        }
        if (window.admApi) {
          return window.admApi.saveSection(key, stateForApi(targetState)).then(function() {
            _updateLangSets(targetState.posts);
          }).catch(function() {
            _updateLangSets(targetState.posts);
          });
        } else {
          _updateLangSets(targetState.posts);
          return Promise.resolve();
        }
      }).then(function() {
        done++;
        progressBar.style.width = Math.round(done / checked.length * 100) + '%';
        if (done >= checked.length) {
          setTimeout(function() {
            closeCopyModal();
            progress.style.display = 'none';
            confirmBtn.disabled = false;
            renderList(); renderEditor();
            toast(checked.length + ' dile kopyalandı!', 'globe');
          }, 400);
        }
        if (cb) cb();
      }).catch(function() {
        done++;
        if (done >= checked.length) { closeCopyModal(); confirmBtn.disabled = false; }
        if (cb) cb();
      });
    }

    var i = 0;
    function next() { if (i < checked.length) copyToLang(checked[i++], next); }
    next();
  }

  /* ── Buton olayları ── */
  document.getElementById('blog-add-btn').addEventListener('click', function() {
    var today = fromInputDate(new Date().toISOString().slice(0, 10));
    var p = defaultPost({ title: 'Yeni Blog Yazısı', date: today });
    state.posts.unshift(p);
    state.selectedId = p.id;
    persist(); renderList(); renderEditor();
    f.title.focus();

    /* Diğer dillere aynı ID'li boş iskelet ekle — böylece çeviri için slot oluşur */
    if (window.admApi) {
      var curLang = getCurLang();
      /* Görsel/tarih/kategori ortak kalır; çevrilecek alanlar boş bırakılır */
      var skeleton = Object.assign({}, p, {
        title: '', content: '', excerpt: '', seoDesc: '', slug: ''
      });
      ALL_LANGS.filter(function(l) { return l !== curLang; }).forEach(function(lang) {
        var key = BASE_KEY + '::' + lang;
        /* Taze sunucu verisi al */
        var loadFn = window.admApi.loadSectionFromServer
          ? window.admApi.loadSectionFromServer(key)
          : window.admApi.loadSection(key);
        loadFn.then(function(d) {
          var ts = d || { posts: [], categories: state.categories };
          if (!Array.isArray(ts.posts)) ts.posts = [];
          if (ts.posts.find(function(x) { return x.id === p.id; })) return;
          ts.posts.unshift(Object.assign({}, skeleton));
          langPostIds[lang] = new Set(ts.posts.map(function(x) { return x.id; }));
          return window.admApi.saveSection(key, stateForApi(ts)).then(function() {
            renderLangStatusBar(); updateStatsBar();
          });
        }).catch(function() {});
      });
    }
  });

  function deletePost() {
    var p = selected(); if (!p) return;
    if (!confirm('"' + (p.title||'Yazı') + '" tüm dillerden silinsin mi?')) return;
    var delId = p.id; var delTitle = p.title;
    var idx = state.posts.findIndex(function(x) { return x.id === delId; });
    if (idx >= 0) state.posts.splice(idx,1);
    state.selectedId = (state.posts[0] && state.posts[0].id) || null;
    persist(); renderList(); renderEditor();
    deleteFromOtherLangs(delId, delTitle).then(function() {
      toast('Yazı tüm dillerden silindi', 'trash-can');
      updateStatsBar();
    });
  }
  document.getElementById('blog-delete-btn').addEventListener('click', deletePost);
  document.getElementById('blog-delete-btn-2').addEventListener('click', deletePost);

  document.getElementById('blog-duplicate-btn').addEventListener('click', function() {
    var p = selected(); if (!p) return;
    var copy = defaultPost(JSON.parse(JSON.stringify(p)));
    copy.id = uid(); copy.title = p.title + ' (Kopya)'; copy.slug = blogSeoUrl(copy);
    var idx = state.posts.findIndex(function(x) { return x.id === p.id; });
    state.posts.splice(idx+1, 0, copy);
    state.selectedId = copy.id;
    persist(); renderList(); renderEditor();
    toast('Yazı çoğaltıldı', 'copy');
  });

  document.getElementById('blog-post-save-btn').addEventListener('click', savePost);
  document.getElementById('blog-save-post-btn').addEventListener('click', savePost);

  if (elCategoryAdd) {
    elCategoryAdd.addEventListener('click', function() {
      state.categories = state.categories || [];
      state.categories.push('');
      persist(); renderCategoriesList();
      var last = elCategoriesList.querySelector('.blog-category-item:last-child input');
      if (last) last.focus();
    });
  }

  document.getElementById('blog-save-page-btn').addEventListener('click', function() {
    var btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-light fa-spinner fa-spin"></i> Kaydediliyor…';
    state.heroTitle = elHeroTitle.value;
    var elHeroHL2 = document.getElementById('blog-hero-highlight');
    if (elHeroHL2) state.heroHighlight = elHeroHL2.value.trim();
    state.categories = getCategoriesFromDom();
    state.searchPlaceholder = elSearchPh.value;
    state.perPage = parseInt(elPerPage.value,10) || 6;
    /* Metin etiketleri */
    var labelFields = ['allLabel','noResultsText','sidebarAuthorName','sidebarAuthorRole','sidebarAuthorBio','allPostsLabel','categoryTitle','latestPostsTitle','tagsTitle','relatedTitle'];
    labelFields.forEach(function(k) { var el = document.getElementById('blog-lbl-' + k); if (el) state[k] = el.value; });
    persist(function(ok) {
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-light fa-floppy-disk"></i> Kaydet';
      refreshCategorySelect(selected() ? selected().category : '');
      ok ? toast('Sayfa ayarları kaydedildi', 'check') : toast('Kayıt hatası!', 'triangle-exclamation');
    });
  });

  elSearch.addEventListener('input', function() { state.search = elSearch.value; renderList(); });

  /* Kopyala modal */
  document.getElementById('blog-copy-to-langs-btn').addEventListener('click', openCopyModal);
  document.getElementById('copy-modal-cancel').addEventListener('click', closeCopyModal);
  document.getElementById('copy-modal-confirm').addEventListener('click', executeCopy);
  document.getElementById('blog-copy-modal').addEventListener('click', function(e) {
    if (e.target === this) closeCopyModal();
  });

  /* Ctrl+S */
  document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey||e.metaKey) && e.key === 's') { e.preventDefault(); savePost(); }
    if (e.key === 'Escape') closeCopyModal();
  });

  /* ── İlk yükleme ── */
  bindEditor();
  renderPage();
  renderList();
  renderEditor();
  initImageDz();

  if (window.admApi) {
    window.admApi.loadSection(getKey()).then(function(d) {
      if (d) {
        var cat = d.categories;
        if (!Array.isArray(cat)) cat = typeof cat === 'string' ? cat.split(',').map(function(x){ return x.trim(); }).filter(Boolean) : defaultState().categories;
        state = Object.assign(defaultState(), d, { categories: cat, posts: (d.posts||[]).map(function(p) { var dp = defaultPost(p); if (!Array.isArray(dp.tags)) dp.tags = typeof dp.tags === 'string' ? dp.tags.split(',').map(function(t){return t.trim();}).filter(Boolean) : []; return dp; }) });
        if (!state.selectedId && state.posts[0]) state.selectedId = state.posts[0].id;
        reconcileCategories(); /* Yazılardaki eksik kategorileri listeye ekle */
      }
      return loadAllLangIds();
    }).then(function() {
      imageDz = null;
      renderPage(); renderList(); renderEditor(); initImageDz();
      bootstrapMissingSkeletons(); /* Eksik dil iskeletlerini otomatik tamamla */
    });
    loadEnPosts(); /* EN başlıkları önceden yükle — SEO URL önizlemesi için */
  } else {
    loadAllLangIds().then(function() { renderList(); renderLangStatusBar(); });
  }

  /* Dil değişimi */
  window.addEventListener('adm-lang-beforesave', function() { persist(); });
  window.addEventListener('adm-langchange', function() {
    if (window.admApi) {
      window.admApi.loadSection(getKey()).then(function(d) {
        if (d) {
          var cat = d.categories;
          if (!Array.isArray(cat)) cat = typeof cat === 'string' ? cat.split(',').map(function(x){ return x.trim(); }).filter(Boolean) : defaultState().categories;
          state = Object.assign(defaultState(), d, { categories: cat, posts: (d.posts||[]).map(function(p) { var dp = defaultPost(p); if (!Array.isArray(dp.tags)) dp.tags = typeof dp.tags === 'string' ? dp.tags.split(',').map(function(t){return t.trim();}).filter(Boolean) : []; return dp; }) });
          reconcileCategories(); /* Yazılardaki eksik kategorileri listeye ekle */
        } else { state = defaultState(); }
        if (!state.selectedId && state.posts[0]) state.selectedId = state.posts[0].id;
        return loadAllLangIds();
      }).then(function() {
        imageDz = null; renderPage(); renderList(); renderEditor(); initImageDz();
        bootstrapMissingSkeletons(); /* Dil değişince eksik iskeletleri tamamla */
      });
      loadEnPosts(); /* Dil değişince EN önbelleği tazele */
    } else {
      state = load();
      if (!state.selectedId && state.posts[0]) state.selectedId = state.posts[0].id;
      imageDz = null;
      loadAllLangIds().then(function() { renderPage(); renderList(); renderEditor(); initImageDz(); });
    }
  });

})();
</script>
</body>
</html>
