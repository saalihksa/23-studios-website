<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../includes/portfolio-section-helpers.php';

/**
 * Hedef dildeki projeler için ID haritası — admin `p_12` ile DB’de `12` veya `p-12` gibi farklı
 * yazımlar senkron sırasında eşleşmezse satır "yeni" sanılır ve boş iskeletle değiştirilir (TR/AR içerik kaybı).
 */
function px_portfolio_dst_index_rows(array $projects): array
{
    $map = [];
    foreach ($projects as $ep) {
        if (!is_array($ep)) {
            continue;
        }
        $norm = px_portfolio_norm_id($ep['id'] ?? null);
        if ($norm === '') {
            continue;
        }
        $keys = [$norm];
        if (preg_match('/^p[_-]?(\d+)$/i', $norm, $m)) {
            $keys[] = $m[1];
            $keys[] = 'p_' . $m[1];
        }
        if (ctype_digit($norm)) {
            $keys[] = 'p_' . $norm;
        }
        $keys = array_unique($keys);
        foreach ($keys as $k) {
            if (!isset($map[$k])) {
                $map[$k] = $ep;
            }
        }
    }

    return $map;
}

function px_portfolio_lookup_dst_row(array $map, string $srcNormId): ?array
{
    if (isset($map[$srcNormId])) {
        return $map[$srcNormId];
    }
    if (preg_match('/^p[_-]?(\d+)$/i', $srcNormId, $m)) {
        foreach ([$m[1], 'p_' . $m[1]] as $k) {
            if (isset($map[$k])) {
                return $map[$k];
            }
        }
    }
    if (ctype_digit($srcNormId) && isset($map['p_' . $srcNormId])) {
        return $map['p_' . $srcNormId];
    }

    return null;
}

/**
 * TR/AR kaydında slug’ı asla yerel başlıktan türetilmiş değerle tutma — tek kaynak EN satırı.
 * EN kaydı: istemciden gelen slug kullanılır (canonical).
 */
function px_apply_en_canonical_slugs_to_projects(array &$data, PDO $db, string $sectionKey, string $sourceLang): void
{
    if ($sourceLang === 'en') {
        return;
    }
    if (!isset($data['projects']) || !is_array($data['projects'])) {
        return;
    }

    $stmt = $db->prepare('SELECT `data` FROM `sections` WHERE section_key = ? AND lang = ? LIMIT 1');
    $stmt->execute([$sectionKey, 'en']);
    $row = $stmt->fetch();
    if (!$row) {
        return;
    }

    $enData = json_decode($row['data'], true);
    if (!is_array($enData) || empty($enData['projects']) || !is_array($enData['projects'])) {
        return;
    }

    $slugById = [];
    foreach ($enData['projects'] as $ep) {
        $eid = px_portfolio_norm_id($ep['id'] ?? null);
        if ($eid !== '' && !empty($ep['slug']) && is_string($ep['slug'])) {
            $slugById[$eid] = $ep['slug'];
        }
    }

    foreach ($data['projects'] as &$p) {
        $id = px_portfolio_norm_id($p['id'] ?? null);
        if ($id !== '' && isset($slugById[$id])) {
            $p['slug'] = $slugById[$id];
        }
    }
    unset($p);
}

/** Güvenli derin kopya — PHP dizilerinde iç içe referans sızıntısını keser */
function px_portfolio_deep_clone(mixed $data): mixed
{
    if (!is_array($data)) {
        return $data;
    }
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return $data;
    }
    $copy = json_decode($json, true);

    return is_array($copy) ? $copy : $data;
}

/**
 * Hedef dilde henüz satır yokken kaynak projeyi ekle — metin alanları boş (sızma yok).
 * Kapak / banner yolu dil bağımsız kalır.
 */
function px_portfolio_structure_only_for_other_lang(array $src, string $sectionKey): array
{
    $backLink = $sectionKey === 'indiesync' ? '/indiesync' : '/projects';
    $backText = $sectionKey === 'indiesync' ? 'All IndieSync Games' : 'All Projects';
    $detail = isset($src['detail']) && is_array($src['detail']) ? $src['detail'] : [];
    $cover = $src['cover'] ?? '';
    $banner = isset($detail['banner']) && (string) $detail['banner'] !== '' ? (string) $detail['banner'] : (string) $cover;

    return [
        'id'         => $src['id'] ?? '',
        'name'       => '',
        'cardTitle'  => '',
        'slug'       => $src['slug'] ?? '',
        'cover'      => $cover,
        'categories' => [],
        'detail'     => [
            'title'      => '',
            'banner'     => $banner,
            'client'     => '',
            'service'    => '',
            'language'   => '',
            'year'       => (string) ($detail['year'] ?? ''),
            'summary1'   => '',
            'summary2'   => '',
            'bullets'    => [],
            'stepsTitle' => '',
            'steps'      => [],
            'backLink'   => (string) ($detail['backLink'] ?? $backLink),
            'backText'   => (string) ($detail['backText'] ?? $backText),
        ],
    ];
}

/**
 * px_sync_portfolio_structure_across_langs içinde: hedef dildeki proje satırına yalnızca yapı güncellenir.
 * name, cardTitle, detail (ve alt alanları) asla $srcRow'dan alınmaz — aksi halde son kaydeden dilin
 * paragrafları diğer dil satırlarına yazılabilir (PHP dizisi / kopya sınırı durumlarında).
 */
function px_portfolio_merge_for_sync(array $dstRow, array $srcRow, string $sourceLang): array
{
    $json = json_encode($dstRow, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $out = ($json !== false) ? json_decode($json, true) : null;
    if (!is_array($out)) {
        $out = px_portfolio_deep_clone($dstRow);
    }
    if (!is_array($out)) {
        $out = $dstRow;
    }

    if (array_key_exists('cover', $srcRow)) {
        $out['cover'] = $srcRow['cover'];
    }
    if ($sourceLang === 'en' && isset($srcRow['categories']) && is_array($srcRow['categories'])) {
        $cats = json_encode($srcRow['categories'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $out['categories'] = ($cats !== false)
            ? array_values((array) json_decode($cats, true))
            : array_values(px_portfolio_deep_clone($srcRow['categories']));
    }
    if ($sourceLang === 'en' && !empty($srcRow['slug']) && is_string($srcRow['slug'])) {
        $out['slug'] = $srcRow['slug'];
    }
    if (array_key_exists('id', $dstRow)) {
        $out['id'] = $dstRow['id'];
    }

    return $out;
}

/**
 * Projeler / IndieSync: ekip üyeleri gibi liste YAPISI tüm dillere yazılır; metinler hedefte korunur.
 * Senkron: sıra, kapak; kategori ve slug yalnızca kaynak EN iken hedefe yazılır (TR/AR kaydı tüm dillere metin sızdırmaz).
 * TR/AR satırlarında slug sonrası px_apply_en_canonical_slugs ile EN ile hizalanır.
 */
function px_sync_portfolio_structure_across_langs(string $sectionKey, array $srcData, PDO $db, string $sourceLang): void
{
    if (!isset($srcData['projects']) || !is_array($srcData['projects'])) {
        return;
    }

    $srcById = [];
    $srcOrder = [];
    foreach ($srcData['projects'] as $p) {
        if (!is_array($p)) {
            continue;
        }
        $id = px_portfolio_norm_id($p['id'] ?? null);
        if ($id === '') {
            continue;
        }
        $srcById[$id] = $p;
        $srcOrder[] = $id;
    }
    if ($srcOrder === []) {
        return;
    }

    $stmtGet = $db->prepare('SELECT `data` FROM `sections` WHERE section_key = ? AND lang = ? ORDER BY id DESC LIMIT 1');
    $stmtUpsert = $db->prepare(
        'INSERT INTO `sections` (section_key, lang, `data`)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE `data` = VALUES(`data`), updated_at = NOW()'
    );

    foreach (VALID_LANGS as $otherLang) {
        if ($otherLang === $sourceLang) {
            continue;
        }

        $stmtGet->execute([$sectionKey, $otherLang]);
        $existingRow = $stmtGet->fetch();

        if ($existingRow) {
            $existingData = json_decode($existingRow['data'], true);
            if (!is_array($existingData)) {
                $existingData = [];
            }

            $dstMap = px_portfolio_dst_index_rows($existingData['projects'] ?? []);

            $merged = [];
            foreach ($srcOrder as $id) {
                $src = $srcById[$id];
                $dstHit = px_portfolio_lookup_dst_row($dstMap, $id);
                if ($dstHit !== null) {
                    $merged[] = px_portfolio_merge_for_sync($dstHit, $src, $sourceLang);
                } else {
                    /* Asla tüm $src (TR/AR metinleri) diğer dile yazılmasın */
                    $merged[] = px_portfolio_structure_only_for_other_lang($src, $sectionKey);
                }
            }

            $existingData['projects'] = $merged;
            if ($otherLang !== 'en') {
                px_apply_en_canonical_slugs_to_projects($existingData, $db, $sectionKey, $otherLang);
            }
            $syncJson = json_encode($existingData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $stmtUpsert->execute([$sectionKey, $otherLang, $syncJson]);
        } else {
            /* Yeni dil satırı: kaynak dilin paragrafları/hero’su kopyalanmaz */
            $toSave = px_portfolio_deep_clone($srcData);
            if (!is_array($toSave)) {
                $toSave = $srcData;
            }
            if (isset($toSave['projects']) && is_array($toSave['projects'])) {
                foreach ($toSave['projects'] as $i => $pp) {
                    if (is_array($pp)) {
                        $toSave['projects'][$i] = px_portfolio_structure_only_for_other_lang($pp, $sectionKey);
                    }
                }
            }
            $toSave['hero'] = [
                'text'  => '',
                'stat1' => ['num' => '', 'label' => ''],
                'stat2' => ['num' => '', 'label' => ''],
            ];
            $toSave['moreBtnText'] = '';
            if ($otherLang !== 'en') {
                px_apply_en_canonical_slugs_to_projects($toSave, $db, $sectionKey, $otherLang);
            }
            $stmtUpsert->execute([
                $sectionKey,
                $otherLang,
                json_encode($toSave, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);
        }
    }
}

/**
 * GET  /api/section.php?key=contact&lang=en     — Bölüm verisini getir
 * POST /api/section.php                          — Bölüm verisini kaydet
 *   body: { "key": "contact", "lang": "en", "data": { ... } }
 */

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');

    $key  = trim($_GET['key'] ?? '');
    $lang = getLang();
    if (!$key) jsonError('key parametresi gerekli');

    $db = getDB();
    $stmt = $db->prepare('SELECT `data` FROM `sections` WHERE section_key = ? AND lang = ? ORDER BY id DESC LIMIT 1');
    $stmt->execute([$key, $lang]);
    $row = $stmt->fetch();

    if ($row) {
        $decoded = json_decode($row['data'], true);
        if (is_array($decoded) && ($key === 'projects' || $key === 'indiesync')) {
            px_portfolio_strip_admin_state($decoded);
        }
        jsonResponse(['ok' => true, 'data' => $decoded]);
    }

    jsonResponse(['ok' => true, 'data' => null]);
}

if ($method === 'POST') {
    $body = getJsonBody();
    $key  = trim($body['key'] ?? '');
    /* Dil: önce JSON gövde, yoksa ?lang= (GET) — bazı ortamlarda gövde dil alanı kaybolabiliyor */
    $langBody = isset($body['lang']) ? trim((string) $body['lang']) : '';
    if (in_array($langBody, VALID_LANGS, true)) {
        $lang = $langBody;
    } else {
        $lang = getLang();
    }
    if (!in_array($lang, VALID_LANGS, true)) {
        jsonError('Geçersiz dil — JSON içinde "lang" veya istek URL\'sinde ?lang=tr|en|ar gerekli');
    }
    $data = $body['data'] ?? null;

    if (!$key)  jsonError('key alanı gerekli');
    if ($data === null) jsonError('data alanı gerekli');

    $db = getDB();

    if (($key === 'indiesync' || $key === 'projects') && is_array($data)) {
        if (isset($data['projects']) && is_array($data['projects'])) {
            px_apply_en_canonical_slugs_to_projects($data, $db, $key, $lang);
        }
        px_portfolio_strip_admin_state($data);
    }

    $jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
    if (defined('JSON_INVALID_UTF8_SUBSTITUTE')) {
        $jsonFlags |= JSON_INVALID_UTF8_SUBSTITUTE;
    }
    $jsonStr = json_encode($data, $jsonFlags);
    if ($jsonStr === false) {
        jsonError('Veri JSON’a çevrilemedi — metinlerde geçersiz UTF-8 olabilir veya yapı çok büyük');
    }
    $stmt = $db->prepare(
        'INSERT INTO `sections` (section_key, lang, `data`)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE `data` = VALUES(`data`), updated_at = NOW()'
    );
    $stmt->execute([$key, $lang, $jsonStr]);

    error_log('[pixora] POST ' . $key . '/' . $lang . ' | affected=' . $stmt->rowCount()
        . ' | bytes=' . strlen($jsonStr)
        . (($key === 'projects' || $key === 'indiesync') && isset($data['projects'][0]['detail'])
            ? ' | p0.summary1=' . json_encode($data['projects'][0]['detail']['summary1'] ?? '')
            : ''));

    if (($key === 'projects' || $key === 'indiesync') && isset($data['projects']) && is_array($data['projects'])) {
        try {
            px_sync_portfolio_structure_across_langs($key, $data, $db, $lang);
        } catch (Throwable $syncErr) {
            /* Yapı senkronu başarısız olsa bile asıl kayıt zaten gerçekleşti;
               hata loglanır ama istemciye ok:true dönülür. */
            error_log('[pixora/section.php] sync error (' . $key . '/' . $lang . '): ' . $syncErr->getMessage());
        }
    }

    /* home: projectsSection.rows dil bağımsız — tüm dillere senkronize et */
    if ($key === 'home' && isset($data['projectsSection']) && is_array($data['projectsSection'])) {
        $projSection = $data['projectsSection'];
        $stmtOther = $db->prepare('SELECT lang, `data` FROM `sections` WHERE section_key = ? AND lang != ?');
        $stmtOther->execute([$key, $lang]);
        while ($row = $stmtOther->fetch()) {
            $otherData = json_decode($row['data'], true);
            if (is_array($otherData)) {
                $otherData['projectsSection'] = $projSection;
                $otherJson = json_encode($otherData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $stmtUp = $db->prepare('UPDATE `sections` SET `data` = ?, updated_at = NOW() WHERE section_key = ? AND lang = ?');
                $stmtUp->execute([$otherJson, $key, $row['lang']]);
            }
        }
    }

    /* ── team: üye YAPISI tüm dillere senkronize edilir; İÇERİK korunur ──────
     *
     * Senkronize edilenler (dil bağımsız):
     *   id, badge, image — kimlik ve görsel
     *   Üye listesinin sırası ve uzunluğu
     *
     * Korunanlar (dile özel):
     *   name, role, desc — her dilin kendi çevirisi
     *   hero metinler (sectionLabel, heroLine1, heroHighlight, heroLine2)
     *
     * Davranışlar:
     *   Yeni üye eklendi → diğer dillere de eklenir (içerik mevcut dilden kopyalanır,
     *                       kullanıcı o dilde çevirebilir)
     *   Üye silindi      → tüm dillerden silinir
     *   Üye sıralandı    → tüm dillerde aynı sıra uygulanır
     *   İsim/rol/açıklama değişti → SADECE düzenlenen dilde değişir
     * ─────────────────────────────────────────────────────────────────────── */
    if ($key === 'team' && isset($data['members']) && is_array($data['members'])) {
        $srcMembers = $data['members'];

        /* Kaynak üyelerin ID→member haritası */
        $srcById = [];
        foreach ($srcMembers as $m) {
            if (!empty($m['id'])) $srcById[$m['id']] = $m;
        }
        /* Kaynak sırası: ID dizisi */
        $srcOrder = array_keys($srcById);

        $stmtGet = $db->prepare(
            'SELECT `data` FROM `sections` WHERE section_key = ? AND lang = ? LIMIT 1'
        );
        $stmtUp  = $db->prepare(
            'UPDATE `sections` SET `data` = ?, updated_at = NOW()
             WHERE section_key = ? AND lang = ?'
        );
        $stmtIns = $db->prepare(
            'INSERT INTO `sections` (section_key, lang, `data`) VALUES (?, ?, ?)'
        );

        foreach (VALID_LANGS as $otherLang) {
            if ($otherLang === $lang) continue;

            $stmtGet->execute([$key, $otherLang]);
            $existingRow = $stmtGet->fetch();

            if ($existingRow) {
                $existingData = json_decode($existingRow['data'], true);
                if (!is_array($existingData)) $existingData = [];

                /* Hedef dildeki mevcut üyeler: ID → member */
                $dstById = [];
                foreach (($existingData['members'] ?? []) as $m) {
                    if (!empty($m['id'])) $dstById[$m['id']] = $m;
                }

                /* Yeni sıralı üye listesini oluştur */
                $merged = [];
                foreach ($srcOrder as $id) {
                    $src = $srcById[$id];
                    if (isset($dstById[$id])) {
                        /* Mevcut üye: yapısal alanları güncelle, çeviriyi KORU */
                        $dst = $dstById[$id];
                        $dst['badge'] = $src['badge'] ?? $dst['badge'];
                        $dst['image'] = $src['image'] ?? $dst['image'];
                        /* name/role/desc → DOKUNMA (dilin kendi çevirisi) */
                        $merged[] = $dst;
                    } else {
                        /* Yeni üye: kaynak dilden kopyala (kullanıcı sonra çevirir) */
                        $merged[] = $src;
                    }
                    /* $dstById'de olup $srcOrder'da olmayan → SİLİNMİŞ, ekleme */
                }

                $existingData['members'] = $merged;
                $stmtUp->execute([
                    json_encode($existingData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    $key,
                    $otherLang
                ]);
            } else {
                /* Bu dil için henüz DB satırı yok: tümünü kopyala (başlangıç noktası) */
                $stmtUpsert->execute([
                    $key,
                    $otherLang,
                    json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                ]);
            }
        }
    }

    /* projects / indiesync: yapı (id/sıra/kapak/kategori) px_sync_portfolio_structure_across_langs ile ekip gibi tüm dillere; metinler korunur. */

    // İngilizce içerik güncellendiyse Google ve Bing'e sitemap bildirimi gönder
    if ($lang === 'en') {
        require_once __DIR__ . '/../includes/seo-helpers.php';
        pingSitemapGoogle();
    }

    jsonResponse(['ok' => true]);
}

jsonError('Method not allowed', 405);
