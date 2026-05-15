-- ============================================================
-- 23 Studios — Veritabanı Şeması
-- MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE DATABASE IF NOT EXISTS `studios23`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `studios23`;

-- ─── Admin Kullanıcıları ────────────────────────────────────
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username`      VARCHAR(100) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB;

-- ─── İçerik Bölümleri (JSON blob per section per language) ──
-- Admin paneldeki her sekmenin verisi burada saklanır.
-- section_key: 'contact', 'navigation', 'footer', 'seo', 'services',
--              'team', 'blog', 'projects', 'indiesync',
--              'home_testimonials', 'home_blog_featured'
-- lang: 'tr', 'en', 'ar'
CREATE TABLE IF NOT EXISTS `sections` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `section_key` VARCHAR(100) NOT NULL,
  `lang`        VARCHAR(5)   NOT NULL DEFAULT 'en',
  `data`        LONGTEXT     NOT NULL,
  `updated_at`  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_section_lang` (`section_key`, `lang`)
) ENGINE=InnoDB;

-- ─── Dosya Yüklemeleri ──────────────────────────────────────
CREATE TABLE IF NOT EXISTS `uploads` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `original_name` VARCHAR(255) DEFAULT NULL,
  `filename`      VARCHAR(255) NOT NULL,
  `path`          VARCHAR(500) NOT NULL,
  `mime_type`     VARCHAR(100) DEFAULT NULL,
  `size`          INT UNSIGNED DEFAULT 0,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
