-- ─────────────────────────────────────────────────────────────────────────────
-- fix_duplicate_sections.sql
--
-- Sorun: sections tablosunda UNIQUE KEY (section_key, lang) yoksa her kayıt
--        INSERT yapar; ON DUPLICATE KEY UPDATE hiç çalışmaz; eski (boş) satırlar
--        birikir ve siteye yansıyan veriyi maskeler.
--
-- Adımlar:
--  1. Her (section_key, lang) için EN SON satır (MAX id) dışındakileri sil.
--  2. UNIQUE KEY yoksa ekle — bundan sonra INSERT ... ON DUPLICATE KEY UPDATE
--     doğru çalışır.
--
-- ÇALIŞTIRMADAN ÖNCE: mysqldump ile sections tablosunu yedekleyin!
-- ─────────────────────────────────────────────────────────────────────────────

-- 1. Duplicate satırları sil (her çift için yalnızca MAX(id) bırak)
DELETE s
FROM `sections` s
WHERE s.id NOT IN (
    SELECT max_id FROM (
        SELECT MAX(id) AS max_id
        FROM `sections`
        GROUP BY section_key, lang
    ) AS keep
);

-- 2. UNIQUE KEY eksikse ekle (zaten varsa hata vermez)
SET @idx_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME   = 'sections'
      AND INDEX_NAME   = 'uq_section_lang'
);

SET @sql = IF(
    @idx_exists = 0,
    'ALTER TABLE `sections` ADD UNIQUE KEY `uq_section_lang` (`section_key`, `lang`)',
    'SELECT ''UNIQUE KEY zaten var'' AS info'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Doğrulama: her (section_key, lang) için kaç satır var?
SELECT section_key, lang, COUNT(*) AS row_count
FROM `sections`
GROUP BY section_key, lang
HAVING COUNT(*) > 1;
-- Bu sorgu sonuç döndürmüyorsa duplicate kalmamış demektir.
