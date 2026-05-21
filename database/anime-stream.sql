-- AnimeStream MySQL Dump
-- Generated 2026-05-21 00:27:27
-- Compatible with MySQL 5.7+ / MariaDB 10.3+

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch` BIGINT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (4,'2025_01_01_000010_create_genres_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (5,'2025_01_01_000011_create_studios_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (6,'2025_01_01_000020_create_animes_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (7,'2025_01_01_000030_create_episodes_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (8,'2025_01_01_000040_create_user_interactions_tables',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (9,'2025_01_01_000050_create_subscriptions_tables',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (10,'2025_01_01_000060_create_cms_tables',1);

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `username` VARCHAR(255) NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` DATETIME NULL,
  `password` VARCHAR(255) NOT NULL,
  `avatar` VARCHAR(255) NULL,
  `bio` TEXT NULL,
  `role` VARCHAR(255) NOT NULL DEFAULT 'user',
  `is_banned` TINYINT(1) NOT NULL DEFAULT '0',
  `is_premium` TINYINT(1) NOT NULL DEFAULT '0',
  `premium_until` DATETIME NULL,
  `provider` VARCHAR(255) NULL,
  `provider_id` VARCHAR(255) NULL,
  `remember_token` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`,`name`,`username`,`email`,`email_verified_at`,`password`,`avatar`,`bio`,`role`,`is_banned`,`is_premium`,`premium_until`,`provider`,`provider_id`,`remember_token`,`created_at`,`updated_at`) VALUES (1,'Administrator','admin','admin@example.com','2026-05-21 00:27:26','$2y$12$tSnI6wvlqUdgG/YhOApOau2uZ.k8Lokna1OlXFtDfoLRhwl9szpl6',NULL,NULL,'admin',0,0,NULL,NULL,NULL,NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `users` (`id`,`name`,`username`,`email`,`email_verified_at`,`password`,`avatar`,`bio`,`role`,`is_banned`,`is_premium`,`premium_until`,`provider`,`provider_id`,`remember_token`,`created_at`,`updated_at`) VALUES (2,'Demo User','demo','user@example.com','2026-05-21 00:27:26','$2y$12$SyoVubeTJSS7QCxMyoF1T.VRMDa7kploFAEBO2cjCSyvPx6kVD3U.',NULL,NULL,'user',0,0,NULL,NULL,NULL,NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');

DROP TABLE IF EXISTS `genres`;
CREATE TABLE `genres` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (1,'Action','action',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (2,'Adventure','adventure',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (3,'Comedy','comedy',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (4,'Drama','drama',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (5,'Ecchi','ecchi',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (6,'Fantasy','fantasy',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (7,'Horror','horror',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (8,'Isekai','isekai',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (9,'Mecha','mecha',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (10,'Mystery','mystery',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (11,'Psychological','psychological',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (12,'Romance','romance',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (13,'School','school',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (14,'Sci-Fi','sci-fi',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (15,'Seinen','seinen',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (16,'Shoujo','shoujo',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (17,'Shounen','shounen',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (18,'Slice of Life','slice-of-life',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (19,'Sports','sports',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (20,'Supernatural','supernatural',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (21,'Thriller','thriller',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (22,'Cultivation','cultivation',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (23,'Wuxia','wuxia',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (24,'Xianxia','xianxia',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (25,'Historical','historical',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (26,'Magic','magic',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (27,'Demons','demons',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (28,'Vampire','vampire',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (29,'Music','music',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `genres` (`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) VALUES (30,'Game','game',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');

DROP TABLE IF EXISTS `studios`;
CREATE TABLE `studios` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `logo` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (1,'MAPPA','mappa',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (2,'Ufotable','ufotable',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (3,'Kyoto Animation','kyoto-animation',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (4,'Bones','bones',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (5,'Madhouse','madhouse',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (6,'Wit Studio','wit-studio',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (7,'Toei Animation','toei-animation',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (8,'A-1 Pictures','a-1-pictures',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (9,'Production I.G','production-ig',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (10,'Trigger','trigger',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (11,'CloverWorks','cloverworks',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (12,'Bilibili','bilibili',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (13,'Tencent Animation','tencent-animation',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (14,'Haoliners Animation','haoliners-animation',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (15,'Studio Ghibli','studio-ghibli',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (16,'P.A. Works','pa-works',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (17,'Sunrise','sunrise',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (18,'Pierrot','pierrot',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (19,'J.C.Staff','jcstaff',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `studios` (`id`,`name`,`slug`,`logo`,`created_at`,`updated_at`) VALUES (20,'David Production','david-production',NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');

DROP TABLE IF EXISTS `animes`;
CREATE TABLE `animes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `alt_title` VARCHAR(255) NULL,
  `slug` VARCHAR(255) NOT NULL,
  `synopsis` TEXT NULL,
  `poster` VARCHAR(255) NULL,
  `banner` VARCHAR(255) NULL,
  `trailer_url` VARCHAR(255) NULL,
  `type` VARCHAR(255) NOT NULL DEFAULT 'TV',
  `source` VARCHAR(255) NOT NULL DEFAULT 'anime',
  `status` VARCHAR(255) NOT NULL DEFAULT 'ongoing',
  `country` VARCHAR(255) NOT NULL DEFAULT 'Japan',
  `year` BIGINT NULL,
  `season` VARCHAR(255) NULL,
  `total_episodes` BIGINT NOT NULL DEFAULT '0',
  `rating` DECIMAL(12,2) NOT NULL DEFAULT '0',
  `duration` BIGINT NOT NULL DEFAULT '0',
  `studio_id` BIGINT NULL,
  `mal_id` BIGINT NULL,
  `anilist_id` BIGINT NULL,
  `views` BIGINT NOT NULL DEFAULT '0',
  `is_featured` TINYINT(1) NOT NULL DEFAULT '0',
  `is_premium` TINYINT(1) NOT NULL DEFAULT '0',
  `released_at` DATE NULL,
  `release_day` VARCHAR(255) NULL,
  `meta_title` TEXT NULL,
  `meta_description` TEXT NULL,
  `meta_keywords` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `animes` (`id`,`title`,`alt_title`,`slug`,`synopsis`,`poster`,`banner`,`trailer_url`,`type`,`source`,`status`,`country`,`year`,`season`,`total_episodes`,`rating`,`duration`,`studio_id`,`mal_id`,`anilist_id`,`views`,`is_featured`,`is_premium`,`released_at`,`release_day`,`meta_title`,`meta_description`,`meta_keywords`,`created_at`,`updated_at`) VALUES (1,'Attack on Titan','Shingeki no Kyojin','attack-on-titan','Beberapa ratus tahun yang lalu, manusia hampir dimusnahkan oleh raksasa. Sisa manusia tinggal di dalam tembok besar yang melindungi mereka...','https://cdn.myanimelist.net/images/anime/10/47347.jpg','https://images7.alphacoders.com/132/1326642.jpg',NULL,'TV','anime','completed','Japan',2013,NULL,87,9,24,1,NULL,NULL,18839,1,0,NULL,'Sunday',NULL,NULL,NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `animes` (`id`,`title`,`alt_title`,`slug`,`synopsis`,`poster`,`banner`,`trailer_url`,`type`,`source`,`status`,`country`,`year`,`season`,`total_episodes`,`rating`,`duration`,`studio_id`,`mal_id`,`anilist_id`,`views`,`is_featured`,`is_premium`,`released_at`,`release_day`,`meta_title`,`meta_description`,`meta_keywords`,`created_at`,`updated_at`) VALUES (2,'Demon Slayer','Kimetsu no Yaiba','demon-slayer','Tanjiro Kamado adalah seorang remaja yang berusaha menghidupi keluarganya. Suatu hari, keluarganya dibantai iblis dan adiknya berubah menjadi iblis.','https://cdn.myanimelist.net/images/anime/1286/99889.jpg','https://wallpapercave.com/wp/wp6925090.jpg',NULL,'TV','anime','ongoing','Japan',2019,NULL,55,'8.7',24,2,NULL,NULL,176769,1,0,NULL,'Saturday',NULL,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `animes` (`id`,`title`,`alt_title`,`slug`,`synopsis`,`poster`,`banner`,`trailer_url`,`type`,`source`,`status`,`country`,`year`,`season`,`total_episodes`,`rating`,`duration`,`studio_id`,`mal_id`,`anilist_id`,`views`,`is_featured`,`is_premium`,`released_at`,`release_day`,`meta_title`,`meta_description`,`meta_keywords`,`created_at`,`updated_at`) VALUES (3,'Jujutsu Kaisen',NULL,'jujutsu-kaisen','Yuji Itadori adalah remaja athletic biasa sampai ia menelan jari iblis dan menjadi inang dari Ryomen Sukuna, raja kutukan.','https://cdn.myanimelist.net/images/anime/1171/109222.jpg','https://wallpapers.com/images/featured/jujutsu-kaisen-hd-uo8s7c0g4xj0d8gu.jpg',NULL,'TV','anime','ongoing','Japan',2020,NULL,47,'8.6',24,1,NULL,NULL,26833,0,0,NULL,'Thursday',NULL,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `animes` (`id`,`title`,`alt_title`,`slug`,`synopsis`,`poster`,`banner`,`trailer_url`,`type`,`source`,`status`,`country`,`year`,`season`,`total_episodes`,`rating`,`duration`,`studio_id`,`mal_id`,`anilist_id`,`views`,`is_featured`,`is_premium`,`released_at`,`release_day`,`meta_title`,`meta_description`,`meta_keywords`,`created_at`,`updated_at`) VALUES (4,'One Piece',NULL,'one-piece','Monkey D. Luffy bermimpi menjadi Raja Bajak Laut dengan menemukan harta karun terbesar di dunia, One Piece.','https://cdn.myanimelist.net/images/anime/6/73245.jpg','https://wallpapers.com/images/hd/one-piece-luffy-gear-5-d1zhqgw1q1zxw7eu.jpg',NULL,'TV','anime','ongoing','Japan',1999,NULL,1100,9,24,7,NULL,NULL,168939,0,0,NULL,'Sunday',NULL,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `animes` (`id`,`title`,`alt_title`,`slug`,`synopsis`,`poster`,`banner`,`trailer_url`,`type`,`source`,`status`,`country`,`year`,`season`,`total_episodes`,`rating`,`duration`,`studio_id`,`mal_id`,`anilist_id`,`views`,`is_featured`,`is_premium`,`released_at`,`release_day`,`meta_title`,`meta_description`,`meta_keywords`,`created_at`,`updated_at`) VALUES (5,'Soul Land','Doulou Dalu','soul-land','Tang San, seorang murid sekte luar Tang, melompat dari tebing setelah berhasil mendapatkan ilmu rahasia sekte. Ia bereinkarnasi di dunia Soul Land.','https://cdn.myanimelist.net/images/anime/1067/118014.jpg','https://wallpapers.com/images/featured/soul-land-3lr5yhcs4lq1zwbm.jpg',NULL,'ONA','donghua','ongoing','Japan',2018,NULL,400,'8.5',20,13,NULL,NULL,27457,0,0,NULL,'Friday',NULL,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `animes` (`id`,`title`,`alt_title`,`slug`,`synopsis`,`poster`,`banner`,`trailer_url`,`type`,`source`,`status`,`country`,`year`,`season`,`total_episodes`,`rating`,`duration`,`studio_id`,`mal_id`,`anilist_id`,`views`,`is_featured`,`is_premium`,`released_at`,`release_day`,`meta_title`,`meta_description`,`meta_keywords`,`created_at`,`updated_at`) VALUES (6,'Battle Through the Heavens','Doupo Cangqiong','battle-through-the-heavens','Xiao Yan adalah seorang jenius yang kehilangan kekuatannya saat berusia 11 tahun. Ia berlatih keras untuk membalaskan dendam keluarganya.','https://cdn.myanimelist.net/images/anime/1820/124389.jpg','https://wallpapers.com/images/featured/battle-through-the-heavens-tlh2kpwy7uh1bxpx.jpg',NULL,'ONA','donghua','ongoing','Japan',2017,NULL,100,'8.3',22,12,NULL,NULL,84123,0,0,NULL,'Saturday',NULL,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `animes` (`id`,`title`,`alt_title`,`slug`,`synopsis`,`poster`,`banner`,`trailer_url`,`type`,`source`,`status`,`country`,`year`,`season`,`total_episodes`,`rating`,`duration`,`studio_id`,`mal_id`,`anilist_id`,`views`,`is_featured`,`is_premium`,`released_at`,`release_day`,`meta_title`,`meta_description`,`meta_keywords`,`created_at`,`updated_at`) VALUES (7,'Spy x Family',NULL,'spy-x-family','Seorang spy harus membentuk keluarga palsu untuk misi rahasia. Tanpa sepengetahuannya, anak adopsinya bisa membaca pikiran dan istrinya seorang assassin.','https://cdn.myanimelist.net/images/anime/1441/122795.jpg','https://wallpapers.com/images/featured/spy-x-family-9bz3l1lz0prrlk46.jpg',NULL,'TV','anime','ongoing','Japan',2022,NULL,37,'8.5',24,11,NULL,NULL,182407,0,0,NULL,'Saturday',NULL,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `animes` (`id`,`title`,`alt_title`,`slug`,`synopsis`,`poster`,`banner`,`trailer_url`,`type`,`source`,`status`,`country`,`year`,`season`,`total_episodes`,`rating`,`duration`,`studio_id`,`mal_id`,`anilist_id`,`views`,`is_featured`,`is_premium`,`released_at`,`release_day`,`meta_title`,`meta_description`,`meta_keywords`,`created_at`,`updated_at`) VALUES (8,'Frieren: Beyond Journey''s End','Sousou no Frieren','frieren-beyond-journeys-end','Setelah party pahlawan mengalahkan Raja Iblis, peri Frieren memulai perjalanan baru memahami arti kehidupan dan manusia.','https://cdn.myanimelist.net/images/anime/1015/138006.jpg','https://wallpapers.com/images/featured/frieren-iqi7zfmtw6kew6e5.jpg',NULL,'TV','anime','completed','Japan',2023,NULL,28,'9.3',24,5,NULL,NULL,52999,1,0,NULL,'Friday',NULL,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');

DROP TABLE IF EXISTS `anime_genre`;
CREATE TABLE `anime_genre` (
  `anime_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `genre_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`genre_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (1,1);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (1,4);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (1,6);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (1,17);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (2,1);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (2,20);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (2,17);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (2,25);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (3,1);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (3,20);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (3,17);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (3,13);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (4,1);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (4,2);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (4,3);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (4,17);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (4,6);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (5,1);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (5,2);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (5,6);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (5,22);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (5,24);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (6,1);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (6,2);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (6,6);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (6,22);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (6,24);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (7,1);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (7,3);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (7,18);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (8,2);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (8,4);
INSERT INTO `anime_genre` (`anime_id`,`genre_id`) VALUES (8,6);

DROP TABLE IF EXISTS `episodes`;
CREATE TABLE `episodes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `anime_id` BIGINT NOT NULL,
  `number` DECIMAL(12,2) NOT NULL,
  `title` VARCHAR(255) NULL,
  `slug` VARCHAR(255) NOT NULL,
  `thumbnail` VARCHAR(255) NULL,
  `duration` BIGINT NOT NULL DEFAULT '0',
  `views` BIGINT NOT NULL DEFAULT '0',
  `is_premium` TINYINT(1) NOT NULL DEFAULT '0',
  `description` TEXT NULL,
  `air_date` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (1,1,1,'Episode 1','episode-1',NULL,1440,1279,0,NULL,NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (2,1,2,'Episode 2','episode-2',NULL,1440,3368,0,NULL,NULL,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (3,1,3,'Episode 3','episode-3',NULL,1440,2519,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (4,2,1,'Episode 1','episode-1',NULL,1440,2670,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (5,2,2,'Episode 2','episode-2',NULL,1440,1393,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (6,2,3,'Episode 3','episode-3',NULL,1440,2162,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (7,3,1,'Episode 1','episode-1',NULL,1440,2294,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (8,3,2,'Episode 2','episode-2',NULL,1440,3460,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (9,3,3,'Episode 3','episode-3',NULL,1440,732,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (10,4,1,'Episode 1','episode-1',NULL,1440,183,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (11,4,2,'Episode 2','episode-2',NULL,1440,2581,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (12,4,3,'Episode 3','episode-3',NULL,1440,3888,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (13,5,1,'Episode 1','episode-1',NULL,1200,1703,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (14,5,2,'Episode 2','episode-2',NULL,1200,1808,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (15,5,3,'Episode 3','episode-3',NULL,1200,4777,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (16,6,1,'Episode 1','episode-1',NULL,1320,569,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (17,6,2,'Episode 2','episode-2',NULL,1320,3278,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (18,6,3,'Episode 3','episode-3',NULL,1320,1605,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (19,7,1,'Episode 1','episode-1',NULL,1440,3164,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (20,7,2,'Episode 2','episode-2',NULL,1440,2965,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (21,7,3,'Episode 3','episode-3',NULL,1440,3605,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (22,8,1,'Episode 1','episode-1',NULL,1440,2708,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (23,8,2,'Episode 2','episode-2',NULL,1440,527,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `episodes` (`id`,`anime_id`,`number`,`title`,`slug`,`thumbnail`,`duration`,`views`,`is_premium`,`description`,`air_date`,`created_at`,`updated_at`) VALUES (24,8,3,'Episode 3','episode-3',NULL,1440,1916,0,NULL,NULL,'2026-05-21 00:27:27','2026-05-21 00:27:27');

DROP TABLE IF EXISTS `video_sources`;
CREATE TABLE `video_sources` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `episode_id` BIGINT NOT NULL,
  `server_name` VARCHAR(255) NOT NULL,
  `type` VARCHAR(255) NOT NULL DEFAULT 'mp4',
  `url` TEXT NOT NULL,
  `quality` VARCHAR(255) NOT NULL DEFAULT '720p',
  `language` VARCHAR(255) NOT NULL DEFAULT 'sub',
  `sort_order` BIGINT NOT NULL DEFAULT '0',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (1,1,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (2,1,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (3,2,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (4,2,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (5,3,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (6,3,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (7,4,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (8,4,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (9,5,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (10,5,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (11,6,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (12,6,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (13,7,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (14,7,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (15,8,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (16,8,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (17,9,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (18,9,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (19,10,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (20,10,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (21,11,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (22,11,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (23,12,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (24,12,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (25,13,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (26,13,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (27,14,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (28,14,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (29,15,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (30,15,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (31,16,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (32,16,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (33,17,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (34,17,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (35,18,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (36,18,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (37,19,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (38,19,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (39,20,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (40,20,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (41,21,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (42,21,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (43,22,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (44,22,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (45,23,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (46,23,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (47,24,'Server Demo','mp4','https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4','720p','sub',0,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `video_sources` (`id`,`episode_id`,`server_name`,`type`,`url`,`quality`,`language`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (48,24,'Server HLS','m3u8','https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8','1080p','sub',1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');

DROP TABLE IF EXISTS `subtitles`;
CREATE TABLE `subtitles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `episode_id` BIGINT NOT NULL,
  `language` VARCHAR(255) NOT NULL,
  `label` VARCHAR(255) NULL,
  `url` TEXT NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `downloads`;
CREATE TABLE `downloads` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `episode_id` BIGINT NOT NULL,
  `quality` VARCHAR(255) NOT NULL DEFAULT '720p',
  `label` VARCHAR(255) NULL,
  `url` TEXT NOT NULL,
  `sort_order` BIGINT NOT NULL DEFAULT '0',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `bookmarks`;
CREATE TABLE `bookmarks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT NOT NULL,
  `anime_id` BIGINT NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `favorites`;
CREATE TABLE `favorites` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT NOT NULL,
  `anime_id` BIGINT NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `watch_history`;
CREATE TABLE `watch_history` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT NOT NULL,
  `anime_id` BIGINT NOT NULL,
  `episode_id` BIGINT NOT NULL,
  `current_time` BIGINT NOT NULL DEFAULT '0',
  `duration` BIGINT NOT NULL DEFAULT '0',
  `completed` TINYINT(1) NOT NULL DEFAULT '0',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `ratings`;
CREATE TABLE `ratings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT NOT NULL,
  `anime_id` BIGINT NOT NULL,
  `score` BIGINT NOT NULL,
  `review` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `comments`;
CREATE TABLE `comments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT NOT NULL,
  `commentable_type` VARCHAR(255) NOT NULL,
  `commentable_id` BIGINT NOT NULL,
  `parent_id` BIGINT NULL,
  `body` TEXT NOT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'visible',
  `likes` BIGINT NOT NULL DEFAULT '0',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `comment_likes`;
CREATE TABLE `comment_likes` (
  `user_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `comment_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`comment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT NOT NULL,
  `type` VARCHAR(255) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `body` TEXT NULL,
  `link` VARCHAR(255) NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT '0',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `plans`;
CREATE TABLE `plans` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `price` DECIMAL(12,2) NOT NULL,
  `currency` VARCHAR(255) NOT NULL DEFAULT 'IDR',
  `duration_days` BIGINT NOT NULL DEFAULT '30',
  `description` TEXT NULL,
  `features` TEXT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `sort_order` BIGINT NOT NULL DEFAULT '0',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `plans` (`id`,`name`,`slug`,`price`,`currency`,`duration_days`,`description`,`features`,`is_active`,`sort_order`,`created_at`,`updated_at`) VALUES (1,'Premium Bulanan','monthly',39000,'IDR',30,'Akses penuh selama 1 bulan','["Tanpa iklan","Episode premium","Kualitas Full HD","Download prioritas"]',1,1,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `plans` (`id`,`name`,`slug`,`price`,`currency`,`duration_days`,`description`,`features`,`is_active`,`sort_order`,`created_at`,`updated_at`) VALUES (2,'Premium 3 Bulan','quarterly',99000,'IDR',90,'Hemat 15% untuk 3 bulan','["Tanpa iklan","Episode premium","Kualitas Full HD","Hemat 15%"]',1,2,'2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `plans` (`id`,`name`,`slug`,`price`,`currency`,`duration_days`,`description`,`features`,`is_active`,`sort_order`,`created_at`,`updated_at`) VALUES (3,'Premium Tahunan','yearly',349000,'IDR',365,'Hemat 25% untuk 1 tahun penuh','["Tanpa iklan","Episode premium","Kualitas 4K","Bonus merchandise digital","Hemat 25%"]',1,3,'2026-05-21 00:27:26','2026-05-21 00:27:26');

DROP TABLE IF EXISTS `coupons`;
CREATE TABLE `coupons` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(255) NOT NULL,
  `type` VARCHAR(255) NOT NULL DEFAULT 'percent',
  `value` DECIMAL(12,2) NOT NULL,
  `plan_id` BIGINT NULL,
  `max_uses` BIGINT NOT NULL DEFAULT '0',
  `used_count` BIGINT NOT NULL DEFAULT '0',
  `expires_at` DATETIME NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `transactions`;
CREATE TABLE `transactions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(255) NOT NULL,
  `user_id` BIGINT NOT NULL,
  `plan_id` BIGINT NOT NULL,
  `coupon_id` BIGINT NULL,
  `gateway` VARCHAR(255) NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `currency` VARCHAR(255) NOT NULL DEFAULT 'IDR',
  `status` VARCHAR(255) NOT NULL DEFAULT 'pending',
  `payload` TEXT NULL,
  `paid_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `key` VARCHAR(255),
  `value` TEXT NULL,
  `group` VARCHAR(255) NOT NULL DEFAULT 'general',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`key`,`value`,`group`,`created_at`,`updated_at`) VALUES ('site_name','AnimeStream','general','2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `settings` (`key`,`value`,`group`,`created_at`,`updated_at`) VALUES ('site_tagline','Streaming Anime & Donghua Sub Indo','general','2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `settings` (`key`,`value`,`group`,`created_at`,`updated_at`) VALUES ('site_description','Nonton anime dan donghua subtitle Indonesia online gratis. Terbaru, ongoing, completed dengan kualitas HD.','general','2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `settings` (`key`,`value`,`group`,`created_at`,`updated_at`) VALUES ('site_keywords','anime, donghua, streaming, sub indo, nonton anime, ongoing, completed','general','2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `settings` (`key`,`value`,`group`,`created_at`,`updated_at`) VALUES ('theme_color','#7c3aed','general','2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `settings` (`key`,`value`,`group`,`created_at`,`updated_at`) VALUES ('maintenance_mode','0','general','2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `settings` (`key`,`value`,`group`,`created_at`,`updated_at`) VALUES ('comment_moderation','0','general','2026-05-21 00:27:26','2026-05-21 00:27:26');
INSERT INTO `settings` (`key`,`value`,`group`,`created_at`,`updated_at`) VALUES ('footer_text','© 2026 AnimeStream. All rights reserved. Streaming Anime &amp; Donghua Sub Indo.','general','2026-05-21 00:27:26','2026-05-21 00:27:26');

DROP TABLE IF EXISTS `sliders`;
CREATE TABLE `sliders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `anime_id` BIGINT NULL,
  `title` VARCHAR(255) NOT NULL,
  `subtitle` VARCHAR(255) NULL,
  `image` VARCHAR(255) NOT NULL,
  `link` VARCHAR(255) NULL,
  `sort_order` BIGINT NOT NULL DEFAULT '0',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sliders` (`id`,`anime_id`,`title`,`subtitle`,`image`,`link`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (1,1,'Attack on Titan','Beberapa ratus tahun yang lalu, manusia hampir dimusnahkan oleh raksasa. Sisa manusia tinggal di dalam tembok besar yang melindungi mereka.....','https://images7.alphacoders.com/132/1326642.jpg',NULL,1,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `sliders` (`id`,`anime_id`,`title`,`subtitle`,`image`,`link`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (2,2,'Demon Slayer','Tanjiro Kamado adalah seorang remaja yang berusaha menghidupi keluarganya. Suatu hari, keluarganya dibantai iblis dan adiknya berubah menjad...','https://wallpapercave.com/wp/wp6925090.jpg',NULL,2,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');
INSERT INTO `sliders` (`id`,`anime_id`,`title`,`subtitle`,`image`,`link`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES (3,8,'Frieren: Beyond Journey''s End','Setelah party pahlawan mengalahkan Raja Iblis, peri Frieren memulai perjalanan baru memahami arti kehidupan dan manusia.','https://wallpapers.com/images/featured/frieren-iqi7zfmtw6kew6e5.jpg',NULL,3,1,'2026-05-21 00:27:27','2026-05-21 00:27:27');

DROP TABLE IF EXISTS `ads`;
CREATE TABLE `ads` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slot` VARCHAR(255) NOT NULL,
  `content` TEXT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `starts_at` DATETIME NULL,
  `ends_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `pages`;
CREATE TABLE `pages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `body` TEXT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT '1',
  `meta_description` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS=1;
