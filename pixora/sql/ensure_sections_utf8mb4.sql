-- İsteğe bağlı: sections.data uzun metinler (TR/AR özetleri) için utf8mb4 garantisi.
-- Tablo zaten LONGTEXT + utf8mb4 ise hata verebilir; o zaman bu dosyayı atlayın.
-- Kullanım: mysql -u USER -p DATABASE < ensure_sections_utf8mb4.sql

ALTER TABLE `sections`
  MODIFY `data` LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
