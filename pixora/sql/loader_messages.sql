-- ============================================================
-- Loader Mesajları — sections tablosu
-- Her dil için (en, tr, ar) sayfa bazlı loader yazıları
-- UNIQUE KEY: (section_key, lang) → varsa günceller, yoksa ekler
-- ============================================================

INSERT INTO `sections` (`section_key`, `lang`, `data`, `updated_at`) VALUES
('loader', 'en', '{"messages":{"home":"Welcome to 23 Studios","about":"Discover our story","services":"Explore our services","projects":"Our latest work","indiesync":"Indie spirit in Turkish","team":"Meet the team","blog":"Insights & industry news","contact":"Get in touch with us"}}', NOW()),
('loader', 'tr', '{"messages":{"home":"Lokal dünyaya hoşgeldiniz","about":"23 Studios hakkında her şey","services":"Hizmetlerimizi keşfedin","projects":"Bu kadar oyunu gerçekten oynadık","indiesync":"Indie ruhunu Türkçeye taşıyoruz","team":"Ekibimizle tanışın","blog":"Güncel haberler ve oyun ipuçları","contact":"İletişime geçelim"}}', NOW()),
('loader', 'ar', '{"messages":{"home":"مرحبا بكم في 23 Studios","about":"اكتشف قصتنا","services":"استكشف خدماتنا","projects":"أحدث أعمالنا","indiesync":"روح الإندي بالتركية","team":"تعرف على فريقنا","blog":"آخر الأخبار والنصائح","contact":"تواصل معنا"}}', NOW())
ON DUPLICATE KEY UPDATE `data` = VALUES(`data`), `updated_at` = NOW();
