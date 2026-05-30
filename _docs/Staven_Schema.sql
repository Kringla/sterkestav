-- Staven Database Schema
-- Selvstendig skjema for Skiforeningen Den Sterke Stav
-- Uavhengig av WordPress, fullt transportabelt

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `users` (
  `ID` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_login` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_pass` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_nicename` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_url` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_registered` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `user_activation_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_status` int NOT NULL DEFAULT '0',
  `display_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` ENUM('member','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'member',
  PRIMARY KEY (`ID`),
  KEY `user_login_key` (`user_login`),
  KEY `user_nicename` (`user_nicename`),
  KEY `user_email` (`user_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: posts (news/announcements)
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `posts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` ENUM('draft','pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_posts_user` (`user_id`),
  KEY `idx_posts_status` (`status`),
  KEY `idx_posts_created` (`created_at`),
  CONSTRAINT `fk_posts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`ID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- User data
-- --------------------------------------------------------

INSERT INTO `users` (`ID`, `user_login`, `user_pass`, `user_nicename`, `user_email`, `user_url`, `user_registered`, `user_activation_key`, `user_status`, `display_name`, `role`) VALUES
(1, 'gerhard@ihlen.net', '$wp$2y$10$iWsOVvNSY0wTrp2NFLeM9.GDpwuLjRM.9KJARGLSxpk4zPcBkoyg.', 'gerhardihlen-net', 'gerhard@ihlen.net', 'https://www.sterkestav.no', '2021-05-05 20:11:51', '', 0, 'gerhard@ihlen.net', 'admin'),
(2, 'erikand3@online.no', '$P$By9ZHVvkiOI5K4R0IyFOdn4dpdw77k/', 'erikand3online-no', 'erikand3@online.no', '', '2021-05-12 09:15:58', '', 0, 'Erik Andersen', 'member'),
(3, 'jbilling@online.no', '$P$BkgQ.YFkhDKT1382/mT89XR0Fg2ipK1', 'jbillingonline-no', 'jbilling@online.no', '', '2021-05-12 09:17:06', '', 0, 'Bjørn Jacob Billington', 'member'),
(5, 'td@nordic-maritime.no', '$P$BLivz4bbXo.Ey1EzbfNsH5WJsljUfP0', 'tdnordic-maritime-no', 'td@nordic-maritime.no', '', '2021-05-12 09:18:31', '', 0, 'Torstein Dehn', 'member'),
(6, 'npeckbo@online.no', '$P$BOm.j0fd9SLO9lYNrMqWAGxpVpQfWj1', 'npeckboonline-no', 'npeckbo@online.no', '', '2021-05-12 09:19:15', '', 0, 'Nils Petter Eckbo', 'member'),
(7, 'jogeorggade@gmail.com', '$wp$2y$10$SbXo.km20SiaAZK8KRiKteW8wvKk.7tXjOxXo3jFuN3H76tDKtlty', 'jogeorggadegmail-com', 'jogeorggade@gmail.com', '', '2021-05-12 09:19:54', '', 0, 'Jo Georg Gade', 'member'),
(9, 'dag.hoy@scanvi-interyards.no', '$P$BCz0mz5hNKU80tCwyaevvYNbIgOOig0', 'dag-hoyscanvi-interyards-no', 'dag.hoy@scanvi-interyards.no', '', '2021-05-12 09:21:56', '', 0, 'Dag Høy', 'member'),
(10, 'm-huse@online.no', '$P$Bhsr6PTXjGh/thToCP6OBQG8Z90Tbz1', 'm-huseonline-no', 'm-huse@online.no', '', '2021-05-12 09:22:36', '', 0, 'Morten Huseby', 'member'),
(11, 'edgarby@gmail.com', '$wp$2y$10$jn0FduyOkRoCkS/PBn1I..4n6Ooi71TJN5pFuj9xua/s3oic.Xwsi', 'edgarbygmail-com', 'edgarby@gmail.com', '', '2021-05-12 09:23:14', '', 0, 'Edgar Huseby', 'member'),
(13, 'berge-nielsen@live.no', '$P$Bkk9uAjepRnknl0jHjWeRj2fB0dBoa1', 'berge-nielsenlive-no', 'berge-nielsen@live.no', '', '2021-05-12 09:24:43', '', 0, 'Svein Nielsen', 'member'),
(15, 'rolnyhus@online.no', '$P$BWkYiGKASapfqm1iBNITEMERpXcelP0', 'rolnyhusonline-no', 'rolnyhus@online.no', '', '2021-05-12 09:26:05', '', 0, 'Rolf Nyhus', 'member'),
(19, 'fog-ska@online.no', '$P$Bun3O5xNvCbyfWJV7SkSOyemOH8ZIY0', 'fog-skaonline-no', 'fog-ska@online.no', '', '2021-05-12 09:28:43', '', 0, 'Per Fogstad Skard', 'member'),
(23, 'annebeate@ihlen.net', '$P$BeCF4WkFSEjcIp.VXJJh.JwmWXflx3.', 'annebeateihlen-net', 'annebeate@ihlen.net', '', '2021-06-03 09:02:17', '', 0, 'Anne Ihlen', 'member'),
(24, 'support@elementor.com', '$P$BObx60gkinImdE7gg9j1C2ZbAe1Our0', 'supportelementor-com', 'support@elementor.com', '', '2021-06-07 09:36:44', '', 0, 'support@elementor.com', 'member'),
(26, 'tdehn@nordic-maritime.no', '$wp$2y$10$cokWwyRTmV/CcSIN2XuUieBm5K35gxx8kqGqEySCQt8.g2iDT9jM2', 'tdehnnordic-maritime-no', 'tdehn@nordic-maritime.no', '', '2021-06-13 18:31:33', '', 0, 'tdehn@nordic-maritime.no', 'member'),
(27, 'Byssegutten', '$P$BmEQb2aTx44ysODtsJPX8SThtOXQiQ1', 'byssegutten', 'ragnar@krosby-beck.no', '', '2021-06-15 13:03:37', '', 0, 'Ragnar Beck', 'member'),
(28, 'ohnorlen@gmail.com', '$P$BmbEI87gIOaCcKDpZaILwXkTd8D1B6.', 'ohnorlengmail-com', 'ohnorlen@gmail.com', '', '2022-11-04 09:08:22', '', 0, 'ohnorlen@gmail.com', 'member'),
(29, 'erling.da@gmail.com', '$P$BnTXc6xXNpF3OEiZ5RghyzidDu6/qE1', 'erling-dagmail-com', 'erling.da@gmail.com', '', '2022-11-23 15:20:05', '', 0, 'Erling David-Andersen', 'member'),
(30, 'hbsalvesen@gmail.com', '$P$Bd8ysb0z7xPLpik.gTV8rMT2cgWrWb1', 'hbsalvesengmail-com', 'hbsalvesen@gmail.com', '', '2022-11-24 13:58:11', '', 0, 'Hans Borti Salvesen', 'member'),
(32, 'jan.erik.granholdt@vegamaritime.no', '$P$B9WpJD2TaJDfHAXMmHGyLEnSPqy8sE.', 'jan-erik-granholdtvegamaritime-no', 'jan.erik.granholdt@vegamaritime.no', '', '2024-03-12 10:01:11', '', 0, 'Jan Erik Granholdt', 'member'),
(33, 'jens.lassen1@gmail.com', '$P$B9Fz5rlhWrLZkEHqkHjs66mXuMlDVf.', 'jens-lassen1gmail-com', 'jens.lassen1@gmail.com', '', '2024-03-12 10:02:38', '', 0, 'Jens Lassen', 'member'),
(34, 'haakondehn@gmail.com', '$wp$2y$10$4IICJCFTmD9wjg110wEWfOExANfrhG89y0KJoS3afJVtfNSFdETXC', 'haakondehngmail-com', 'haakondehn@gmail.com', '', '2024-03-12 10:03:47', '', 0, 'Haakon Dehn', 'member'),
(35, 'oahaueng@gmail.com', '$P$BT2pwfK/ZfwI6kNipmiW6Tixf4tVwl1', 'oahauenggmail-com', 'oahaueng@gmail.com', '', '2024-03-12 10:14:38', '', 0, 'Odd Arne Haueng', 'member'),
(36, 'knutording@gmail.com', '$P$B7bmxVk/9/C15kNSbUgKothA3Aqt1A0', 'knutordinggmail-com', 'knutording@gmail.com', '', '2024-03-12 10:16:27', '', 0, 'Knut Ording', 'member'),
(39, 'john.poulsson@dnv.com', '$P$B.c45bNpWESqSHaXCD9F4IP8lYWR4j.', 'john-poulssondnv-com', 'john.poulsson@dnv.com', '', '2024-10-25 14:29:30', '', 0, 'John Poulson', 'member'),
(40, 'vegar.rype@gmail.com', '$P$BBl/8CsgUZu3nAEPAd4IImETbK7ZXJ0', 'vegar-rypegmail-com', 'vegar.rype@gmail.com', '', '2024-11-01 13:00:12', '', 0, 'vegar.rype@gmail.com', 'member'),
(42, 'andseel@outlook.com', '$wp$2y$10$3lLz5zsd.eUXSgKBAusV9.5YHe0QWeHuUpsIFpcuhUw0uaUhLAI3C', 'andseeloutlook-com', 'andseel@outlook.com', '', '2025-10-23 07:14:49', '', 0, 'andseel@outlook.com', 'member'),
(43, 'herman@billung.no', '$wp$2y$10$hLdaNnh94bnSQIr1Og0rw.OnhPkxoTM7oWYKF8Z0v2KlRhEWrf6N2', 'hermanbillung-no', 'herman@billung.no', '', '2025-10-23 07:16:04', '', 0, 'herman@billung.no', 'member'),
(44, 'sebjorn.dahl@hoegh.no', '$wp$2y$10$9hfuIio7pLZ/RcOUSo/4Nu.f0cGK.Vy7x9LXd57pZFB4IAwGW46um', 'sebjorn-dahlhoegh-no', 'sebjorn.dahl@hoegh.no', '', '2025-10-23 07:17:01', '', 0, 'sebjorn.dahl@hoegh.no', 'member'),
(45, 'k.m.finckenhagen@gmail.com', '$wp$2y$10$QFpENt5G2t0J7FE0BUZgsOAG4g2fKFFRt0EFeA/7U59VtmGh3H8Oi', 'k-m-finckenhagengmail-com', 'k.m.finckenhagen@gmail.com', '', '2025-10-23 07:17:42', '', 0, 'k.m.finckenhagen@gmail.com', 'member'),
(46, 'mortenwa@online.no', '$wp$2y$10$qGpwrecQ1jBSNaTJa8XGouKuoCO7L0x2WF2cQFMjA9FiNnpYyvZSC', 'mortenwaonline-no', 'mortenwa@online.no', '', '2025-10-23 07:20:30', '', 0, 'mortenwa@online.no', 'member'),
(47, 'janovenil@gmail.com', '$wp$2y$10$c6JzYlIfZcLTekZwl4xfku1XQ93aZVtLRAs2Ahn5oVNsnfWHEZQl6', 'janovenilgmail-com', 'janovenil@gmail.com', '', '2025-10-23 07:22:30', '', 0, 'janovenil@gmail.com', 'member'),
(48, 'jorn.henrik.pedersen@dnv.com', '$wp$2y$10$HRMt8Cct6C1epPEfA.M0Le4CgDl1pm31Kw07ryUnzi8pTq/a2mfj6', 'jorn-henrik-pedersendnv-com', 'jorn.henrik.pedersen@dnv.com', '', '2025-10-23 07:26:32', '', 0, 'jorn.henrik.pedersen@dnv.com', 'member'),
(49, 'tore.wolden@icloud.com', '$wp$2y$10$Mcyk293AkG.4rPaK0ahKaelVumexr5BrevipfRNUfuBSiuoRdvX5q', 'tore-woldenicloud-com', 'tore.wolden@icloud.com', '', '2025-10-25 06:22:56', '', 0, 'tore.wolden@icloud.com', 'member');

-- --------------------------------------------------------
-- Table: gallery_items
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `gallery_items` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `page`       VARCHAR(30)  NOT NULL,
    `grid`       VARCHAR(30)  NOT NULL,
    `file`       VARCHAR(255) NOT NULL,
    `caption`    VARCHAR(255) NOT NULL DEFAULT '',
    `sort_order` INT          NOT NULL DEFAULT 0,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed data: see _docs/gallery_items_data.sql

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
