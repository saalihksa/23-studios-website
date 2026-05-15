-- ============================================================
-- 23 Studios — Detay Sayfaları Seed SQL
-- Veritabanı: hezarfe3_23studios
--
-- URL MANTIGI:
--   Projects  →  /projects/<slug>      slug = slugify(cardTitle)
--   IndieSync →  /indiesync/<slug>     slug = slugify(cardTitle)
--   Blog      →  /blog/<slug>          slug = slugify(title)
--
-- Bu dosyayı çalıştırmak:
--   mysql -u hezarfe3_23_user -p hezarfe3_23studios < detail_pages_seed.sql
-- ============================================================

USE `hezarfe3_23studios`;

-- ============================================================
-- PROJECTS (İngilizce)
-- Eğer kayıt varsa günceller, yoksa ekler.
-- ============================================================
INSERT INTO `sections` (`section_key`, `lang`, `data`, `updated_at`)
VALUES ('projects', 'en', '
{
  "heroTitle": "Our Projects",
  "heroSubtitle": "AAA game localizations we are proud of",
  "projects": [
    {
      "id": "p_1",
      "name": "Cyberpunk 2077: Ultimate Edition",
      "cardTitle": "Cyberpunk 2077: Ultimate Edition",
      "cover": "assets/img/project/cyberpunk.jpg",
      "categories": ["Text Localization", "Voice-Over", "LQA"],
      "slug": "/projects/cyberpunk-2077-ultimate-edition",
      "detail": {
        "title": "Cyberpunk 2077: Ultimate Edition",
        "banner": "assets/img/project/cyberpunk-banner.jpg",
        "client": "CD Projekt RED",
        "service": "Text Localization, Voice-Over, LQA",
        "language": "Turkish",
        "year": "2023",
        "summary1": "Full Turkish localization of the ultimate edition including all DLC content for one of the most ambitious open-world RPGs ever created.",
        "summary2": "Our team delivered over 2 million words of dialogue and narration with culturally adapted script, ensuring Night City feels authentic to Turkish players.",
        "bullets": ["2M+ words localized", "Full voice-over cast", "LQA certified"],
        "stepsTitle": "Our Process",
        "steps": [
          {"title": "Pre-Production", "text": "Script analysis, glossary creation and style guide development for the Night City universe."},
          {"title": "Translation & Adaptation", "text": "Native Turkish gaming linguists adapted all dialogue preserving tone, humor and cultural references."},
          {"title": "Voice-Over & LQA", "text": "Professional voice recording with 40+ voice actors followed by rigorous in-game QA testing."}
        ],
        "backLink": "/projects",
        "backText": "All Projects"
      }
    },
    {
      "id": "p_2",
      "name": "The Witcher 3: Wild Hunt — Complete Edition",
      "cardTitle": "The Witcher 3: Wild Hunt — Complete Edition",
      "cover": "assets/img/project/witcher3.jpg",
      "categories": ["Text Localization", "Voice-Over"],
      "slug": "/projects/the-witcher-3-wild-hunt-complete-edition",
      "detail": {
        "title": "The Witcher 3: Wild Hunt — Complete Edition",
        "banner": "assets/img/project/witcher3-banner.jpg",
        "client": "CD Projekt RED",
        "service": "Text Localization, Voice-Over",
        "language": "Turkish",
        "year": "2022",
        "summary1": "Complete Turkish localization for the award-winning RPG and both expansion packs — Hearts of Stone and Blood and Wine.",
        "summary2": "A landmark project that established the benchmark for Turkish game localization quality in the industry.",
        "bullets": ["1.5M+ words", "Complete DLC coverage", "Award-winning quality"],
        "stepsTitle": "Our Process",
        "steps": [
          {"title": "Script Analysis", "text": "Deep lore analysis to ensure consistency across the entire Witcher universe."},
          {"title": "Localization", "text": "Culturally sensitive adaptation of medieval-fantasy terminology and character voices."},
          {"title": "Quality Assurance", "text": "Multi-round LQA with dedicated Witcher lore experts."}
        ],
        "backLink": "/projects",
        "backText": "All Projects"
      }
    },
    {
      "id": "p_3",
      "name": "STALKER 2: Heart of Chornobyl",
      "cardTitle": "STALKER 2: Heart of Chornobyl",
      "cover": "assets/img/project/stalker2.jpg",
      "categories": ["Text Localization", "LQA"],
      "slug": "/projects/stalker-2-heart-of-chornobyl",
      "detail": {
        "title": "STALKER 2: Heart of Chornobyl",
        "banner": "assets/img/project/stalker2-banner.jpg",
        "client": "GSC Game World",
        "service": "Text Localization, LQA",
        "language": "Turkish",
        "year": "2024",
        "summary1": "Turkish localization of one of the most anticipated shooters of 2024, set in the haunting Chornobyl Exclusion Zone.",
        "summary2": "Over 300,000 words of atmospheric dialogue and environmental storytelling adapted for the Turkish market.",
        "bullets": ["300K+ words", "Post-apocalyptic terminology", "LQA certified"],
        "stepsTitle": "Our Process",
        "steps": [
          {"title": "Research", "text": "Extensive research into post-Soviet vocabulary and Zone-specific terminology."},
          {"title": "Adaptation", "text": "Preserving the dark, atmospheric tone unique to the S.T.A.L.K.E.R. universe."},
          {"title": "LQA", "text": "In-depth linguistic and functional quality assurance across all game systems."}
        ],
        "backLink": "/projects",
        "backText": "All Projects"
      }
    },
    {
      "id": "p_4",
      "name": "Warhammer 40,000: Rogue Trader",
      "cardTitle": "Warhammer 40,000: Rogue Trader",
      "cover": "assets/img/project/warhammer.jpg",
      "categories": ["Text Localization", "Cultural Adaptation"],
      "slug": "/projects/warhammer-40000-rogue-trader",
      "detail": {
        "title": "Warhammer 40,000: Rogue Trader",
        "banner": "assets/img/project/warhammer-banner.jpg",
        "client": "Owlcat Games",
        "service": "Text Localization, Cultural Adaptation",
        "language": "Turkish",
        "year": "2023",
        "summary1": "Full Turkish localization of Owlcat Games'' deep narrative CRPG set in the grimdark Warhammer 40,000 universe.",
        "summary2": "Careful handling of 40K lore terminology to maintain fidelity for existing fans while remaining accessible to new players.",
        "bullets": ["Lore-accurate terminology", "Rich narrative adaptation", "Multi-faction dialogue"],
        "stepsTitle": "Our Process",
        "steps": [
          {"title": "Lore Analysis", "text": "Deep dive into 40K canon to create a consistent Turkish glossary."},
          {"title": "Translation", "text": "Narrative-first approach preserving gothic atmosphere and character voice."},
          {"title": "Review", "text": "Fan community review rounds for terminology accuracy."}
        ],
        "backLink": "/projects",
        "backText": "All Projects"
      }
    },
    {
      "id": "p_5",
      "name": "Prince of Persia: The Lost Crown",
      "cardTitle": "Prince of Persia: The Lost Crown",
      "cover": "assets/img/project/prince-of-persia.jpg",
      "categories": ["Text Localization", "Voice-Over"],
      "slug": "/projects/prince-of-persia-the-lost-crown",
      "detail": {
        "title": "Prince of Persia: The Lost Crown",
        "banner": "assets/img/project/prince-of-persia-banner.jpg",
        "client": "Ubisoft",
        "service": "Text Localization, Voice-Over",
        "language": "Turkish",
        "year": "2024",
        "summary1": "Turkish localization for Ubisoft''s acclaimed action-platformer revival of the beloved Prince of Persia franchise.",
        "summary2": "Delivering a fresh, energetic Turkish voice cast that brings the mythological world of Mount Qaf to life.",
        "bullets": ["Full voice-over", "Mythological terminology", "Ubisoft certified"],
        "stepsTitle": "Our Process",
        "steps": [
          {"title": "Casting", "text": "Auditions and selection of voice talent matching each character''s personality."},
          {"title": "Recording", "text": "Studio sessions with direction ensuring consistency and energy."},
          {"title": "Post-Production", "text": "Audio mastering and lip-sync verification."}
        ],
        "backLink": "/projects",
        "backText": "All Projects"
      }
    },
    {
      "id": "p_6",
      "name": "Shin Megami Tensei V: Vengeance",
      "cardTitle": "Shin Megami Tensei V: Vengeance",
      "cover": "assets/img/project/smtv.jpg",
      "categories": ["Text Localization", "LQA"],
      "slug": "/projects/shin-megami-tensei-v-vengeance",
      "detail": {
        "title": "Shin Megami Tensei V: Vengeance",
        "banner": "assets/img/project/smtv-banner.jpg",
        "client": "Atlus",
        "service": "Text Localization, LQA",
        "language": "Turkish",
        "year": "2024",
        "summary1": "Turkish localization for the definitive version of Atlus'' iconic JRPG — the first SMT title to receive a Turkish release.",
        "summary2": "Handling mythological demon names and theological concepts with sensitivity while maintaining the game''s dark, philosophical tone.",
        "bullets": ["First Turkish SMT release", "Mythological accuracy", "JRPG specialist team"],
        "stepsTitle": "Our Process",
        "steps": [
          {"title": "Research", "text": "Cross-referencing demonology sources for consistent Turkish naming."},
          {"title": "Translation", "text": "Philosophical dialogue adapted for clarity without losing depth."},
          {"title": "LQA", "text": "Thorough in-game testing of all branching narrative paths."}
        ],
        "backLink": "/projects",
        "backText": "All Projects"
      }
    },
    {
      "id": "p_7",
      "name": "Two Point Museum",
      "cardTitle": "Two Point Museum",
      "cover": "assets/img/project/two-point-museum.jpg",
      "categories": ["Text Localization", "LQA"],
      "slug": "/projects/two-point-museum",
      "detail": {
        "title": "Two Point Museum",
        "banner": "assets/img/project/two-point-museum-banner.jpg",
        "client": "Two Point Studios / SEGA",
        "service": "Text Localization, LQA",
        "language": "Turkish",
        "year": "2025",
        "summary1": "Turkish localization for the charming museum management sim — bringing Two Point County''s unique humor to Turkish players.",
        "summary2": "Adapting British humor and museum-themed wordplay into naturally funny Turkish while preserving the game''s lighthearted tone.",
        "bullets": ["Humor localization", "UI/UX text", "LQA certified"],
        "stepsTitle": "Our Process",
        "steps": [
          {"title": "Humor Analysis", "text": "Identifying puns, wordplay and cultural references for creative Turkish adaptation."},
          {"title": "Translation", "text": "Playful, natural Turkish that mirrors the British wit of the original."},
          {"title": "QA", "text": "Functional and linguistic QA with focus on UI text length constraints."}
        ],
        "backLink": "/projects",
        "backText": "All Projects"
      }
    }
  ]
}
', NOW())
ON DUPLICATE KEY UPDATE `data` = VALUES(`data`), `updated_at` = NOW();


-- ============================================================
-- INDIESYNC (İngilizce)
-- ============================================================
INSERT INTO `sections` (`section_key`, `lang`, `data`, `updated_at`)
VALUES ('indiesync', 'en', '
{
  "heroTitle": "IndieSync",
  "heroSubtitle": "Professional localization for independent game developers",
  "ctaTitle": "Ready to go global?",
  "ctaDesc": "Join IndieSync and bring your game to Turkish players.",
  "projects": [
    {
      "id": "i_1",
      "name": "Astral Drift",
      "cardTitle": "Astral Drift",
      "cover": "assets/img/indie-sync/3596-indiesync.png",
      "categories": ["Text Localization", "LQA"],
      "slug": "/indiesync/astral-drift",
      "detail": {
        "title": "Astral Drift",
        "banner": "assets/img/indie-sync/3596-indiesync.png",
        "client": "Stellar Byte Games",
        "service": "Text Localization, LQA",
        "language": "Turkish",
        "year": "2025",
        "summary1": "A meditative space exploration indie game — Turkish localization that preserves the calm, philosophical narrative voice.",
        "summary2": "Careful adaptation of scientific and poetic language ensuring the game''s unique atmosphere resonates with Turkish players.",
        "bullets": ["Full text localization", "Atmospheric writing", "LQA certified"],
        "stepsTitle": "Our Process",
        "steps": [
          {"title": "Tone Analysis", "text": "Establishing the narrative voice guidelines for Turkish adaptation."},
          {"title": "Localization", "text": "Poetic and scientific text translated with tonal consistency."},
          {"title": "LQA", "text": "In-game verification of all text elements."}
        ],
        "backLink": "/indiesync",
        "backText": "All IndieSync Games"
      }
    },
    {
      "id": "i_2",
      "name": "Neon Abyss 2",
      "cardTitle": "Neon Abyss 2",
      "cover": "assets/img/indie-sync/13717-indiesync.png",
      "categories": ["Text Localization", "Voice-Over"],
      "slug": "/indiesync/neon-abyss-2",
      "detail": {
        "title": "Neon Abyss 2",
        "banner": "assets/img/indie-sync/13717-indiesync.png",
        "client": "Veewo Games",
        "service": "Text Localization, Voice-Over",
        "language": "Turkish",
        "year": "2025",
        "summary1": "Turkish localization and voice-over for the high-energy roguelite sequel set in a neon-drenched underworld.",
        "summary2": "Fast-paced dialogue and irreverent humor adapted to sound natural and punchy in Turkish.",
        "bullets": ["Roguelite dialogue", "Voice-Over production", "Humor adaptation"],
        "stepsTitle": "Our Process",
        "steps": [
          {"title": "Script Review", "text": "Fast-paced action game script analyzed for humor and cultural references."},
          {"title": "Localization + VO", "text": "Text and voice recorded simultaneously for natural synchronization."},
          {"title": "QA", "text": "Full in-game LQA including all procedurally generated content."}
        ],
        "backLink": "/indiesync",
        "backText": "All IndieSync Games"
      }
    },
    {
      "id": "i_3",
      "name": "Hollow Reach",
      "cardTitle": "Hollow Reach",
      "cover": "assets/img/indie-sync/31136-indiesync.png",
      "categories": ["Text Localization", "Cultural Adaptation"],
      "slug": "/indiesync/hollow-reach",
      "detail": {
        "title": "Hollow Reach",
        "banner": "assets/img/indie-sync/31136-indiesync.png",
        "client": "Dusk Pixel Studio",
        "service": "Text Localization, Cultural Adaptation",
        "language": "Turkish",
        "year": "2024",
        "summary1": "Dark fantasy atmospheric RPG — Turkish localization of a deeply narrative indie title with rich world-building.",
        "summary2": "Lore-heavy text adapted with consistent fictional terminology ensuring an immersive experience.",
        "bullets": ["Dark fantasy lore", "World-building consistency", "Cultural adaptation"],
        "stepsTitle": "Our Process",
        "steps": [
          {"title": "Lore Mapping", "text": "Comprehensive fictional world glossary created before translation begins."},
          {"title": "Adaptation", "text": "All lore text adapted for cultural resonance with Turkish players."},
          {"title": "Review", "text": "Multi-pass review to ensure narrative consistency."}
        ],
        "backLink": "/indiesync",
        "backText": "All IndieSync Games"
      }
    },
    {
      "id": "i_4",
      "name": "Sable Crossing",
      "cardTitle": "Sable Crossing",
      "cover": "assets/img/indie-sync/50208-indiesync.png",
      "categories": ["Text Localization", "LQA"],
      "slug": "/indiesync/sable-crossing",
      "detail": {
        "title": "Sable Crossing",
        "banner": "assets/img/indie-sync/50208-indiesync.png",
        "client": "Argent Shore Interactive",
        "service": "Text Localization, LQA",
        "language": "Turkish",
        "year": "2024",
        "summary1": "A narrative-driven adventure game with branching storylines — complete Turkish localization ensuring all story paths are accurately adapted.",
        "summary2": "Complex branching dialogue trees managed with careful consistency tracking across all narrative branches.",
        "bullets": ["Branching narrative", "Consistency tracking", "LQA certified"],
        "stepsTitle": "Our Process",
        "steps": [
          {"title": "Narrative Analysis", "text": "All story branches mapped and analyzed for consistency requirements."},
          {"title": "Localization", "text": "Each branch adapted maintaining character voice consistency."},
          {"title": "LQA", "text": "Every narrative path tested for linguistic and functional accuracy."}
        ],
        "backLink": "/indiesync",
        "backText": "All IndieSync Games"
      }
    },
    {
      "id": "i_5",
      "name": "Verdant Skies",
      "cardTitle": "Verdant Skies",
      "cover": "assets/img/indie-sync/60011-indiesync.png",
      "categories": ["Text Localization", "Marketing Localization"],
      "slug": "/indiesync/verdant-skies",
      "detail": {
        "title": "Verdant Skies",
        "banner": "assets/img/indie-sync/60011-indiesync.png",
        "client": "Howling Moon Software",
        "service": "Text Localization, Marketing Localization",
        "language": "Turkish",
        "year": "2024",
        "summary1": "Cozy farming/life simulation RPG — charming and warm Turkish localization that captures the heartfelt tone of the original.",
        "summary2": "In-game text plus full marketing materials (Steam page, trailers, press kit) localized for the Turkish market.",
        "bullets": ["In-game + marketing", "Cozy tone preserved", "Steam page localized"],
        "stepsTitle": "Our Process",
        "steps": [
          {"title": "Brand Voice", "text": "Warm, friendly Turkish voice guidelines established matching the game''s cozy personality."},
          {"title": "Game + Marketing", "text": "In-game text and all external marketing assets localized in parallel."},
          {"title": "Final Review", "text": "Holistic review ensuring brand consistency across all touchpoints."}
        ],
        "backLink": "/indiesync",
        "backText": "All IndieSync Games"
      }
    }
  ]
}
', NOW())
ON DUPLICATE KEY UPDATE `data` = VALUES(`data`), `updated_at` = NOW();


-- ============================================================
-- BLOG (İngilizce)
-- Sabit ID'ler kullanıyoruz: b_post1 .. b_post6
-- URL formatı: /blog/<slugified-title>
-- ============================================================
INSERT INTO `sections` (`section_key`, `lang`, `data`, `updated_at`)
VALUES ('blog', 'en', '
{
  "heroTitle": "Insights & Industry",
  "heroHighlight": "News",
  "allLabel": "All",
  "searchPlaceholder": "Search...",
  "categories": ["All", "Localization", "Voice-Over", "Game Industry", "Studio News", "Tips & Guides", "Case Studies"],
  "latestPostsTitle": "Latest Posts",
  "categoryTitle": "Category",
  "tagsTitle": "Popular Tags",
  "relatedTitle": "Related Posts",
  "sidebarAuthorName": "23 Studios",
  "sidebarAuthorRole": "Game Localization Studio",
  "sidebarAuthorBio": "Istanbul-based studio specializing in Turkish game localization, voice-over production and LQA since 2009.",
  "allPostsLabel": "All Posts",
  "posts": [
    {
      "id": "b_post1",
      "status": "published",
      "title": "Why Cultural Adaptation Matters More Than Direct Translation in Games",
      "category": "Localization",
      "date": "January 22, 2026",
      "slug": "/blog/why-cultural-adaptation-matters-more-than-direct-translation-in-games",
      "image": "assets/img/blog/blog-1.png",
      "author": "23 Studios",
      "readTime": "6 min read",
      "tags": ["localization", "culture", "game"],
      "excerpt": "Localization is far more than word-for-word translation. We explore why cultural adaptation is the true art form behind great game localization.",
      "seoDesc": "Discover why cultural adaptation is more important than literal translation in game localization — insights from 23 Studios.",
      "content": "<h2>Introduction</h2><p>Game localization has evolved far beyond simply translating text from one language to another. True localization is about cultural adaptation — making a game feel native to its new audience while preserving the original creative vision.</p><h2>Why Culture Matters</h2><p>When players pick up a localized game, they should feel as though it was created specifically for them. Humor, idioms, cultural references, and even visual elements must be thoughtfully adapted to resonate authentically with local players.</p><blockquote>The best localization is invisible — players simply experience the game without noticing any seams.</blockquote><p>At 23 Studios, every project begins with a deep cultural analysis. Our teams of native-speaking gamers understand not just the language, but the gaming culture, humor, and expectations of Turkish players.</p>"
    },
    {
      "id": "b_post2",
      "status": "published",
      "title": "Behind the Mic: Inside Our Turkish Voice-Over Studio",
      "category": "Voice-Over",
      "date": "February 3, 2026",
      "slug": "/blog/behind-the-mic-inside-our-turkish-voice-over-studio",
      "image": "assets/img/blog/blog-2.png",
      "author": "Selin Arslan",
      "readTime": "4 min read",
      "tags": ["voice-over", "studio", "production"],
      "excerpt": "A behind-the-scenes look at our professional voice-over production workflow, from casting to final delivery.",
      "seoDesc": "Go behind the mic with 23 Studios — a look inside our state-of-the-art Turkish voice-over recording facility.",
      "content": "<h2>Our Studio</h2><p>Step inside our state-of-the-art voice recording facility in Istanbul, where AAA game characters come to life in Turkish. Our acoustic environment meets international broadcast standards.</p><h2>The Process</h2><p>From initial casting calls to final audio delivery, our voice-over pipeline is designed for efficiency without compromising quality. Every actor is a gamer — they understand the context and deliver performances that feel authentic.</p>"
    },
    {
      "id": "b_post3",
      "status": "published",
      "title": "Case Study: STALKER 2 Turkish Localization",
      "category": "Case Studies",
      "date": "January 15, 2026",
      "slug": "/blog/case-study-stalker-2-turkish-localization",
      "image": "assets/img/blog/blog-3.png",
      "author": "Burak Demir",
      "readTime": "8 min read",
      "tags": ["stalker", "case-study", "localization"],
      "excerpt": "A deep dive into the challenges and triumphs of localizing one of 2024''s most anticipated games for Turkish players.",
      "seoDesc": "How 23 Studios localized 300,000 words of STALKER 2: Heart of Chornobyl for the Turkish market — a detailed case study.",
      "content": "<h2>The Challenge</h2><p>S.T.A.L.K.E.R. 2: Heart of Chornobyl presented one of the most complex localization challenges we have faced. With over 300,000 words of dialogue, a unique post-apocalyptic vocabulary, and culturally specific Eastern European references, every decision required careful consideration.</p><h2>Our Solution</h2><p>We assembled a specialized team with expertise in Eastern European history and post-Soviet culture, ensuring the Zone atmosphere translated authentically into Turkish.</p>"
    },
    {
      "id": "b_post4",
      "status": "published",
      "title": "The Future of AI in Game Localization",
      "category": "Game Industry",
      "date": "December 20, 2025",
      "slug": "/blog/the-future-of-ai-in-game-localization",
      "image": "assets/img/blog/blog-4.png",
      "author": "Ali Kaya",
      "readTime": "5 min read",
      "tags": ["AI", "localization", "future"],
      "excerpt": "How artificial intelligence is changing the landscape of game localization and what it means for studios like ours.",
      "seoDesc": "23 Studios examines how AI tools are transforming game localization — and why human expertise remains irreplaceable.",
      "content": "<p>Artificial intelligence is reshaping our industry. But far from replacing human expertise, AI tools are becoming powerful assistants that help our linguists work more efficiently and consistently.</p><h2>Where AI Helps</h2><p>Machine translation pre-processing, consistency checks, and terminology management are areas where AI genuinely accelerates our workflow. However, the cultural intelligence and creative instincts of our human linguists remain the cornerstone of quality localization.</p>"
    },
    {
      "id": "b_post5",
      "status": "published",
      "title": "23 Studios Launches IndieSync: Localization for Indie Developers",
      "category": "Studio News",
      "date": "November 10, 2025",
      "slug": "/blog/23-studios-launches-indiesync-localization-for-indie-developers",
      "image": "assets/img/blog/blog-5.png",
      "author": "23 Studios",
      "readTime": "3 min read",
      "tags": ["indiesync", "indie", "news"],
      "excerpt": "We are excited to announce IndieSync — a dedicated localization service for independent game developers.",
      "seoDesc": "23 Studios announces IndieSync — professional Turkish game localization services designed specifically for independent developers.",
      "content": "<h2>What is IndieSync?</h2><p>IndieSync is our answer to the growing demand from independent game developers for professional-quality Turkish localization at accessible price points. We believe every game deserves to reach Turkish players.</p><h2>What We Offer</h2><p>Text localization, LQA, marketing localization, and optional voice-over — all available as flexible packages designed around indie budgets and timelines.</p>"
    },
    {
      "id": "b_post6",
      "status": "published",
      "title": "10 Common Localization Mistakes and How to Avoid Them",
      "category": "Tips & Guides",
      "date": "October 5, 2025",
      "slug": "/blog/10-common-localization-mistakes-and-how-to-avoid-them",
      "image": "assets/img/blog/blog-6.png",
      "author": "Zeynep Yılmaz",
      "readTime": "7 min read",
      "tags": ["tips", "mistakes", "localization"],
      "excerpt": "From ignoring context to neglecting cultural nuances — here are the most frequent localization pitfalls and expert tips to avoid them.",
      "seoDesc": "Avoid costly localization errors — 23 Studios shares the 10 most common game localization mistakes and how to fix them.",
      "content": "<h2>The Most Common Mistakes</h2><ol><li><strong>Ignoring Context</strong> — Translating strings without understanding their context leads to jarring inconsistencies.</li><li><strong>Literal Translation</strong> — Word-for-word translation rarely produces natural-sounding text.</li><li><strong>Neglecting Cultural Nuances</strong> — Humor, idioms, and references that work in one culture may fall flat or even offend in another.</li><li><strong>Skipping LQA</strong> — Linguistic Quality Assurance is not optional; it is the final safety net.</li><li><strong>Missing UI Constraints</strong> — Translated text is often longer than the original, causing UI overflow issues.</li></ol>"
    }
  ]
}
', NOW())
ON DUPLICATE KEY UPDATE `data` = VALUES(`data`), `updated_at` = NOW();


-- ============================================================
-- ÖZET — Oluşturulan SEO URL'leri
-- ============================================================
--
-- PROJECTS:
--   /projects/cyberpunk-2077-ultimate-edition
--   /projects/the-witcher-3-wild-hunt-complete-edition
--   /projects/stalker-2-heart-of-chornobyl
--   /projects/warhammer-40000-rogue-trader
--   /projects/prince-of-persia-the-lost-crown
--   /projects/shin-megami-tensei-v-vengeance
--   /projects/two-point-museum
--
-- INDIESYNC:
--   /indiesync/astral-drift
--   /indiesync/neon-abyss-2
--   /indiesync/hollow-reach
--   /indiesync/sable-crossing
--   /indiesync/verdant-skies
--
-- BLOG:
--   /blog/why-cultural-adaptation-matters-more-than-direct-translation-in-games
--   /blog/behind-the-mic-inside-our-turkish-voice-over-studio
--   /blog/case-study-stalker-2-turkish-localization
--   /blog/the-future-of-ai-in-game-localization
--   /blog/23-studios-launches-indiesync-localization-for-indie-developers
--   /blog/10-common-localization-mistakes-and-how-to-avoid-them
--
-- NOT: cardTitle veya blog title değiştirirseniz URL otomatik değişir.
-- Admin panelden kaydettiğinizde slug otomatik güncellenir.
-- ============================================================
