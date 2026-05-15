-- ============================================================
-- 23 Studios — Navigation Türkçe Slug Temizleme
-- Bu sorgu navigation section'daki linkServices, linkContact vb.
-- eski Türkçe değerleri temizler ve doğru İngilizce değerleri koyar.
--
-- Çalıştırma:
--   mysql -u hezarfe3_23_user -p hezarfe3_23studios < fix_nav_slugs.sql
-- ============================================================

USE `hezarfe3_23studios`;

-- Navigation bölümündeki linkServices, linkContact gibi alanları düzelt
-- (Her dil için çalışır: tr, en, ar)
UPDATE `sections`
SET `data` = JSON_SET(
    JSON_REMOVE(`data`,
        '$.linkHome',
        '$.linkAbout',
        '$.linkServices',
        '$.linkProjects',
        '$.linkIndiesync',
        '$.linkTeam',
        '$.linkBlog',
        '$.linkContact',
        '$.homeLink'
    ),
    '$.linkServicesFixed', 'services',
    '$.linkContactFixed',  'contact'
)
WHERE `section_key` = 'navigation'
  AND JSON_VALID(`data`) = 1;

-- Daha temiz bir yaklaşım: tüm navigation kayıtlarını temizle
-- (linkXxx alanları sadece admin panelinde zaten kaldırıldı)
-- Bu sorgu JSON verisi geçerli olan tüm navigation kayıtlarında
-- eski link alanlarını kaldırır:
UPDATE `sections`
SET `data` = JSON_REMOVE(
    `data`,
    '$.linkHome',
    '$.linkAbout',
    '$.linkServices',
    '$.linkProjects',
    '$.linkIndiesync',
    '$.linkTeam',
    '$.linkBlog',
    '$.linkContact',
    '$.homeLink',
    '$.linkServicesFixed',
    '$.linkContactFixed'
)
WHERE `section_key` = 'navigation'
  AND JSON_VALID(`data`) = 1;

SELECT 'Navigation slug temizleme tamamlandı.' AS result;
