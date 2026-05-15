-- ============================================================
-- 23 Studios — EN (İngilizce) Veri Düzeltme Migrasyonu
-- Bu dosyayı phpMyAdmin'de hezarfe3_23studios veritabanında çalıştırın.
-- seed.sql daha önce studios23 adlı yanlış DB'ye çalıştırılmıştı;
-- bu dosya İngilizce seed verilerini doğru DB'ye ekler.
-- ============================================================

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
USE `hezarfe3_23studios`;

-- ─── CONTACT (EN) ────────────────────────────────────────────
INSERT INTO `sections` (`section_key`, `lang`, `data`) VALUES
('contact', 'en', JSON_OBJECT(
  'heroLabel',      'contact us',
  'heroScrollText', 'Scroll to explore',
  'heroTitle',      'Let''s Talk About Your Next Project',
  'heroDesc',       'Ready to bring your game to players around the world? Get in touch with our team to discuss your localization needs.',
  'email',          'info@23studios.com',
  'phone',          '+90 555 123 45 67',
  'address',        'Istanbul, Turkey',
  'maps',           '',
  'responseText',   'We aim to respond within 24 hours'
))
ON DUPLICATE KEY UPDATE `data` = VALUES(`data`);

-- ─── NAVIGATION (EN) ─────────────────────────────────────────
INSERT INTO `sections` (`section_key`, `lang`, `data`) VALUES
('navigation', 'en', JSON_OBJECT(
  'logoLight',    '',
  'logoLightSrc', '',
  'logoDark',     '',
  'logoDarkSrc',  '',
  'favicon',      '',
  'faviconSrc',   '',
  'homeLink',     'index',
  'linkHome',     'index',
  'linkAbout',    'about',
  'linkServices', 'services',
  'linkProjects', 'projects',
  'linkIndiesync','indiesync',
  'linkTeam',     'team',
  'linkBlog',     'blog',
  'linkContact',  'contact',
  'ocGreeting',   'Hello there!',
  'ocCtaText',    'Get in touch',
  'ocLead',       'We are 23 Studios — Turkey''s premier game localization studio.',
  'ocDesc',       'From AAA titles to indie gems, we bring your game to players with quality that exceeds expectations.',
  'ocFeatures',   '700+ Games Localized\n15+ Years Experience\nNative Linguists\nFull-Service Studio',
  'ocEmail',      'info@23studios.com',
  'ocPhone',      '+90 555 123 45 67',
  'ocInstagram',  'https://www.instagram.com/23studiostr/',
  'ocLinkedin',   'https://www.linkedin.com/company/23-studios',
  'ocTwitter',    'https://x.com/23StudiosTR',
  'navLabels',    JSON_OBJECT(
    'home',     'Home',
    'about',    'About',
    'services', 'Services',
    'projects', 'Projects',
    'indiesync','IndieSync',
    'team',     'Team',
    'blog',     'Blog',
    'contact',  'Contact'
  )
))
ON DUPLICATE KEY UPDATE `data` = VALUES(`data`);

-- ─── FOOTER (EN) ─────────────────────────────────────────────
INSERT INTO `sections` (`section_key`, `lang`, `data`) VALUES
('footer', 'en', JSON_OBJECT(
  'slogan',     'Making games speak every language',
  'instagram',  'https://www.instagram.com/23studiostr/',
  'linkedin',   'https://www.linkedin.com/company/23-studios',
  'twitter',    'https://x.com/23StudiosTR',
  'qlHome',     'index',
  'qlAbout',    'about',
  'qlServices', 'services',
  'qlProjects', 'projects',
  'qlTeam',     'team',
  'qlBlog',     'blog',
  'qlContact',  'contact',
  'email',      'info@23studios.com',
  'phone',      '+90 555 123 45 67',
  'address',    'Istanbul, Turkey',
  'copyright',  '23 Studios',
  'legal',      'All rights reserved.',
  'marquee',    'Game Localization, Voice-Over Production, Localization QA, Cultural Adaptation, Marketing Localization, Audio Production, 15+ Years Experience, 700+ Games Shipped'
))
ON DUPLICATE KEY UPDATE `data` = VALUES(`data`);

-- ─── SEO (EN) ────────────────────────────────────────────────
INSERT INTO `sections` (`section_key`, `lang`, `data`) VALUES
('seo', 'en', CAST('{"siteName":"23 Studios","canonical":"https://www.23studios.com/","defaultDesc":"Professional game localization, voice-over production and LQA services for AAA and indie game studios.","ogImage":"","ogImageSrc":"","gaId":"","gsc":"","headCode":"","pages":{"home":{"title":"23 Studios | Game Localization & Voice-Over Production","desc":"Professional game localization, voice-over production and LQA services.","ogTitle":"","ogImg":"","keywords":"game localization, voice-over, LQA, 23 Studios"},"projects":{"title":"Projects | 23 Studios","desc":"Explore our 700+ game localization projects.","ogTitle":"","ogImg":"","keywords":"game projects, portfolio, localization"},"services":{"title":"Services | 23 Studios","desc":"Full-service game localization: translation, voice-over, LQA, project management.","ogTitle":"","ogImg":"","keywords":"game localization services, voice-over, LQA"},"blog":{"title":"Blog | 23 Studios","desc":"Industry insights and tips from the 23 Studios team.","ogTitle":"","ogImg":"","keywords":"game localization blog, tips, industry news"},"team":{"title":"Team | 23 Studios","desc":"Meet the 23 Studios team.","ogTitle":"","ogImg":"","keywords":"23 Studios team, localization experts"},"contact":{"title":"Contact | 23 Studios","desc":"Get in touch with 23 Studios.","ogTitle":"","ogImg":"","keywords":"contact 23 Studios"},"about":{"title":"About | 23 Studios","desc":"Learn about 23 Studios — game localization since 2009.","ogTitle":"","ogImg":"","keywords":"about 23 Studios"},"indiesync":{"title":"IndieSync | 23 Studios","desc":"AAA-quality localization for indie developers.","ogTitle":"","ogImg":"","keywords":"indie game localization"}}}' AS JSON))
ON DUPLICATE KEY UPDATE `data` = VALUES(`data`);

-- ─── SERVICES (EN) ───────────────────────────────────────────
INSERT INTO `sections` (`section_key`, `lang`, `data`) VALUES
('services', 'en', CAST('{"heroTitle":"Making Your Game Feel Native","heroSubtitle":"Our Services","heroCtaText":"See Our Work","heroCtaLink":"projects","navbarItems":"Text Localization\nVoice-Over Production\nLocalization QA\nProject Management\nMarketing Localization\nCultural Consultation","services":[{"id":"s_seed_1","title":"Text Localization","tagline":"Every line, every menu, every UI element — native.","p1":"Every line of dialogue, every UI element, every subtitle — localized by native linguists who actually play your game before they translate it.","p2":"We work closely with your narrative and design teams to keep tone, lore, and humor intact while making them feel truly local.","categories":"UI & dialogue translation\nPlatform guideline compliance\nTerminology management\nMulti-language support\nConsole & PC builds","img1":"assets/img/service/service-text-localization.png","img2":"assets/img/service/service-voice-over.png"},{"id":"s_seed_2","title":"Voice-Over Production","tagline":"AAA-quality voice acting for your worlds.","p1":"Casting, directing, recording, editing, and mixing — all handled by a team that lives and breathes dubbing.","p2":"We make sure every character sounds like they belong in your universe.","categories":"Cast & voice direction\nStudio recording & editing\nLip-sync & timing\nTrailer & marketing VO\nMulti-studio collaboration","img1":"assets/img/service/service-voice-over.png","img2":"assets/img/service/service-qa.png"},{"id":"s_seed_3","title":"Localization QA","tagline":"We play, we break, we polish.","p1":"We play through your game and catch every issue — from text overflow to wrong context translations.","p2":"Linguistic QA, functional testing, compliance checks.","categories":"Linguistic Testing\nFunctional QA\nCompliance Testing\nText Overflow Detection\nContext Verification\nBug Reporting","img1":"assets/img/service/service-qa.png","img2":"assets/img/service/service-project-management.png"},{"id":"s_seed_4","title":"Project Management","tagline":"One point of contact for everything.","p1":"Our project managers keep everything running smoothly from kickoff to final delivery.","p2":"","categories":"Timeline Planning\nTeam Coordination\nClient Communication\nDelivery & Handoff\nVendor Management","img1":"assets/img/service/service-project-management.png","img2":"assets/img/service/service-text-localization.png"},{"id":"s_seed_5","title":"Marketing Localization","tagline":"Make your launch land with impact.","p1":"Your game marketing should hit as hard in any language. We adapt trailers, store pages, ad copy, and social content.","p2":"","categories":"Store Page Localization\nTrailer & Video Subtitling\nSocial Media Content\nPress Kit Localization\nCampaign Messaging","img1":"assets/img/service/service-marketing.png","img2":"assets/img/service/service-cultural.png"},{"id":"s_seed_6","title":"Cultural Consultation","tagline":"Avoid pitfalls, earn trust.","p1":"From character names to quest lines, we help you avoid cultural pitfalls and make players feel truly seen.","p2":"","categories":"Cultural risk review\nThematic & content checks\nMarket expectations insight\nOn-call consultancy\nNaming & lore support","img1":"assets/img/service/service-cultural.png","img2":"assets/img/service/service-marketing.png"}],"selectedId":null}' AS JSON))
ON DUPLICATE KEY UPDATE `data` = VALUES(`data`);

-- ─── TEAM (EN) ───────────────────────────────────────────────
INSERT INTO `sections` (`section_key`, `lang`, `data`) VALUES
('team', 'en', CAST('{"members":[{"id":"m_seed_1","badge":"#01","name":"Ali Kaya","role":"Senior Localization Manager","desc":"15+ years shaping game localization. Native linguist, gamer at heart.","image":"assets/img/team/team-1.jpg","imageSrc":""},{"id":"m_seed_2","badge":"#02","name":"Selin Arslan","role":"Voice Director & Audio Engineer","desc":"Brings characters to life with exceptional casting and direction skills.","image":"assets/img/team/team-2.jpg","imageSrc":""},{"id":"m_seed_3","badge":"#03","name":"Burak Demir","role":"Localization QA Lead","desc":"Ensures the highest quality through meticulous linguistic and functional testing.","image":"assets/img/team/team-3.jpg","imageSrc":""},{"id":"m_seed_4","badge":"#04","name":"Zeynep Yilmaz","role":"Cultural Consultant","desc":"Specializes in cultural sensitivity and authentic localization.","image":"assets/img/team/team-4.jpg","imageSrc":""},{"id":"m_seed_5","badge":"#05","name":"Emre Celik","role":"Marketing Localization Specialist","desc":"Crafts compelling marketing content that resonates with gamers.","image":"assets/img/team/team-5.jpg","imageSrc":""}],"selectedId":null,"search":""}' AS JSON))
ON DUPLICATE KEY UPDATE `data` = VALUES(`data`);

-- ─── HOME_TESTIMONIALS (EN) ──────────────────────────────────
INSERT INTO `sections` (`section_key`, `lang`, `data`)
SELECT 'home_testimonials', 'en', `data` FROM `sections`
WHERE section_key = 'home_testimonials' AND lang = 'tr'
ON DUPLICATE KEY UPDATE `data` = `data`;

-- ─── HOME_BLOG_FEATURED (EN) ─────────────────────────────────
INSERT INTO `sections` (`section_key`, `lang`, `data`) VALUES
('home_blog_featured', 'en', CAST('[]' AS JSON))
ON DUPLICATE KEY UPDATE `data` = `data`;
