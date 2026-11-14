
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;
DROP TABLE IF EXISTS `app_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(180) NOT NULL,
  `password` varchar(255) NOT NULL,
  `display_name` varchar(100) DEFAULT NULL,
  `is_admin` tinyint(4) NOT NULL,
  `is_active` tinyint(4) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_88BDF3E9F85E0677` (`username`),
  UNIQUE KEY `UNIQ_88BDF3E9E7927C74` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `app_user` WRITE;
/*!40000 ALTER TABLE `app_user` DISABLE KEYS */;
INSERT INTO `app_user` VALUES
(1,'admin','admin@example.com','$2y$13$jPrtCPDMzXD/icfn2NCXyui3kFrWtUnad7w.TGR.2dc5Nj.KVVyvu','Administrátor',1,1,'2026-11-18 12:39:18'),
(2,'jan','jan@example.com','$2y$13$WoSSKeQ.cHV0jJ0nUtNZMu2svvgu9x4pUZP3f6rMI0tEXozaOrp7u','Jan Novák',0,1,'2026-11-18 12:39:19'),
(3,'petr','petr@example.com','$2y$13$Xa.T1C96tcrLo/TIeQAyju7bAPYWgieDK3/93j2SJAAUXHtFlxsSm','Petr Svoboda',0,1,'2026-11-18 12:39:19'),
(4,'eva','eva@example.com','$2y$13$Kvc9NumiDqljbgAXs9CgoOV3T0BKu3NkuR6b.RGPK7RoVca.tmDsq','Eva Dvořáková',0,1,'2026-11-18 12:39:19'),
(5,'lucie','lucie@example.com','$2y$13$viCOCAPERVOYm642oBErhutKWVrHpGdBU6vRGnJVKa2Yg8sODLSpa','Lucie Černá',0,1,'2026-11-18 12:39:20'),
(6,'tomas','tomas@example.com','$2y$13$zmFzB7aJONcImQVek.r.nebr1idMn4X2KrjcbYOJGCjfkHD/IAZwy','Tomáš Procházka',0,1,'2026-11-18 12:39:20'),
(7,'martin','martin@example.com','$2y$13$QroYzpZvcynu.mShNY70.urufjP9amcCTolagrqqzXch9kv9OEHsW','Martin Kučera',0,1,'2026-11-18 12:39:21'),
(8,'karel','karel@example.com','$2y$13$A1HopT8FJyVUg4e3lyomW.GSwRI5Ah.HYGiJ6RTI.pbXYwr2kuKM2',NULL,0,1,'2026-11-18 12:39:21'),
(9,'jana','jana@example.com','$2y$13$yQZJsXnKXDKsjwHTc2.ixevPiLU3J7tLktBwvgK/xbysBS0fpNHze','Jana Veselá',0,1,'2026-11-18 12:39:22'),
(10,'ondra','ondra@example.com','$2y$13$.Go.mp6PR3XHSLfUBzRncuQ7iIf/5T2SaQG3AZ.Ug/noxDLotIc9q','Ondřej Horák',0,1,'2026-11-18 12:39:22'),
(11,'marek','marek@example.com','$2y$13$NsQNr2ZNd9V1uQO2aXBkCedbpTa6hMj31g2y9dg1dncO1d8kMarxK',NULL,0,1,'2026-11-18 12:39:23'),
(12,'pavla','pavla@example.com','$2y$13$luHUVc7TAasukzqFMuazMur0p7ipzTI8Sm1JQU84IWlZB1BVGOoWq','Pavla Němcová',0,1,'2026-11-18 12:39:23'),
(13,'filip','filip@example.com','$2y$13$0iHn011uFqFZj9NN3euIruWcvKhlaUgSAdlOnsAE9P7o.JF0CcsUe','Filip Marek',0,1,'2026-11-18 12:39:23'),
(14,'adam','adam@example.com','$2y$13$GMWNNVGhMjkQIhdPy0H2p.i948NNK9TENirGNAgpsu4Q0D102T/u.','Adam Pokorný',0,1,'2026-11-18 12:39:24'),
(15,'vojta','vojta@example.com','$2y$13$7Zk20Hl/9mXLyKXwtWaIwOvurilRlwfIwr3bb96tcd3Ngvi6WphSS','Vojtěch Král',0,1,'2026-11-18 12:39:24'),
(16,'sara','sara@example.com','$2y$13$nidLkD5J3qFVG9j/ZgF7V.dBxq7TleP8CVoPe/16MFB6wX2kwGC1C','Sára Benešová',0,1,'2026-11-18 12:39:25'),
(17,'klara','klara@example.com','$2y$13$EC0iSf7pj8jb.mZm1de6wOjHhmbUXIaqXdj4jZiP7/fTwUKsDNciO','Klára Fialová',0,1,'2026-11-18 12:39:25'),
(18,'david','david@example.com','$2y$13$lUzIyUhG68WZrcKCga6.SecQSxH/y.byfLy9Nu//PNMSJAnKERzR.','David Růžička',0,1,'2026-11-18 12:39:26'),
(19,'honza','honza@example.com','$2y$13$7npGjHSP5H0W35KH9DMRkOpqE8C32dZOFrMn5saRw5qDSOrAXvysm',NULL,0,1,'2026-11-18 12:39:26'),
(20,'roman','roman@example.com','$2y$13$zg3UiBCOrf70qe/Dn2M4Be5WOeiao9ufYhTawlObjNX.3RhRsbM/K','Roman Dušek',0,1,'2026-11-18 12:39:27'),
(21,'iveta','iveta@example.com','$2y$13$UFFMfEiJPq7Kk2f0pfHYROeR1lVRKelqFqbVu/frrRvLDI8noAfyC','Iveta Malá',0,1,'2026-11-18 12:39:27'),
(22,'lukas','lukas@example.com','$2y$13$OmlhXeF.YKHIrdvERHEReeJuvKC.oToqoN80RVYqJnTMu7PrrkEEy','Lukáš Bartoš',0,1,'2026-11-18 12:39:27'),
(23,'tereza','tereza@example.com','$2y$13$qvIARiw/yljujM5awXht1OVxf3dyk/U8./wS9iTeVE3SerDiXhs9q','Tereza Holubová',0,1,'2026-11-18 12:39:28'),
(24,'jakub','jakub@example.com','$2y$13$yxrXcBaGZH.ErHTtDWavWuyOjFvKXw/XUPgwaGSXCC5R4TExgWV.S','Jakub Šimek',0,1,'2026-11-18 12:39:28'),
(25,'monika','monika@example.com','$2y$13$RRYYZ5kzGxccTttke.prXuhJzJXrnlBrAL2ZaA0/JCUGz49HvlXiW','Monika Kolářová',0,1,'2026-11-18 12:39:29'),
(26,'radek','radek@example.com','$2y$13$O0t16yr.1ehXXk5y5UFlE.QYRL5wvpkf9pmUOe6phv9Oo4.dargdm',NULL,0,1,'2026-11-18 12:39:29'),
(27,'barbora','barbora@example.com','$2y$13$LcK1WeeX5ZGSjgvaiMAIyOtb6VcsCp/39QG7ECo48wqXEhplHYHGy','Barbora Urbanová',0,1,'2026-11-18 12:39:30'),
(28,'michal','michal@example.com','$2y$13$dVKhvWFhSsN9QQ9wLLFQ6eDo9RlNFmu/iKquDo01Q1pZwtMD.ZlOa','Michal Polák',0,1,'2026-11-18 12:39:30'),
(29,'nikola','nikola@example.com','$2y$13$KAbLzNijMqh3qmwcOd.zP.ESg3CHtnXdAC.O82AuPkKfUF7CMWMvC','Nikola Hrubá',0,1,'2026-11-18 12:39:31'),
(30,'stepan','stepan@example.com','$2y$13$teSPOTqJAUWS4c/CTDlsiOz2.qaUfEUn3ApOCD2vD212wBNOKHIoS','Štěpán Jelínek',0,1,'2026-11-18 12:39:31'),
(31,'veronika','veronika@example.com','$2y$13$e70qMdzAakumFYVdeuJgYuVOBbsE6aTwbWa55mUKrDSt2/57u6V4C','Veronika Kadlecová',0,1,'2026-11-18 12:39:31'),
(32,'daniel','daniel@example.com','$2y$13$/sAtWwqVkwA/StIjx7Hau.L6fW95b0wV1IP9BCabemOL2p.PXS2dO','Daniel Moravec',0,1,'2026-11-18 12:39:32'),
(33,'zuzana','zuzana@example.com','$2y$13$yExaXDM.jcG5hgxPyF7Oq.aMePQHvUHZBZRimEYbbLqGA5wOSaujG','Zuzana Pešková',0,1,'2026-11-18 12:39:32'),
(34,'blokovany','blokovany@example.com','$2y$13$nEpQdM60/UbGlnYLSUvSR.ld7Bt/nPk4bet1J1TGJuPnI.dHOhTU2','Zablokovaný uživatel',0,0,'2026-11-18 12:39:33');
/*!40000 ALTER TABLE `app_user` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `doctrine_migration_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `doctrine_migration_versions` WRITE;
/*!40000 ALTER TABLE `doctrine_migration_versions` DISABLE KEYS */;
INSERT INTO `doctrine_migration_versions` VALUES
('DoctrineMigrations\\Version20261118103125','2026-11-18 12:39:17',342);
/*!40000 ALTER TABLE `doctrine_migration_versions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `participant`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `participant` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `status` varchar(20) NOT NULL,
  `seed` smallint(6) DEFAULT NULL,
  `registered_at` datetime NOT NULL,
  `tournament_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `team_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_participant_user` (`tournament_id`,`user_id`),
  UNIQUE KEY `uq_participant_team` (`tournament_id`,`team_id`),
  KEY `IDX_D79F6B1133D1A3E7` (`tournament_id`),
  KEY `IDX_D79F6B11A76ED395` (`user_id`),
  KEY `IDX_D79F6B11296CD8AE` (`team_id`),
  CONSTRAINT `FK_D79F6B11296CD8AE` FOREIGN KEY (`team_id`) REFERENCES `team` (`id`),
  CONSTRAINT `FK_D79F6B1133D1A3E7` FOREIGN KEY (`tournament_id`) REFERENCES `tournament` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_D79F6B11A76ED395` FOREIGN KEY (`user_id`) REFERENCES `app_user` (`id`),
  CONSTRAINT `chk_participant_user_or_team` CHECK (`user_id` is null <> (`team_id` is null))
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `participant` WRITE;
/*!40000 ALTER TABLE `participant` DISABLE KEYS */;
INSERT INTO `participant` VALUES
(1,'approved',1,'2026-11-18 12:39:33',1,2,NULL),
(2,'approved',8,'2026-11-18 12:39:33',1,4,NULL),
(3,'approved',6,'2026-11-18 12:39:33',1,5,NULL),
(4,'approved',2,'2026-11-18 12:39:33',1,6,NULL),
(5,'approved',4,'2026-11-18 12:39:33',1,7,NULL),
(6,'approved',3,'2026-11-18 12:39:33',1,8,NULL),
(7,'approved',7,'2026-11-18 12:39:33',1,9,NULL),
(8,'approved',5,'2026-11-18 12:39:33',1,10,NULL),
(9,'approved',2,'2026-11-18 12:39:33',2,NULL,1),
(10,'approved',3,'2026-11-18 12:39:33',2,NULL,3),
(11,'approved',1,'2026-11-18 12:39:33',2,NULL,4),
(12,'approved',3,'2026-11-18 12:39:33',3,3,NULL),
(13,'approved',6,'2026-11-18 12:39:33',3,4,NULL),
(14,'approved',1,'2026-11-18 12:39:33',3,6,NULL),
(15,'approved',2,'2026-11-18 12:39:33',3,11,NULL),
(16,'approved',5,'2026-11-18 12:39:33',3,12,NULL),
(17,'approved',4,'2026-11-18 12:39:33',3,13,NULL),
(18,'approved',24,'2026-11-18 12:39:33',4,2,NULL),
(19,'approved',4,'2026-11-18 12:39:33',4,3,NULL),
(20,'approved',9,'2026-11-18 12:39:33',4,4,NULL),
(21,'approved',16,'2026-11-18 12:39:33',4,5,NULL),
(22,'approved',14,'2026-11-18 12:39:33',4,6,NULL),
(23,'approved',22,'2026-11-18 12:39:33',4,7,NULL),
(24,'approved',15,'2026-11-18 12:39:33',4,8,NULL),
(25,'approved',18,'2026-11-18 12:39:33',4,9,NULL),
(26,'approved',10,'2026-11-18 12:39:33',4,10,NULL),
(27,'approved',1,'2026-11-18 12:39:33',4,11,NULL),
(28,'approved',3,'2026-11-18 12:39:33',4,12,NULL),
(29,'approved',21,'2026-11-18 12:39:33',4,13,NULL),
(30,'approved',23,'2026-11-18 12:39:33',4,14,NULL),
(31,'approved',27,'2026-11-18 12:39:33',4,15,NULL),
(32,'approved',13,'2026-11-18 12:39:33',4,16,NULL),
(33,'approved',26,'2026-11-18 12:39:33',4,17,NULL),
(34,'approved',11,'2026-11-18 12:39:33',4,18,NULL),
(35,'approved',25,'2026-11-18 12:39:33',4,19,NULL),
(36,'approved',7,'2026-11-18 12:39:33',4,20,NULL),
(37,'approved',19,'2026-11-18 12:39:33',4,21,NULL),
(38,'approved',20,'2026-11-18 12:39:33',4,22,NULL),
(39,'approved',12,'2026-11-18 12:39:33',4,23,NULL),
(40,'approved',2,'2026-11-18 12:39:33',4,24,NULL),
(41,'approved',8,'2026-11-18 12:39:33',4,25,NULL),
(42,'approved',17,'2026-11-18 12:39:33',4,26,NULL),
(43,'approved',6,'2026-11-18 12:39:33',4,27,NULL),
(44,'approved',5,'2026-11-18 12:39:33',4,28,NULL),
(45,'approved',3,'2026-11-18 12:39:33',5,NULL,3),
(46,'approved',4,'2026-11-18 12:39:33',5,NULL,4),
(47,'approved',1,'2026-11-18 12:39:33',5,NULL,5),
(48,'approved',2,'2026-11-18 12:39:33',5,NULL,2),
(49,'approved',NULL,'2026-11-18 12:39:33',6,2,NULL),
(50,'approved',NULL,'2026-11-18 12:39:33',6,4,NULL),
(51,'approved',NULL,'2026-11-18 12:39:33',6,8,NULL),
(52,'pending',NULL,'2026-11-18 12:39:33',6,14,NULL),
(53,'pending',NULL,'2026-11-18 12:39:33',6,16,NULL),
(54,'approved',NULL,'2026-11-18 12:39:33',7,NULL,3),
(55,'approved',NULL,'2026-11-18 12:39:33',7,NULL,4),
(56,'pending',NULL,'2026-11-18 12:39:33',7,NULL,6);
/*!40000 ALTER TABLE `participant` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `participant_player`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `participant_player` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `participant_id` int(11) NOT NULL,
  `tournament_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_player_tournament` (`tournament_id`,`user_id`),
  KEY `IDX_2A65C4E49D1C3019` (`participant_id`),
  KEY `IDX_2A65C4E433D1A3E7` (`tournament_id`),
  KEY `IDX_2A65C4E4A76ED395` (`user_id`),
  CONSTRAINT `FK_2A65C4E433D1A3E7` FOREIGN KEY (`tournament_id`) REFERENCES `tournament` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_2A65C4E49D1C3019` FOREIGN KEY (`participant_id`) REFERENCES `participant` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_2A65C4E4A76ED395` FOREIGN KEY (`user_id`) REFERENCES `app_user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=92 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `participant_player` WRITE;
/*!40000 ALTER TABLE `participant_player` DISABLE KEYS */;
INSERT INTO `participant_player` VALUES
(1,1,1,2),
(2,2,1,4),
(3,3,1,5),
(4,4,1,6),
(5,5,1,7),
(6,6,1,8),
(7,7,1,9),
(8,8,1,10),
(9,9,2,4),
(10,9,2,2),
(11,9,2,3),
(12,9,2,11),
(13,10,2,10),
(14,10,2,13),
(15,10,2,14),
(16,10,2,15),
(17,10,2,18),
(18,11,2,7),
(19,11,2,5),
(20,11,2,9),
(21,11,2,12),
(22,11,2,19),
(23,12,3,3),
(24,13,3,4),
(25,14,3,6),
(26,15,3,11),
(27,16,3,12),
(28,17,3,13),
(29,18,4,2),
(30,19,4,3),
(31,20,4,4),
(32,21,4,5),
(33,22,4,6),
(34,23,4,7),
(35,24,4,8),
(36,25,4,9),
(37,26,4,10),
(38,27,4,11),
(39,28,4,12),
(40,29,4,13),
(41,30,4,14),
(42,31,4,15),
(43,32,4,16),
(44,33,4,17),
(45,34,4,18),
(46,35,4,19),
(47,36,4,20),
(48,37,4,21),
(49,38,4,22),
(50,39,4,23),
(51,40,4,24),
(52,41,4,25),
(53,42,4,26),
(54,43,4,27),
(55,44,4,28),
(56,45,5,10),
(57,45,5,13),
(58,45,5,14),
(59,45,5,15),
(60,45,5,18),
(61,46,5,7),
(62,46,5,5),
(63,46,5,9),
(64,46,5,12),
(65,46,5,19),
(66,47,5,16),
(67,47,5,17),
(68,47,5,4),
(69,47,5,8),
(70,48,5,2),
(71,48,5,6),
(72,48,5,11),
(73,49,6,2),
(74,50,6,4),
(75,51,6,8),
(76,52,6,14),
(77,53,6,16),
(78,54,7,10),
(79,54,7,13),
(80,54,7,14),
(81,54,7,15),
(82,54,7,18),
(83,55,7,7),
(84,55,7,5),
(85,55,7,9),
(86,55,7,12),
(87,55,7,19),
(88,56,7,11),
(89,56,7,6),
(90,56,7,3),
(91,56,7,17);
/*!40000 ALTER TABLE `participant_player` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `team`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `team` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `manager_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_C4E0A61F5E237E06` (`name`),
  KEY `IDX_C4E0A61F783E3463` (`manager_id`),
  CONSTRAINT `FK_C4E0A61F783E3463` FOREIGN KEY (`manager_id`) REFERENCES `app_user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `team` WRITE;
/*!40000 ALTER TABLE `team` DISABLE KEYS */;
INSERT INTO `team` VALUES
(1,'Pivní bratrstvo','https://flagcdn.com/w80/cz.png','2026-11-18 12:39:33',4),
(2,'Šipkaři z koleje','https://flagcdn.com/w80/sk.png','2026-11-18 12:39:33',2),
(3,'Pixel Warriors','https://flagcdn.com/w80/jp.png','2026-11-18 12:39:33',10),
(4,'Noční směna','https://flagcdn.com/w80/no.png','2026-11-18 12:39:33',7),
(5,'Rychlé prsty','https://flagcdn.com/w80/it.png','2026-11-18 12:39:33',16),
(6,'Kostky',NULL,'2026-11-18 12:39:33',11),
(7,'Bez loga',NULL,'2026-11-18 12:39:33',19);
/*!40000 ALTER TABLE `team` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `team_member`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `team_member` (
  `team_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`team_id`,`user_id`),
  KEY `IDX_6FFBDA1296CD8AE` (`team_id`),
  KEY `IDX_6FFBDA1A76ED395` (`user_id`),
  CONSTRAINT `FK_6FFBDA1296CD8AE` FOREIGN KEY (`team_id`) REFERENCES `team` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_6FFBDA1A76ED395` FOREIGN KEY (`user_id`) REFERENCES `app_user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `team_member` WRITE;
/*!40000 ALTER TABLE `team_member` DISABLE KEYS */;
INSERT INTO `team_member` VALUES
(1,2),
(1,3),
(1,4),
(1,11),
(2,2),
(2,6),
(2,11),
(3,10),
(3,13),
(3,14),
(3,15),
(3,18),
(4,5),
(4,7),
(4,9),
(4,12),
(4,19),
(5,4),
(5,8),
(5,16),
(5,17),
(6,3),
(6,6),
(6,11),
(6,17),
(7,18),
(7,19);
/*!40000 ALTER TABLE `team_member` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `tournament`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tournament` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `discipline` varchar(50) NOT NULL,
  `description` longtext DEFAULT NULL,
  `type` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `start_at` datetime NOT NULL,
  `registration_deadline` datetime NOT NULL,
  `max_participants` smallint(6) NOT NULL,
  `min_team_size` smallint(6) DEFAULT NULL,
  `max_team_size` smallint(6) DEFAULT NULL,
  `match_duration` smallint(6) NOT NULL,
  `prize` varchar(255) DEFAULT NULL,
  `third_place_match` tinyint(4) NOT NULL,
  `created_at` datetime NOT NULL,
  `manager_id` int(11) NOT NULL,
  `approved_by_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_BD5FB8D9783E3463` (`manager_id`),
  KEY `IDX_BD5FB8D92D234F6A` (`approved_by_id`),
  CONSTRAINT `FK_BD5FB8D92D234F6A` FOREIGN KEY (`approved_by_id`) REFERENCES `app_user` (`id`),
  CONSTRAINT `FK_BD5FB8D9783E3463` FOREIGN KEY (`manager_id`) REFERENCES `app_user` (`id`),
  CONSTRAINT `chk_tournament_deadline` CHECK (`registration_deadline` <= `start_at`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `tournament` WRITE;
/*!40000 ALTER TABLE `tournament` DISABLE KEYS */;
INSERT INTO `tournament` VALUES
(1,'Podzimní šachový turnaj','šachy','Klasický vyřazovací turnaj v rapid šachu (15+10).\nHraje se v klubovně.','individual','finished','2026-10-19 18:00:00','2026-10-18 18:00:00',8,NULL,NULL,30,'Šachové hodiny',1,'2026-11-18 12:39:33',3,1),
(2,'Stolní fotbal – letní pohár','stolní fotbal',NULL,'team','finished','2026-10-29 18:00:00','2026-10-28 18:00:00',4,2,5,30,'Sud piva',0,'2026-11-18 12:39:33',9,1),
(3,'Šipky – Velká cena klubu','šipky','Hra 501, double out. Na vítězství 3 legy.','individual','running','2026-11-17 18:00:00','2026-11-16 18:00:00',8,NULL,NULL,30,'Sada šipek',1,'2026-11-18 12:39:33',2,1),
(4,'Šipky – zimní open','šipky','Otevřený turnaj pro všechny členy klubu. Hra 501, na 3 vítězné legy.','individual','running','2026-11-18 09:00:00','2026-11-17 09:00:00',32,NULL,NULL,20,'Pohár a poukaz do baru',1,'2026-11-18 12:39:33',3,1),
(5,'CS2 klubová liga','PC hry',NULL,'team','running','2026-11-18 10:00:00','2026-11-17 10:00:00',8,2,5,60,'Herní myši pro vítězný tým',1,'2026-11-18 12:39:33',10,1),
(6,'Bleskový šach','šachy','Bleskovky 3+2, přihlaste se do uzávěrky.','individual','registration','2026-11-28 18:00:00','2026-11-27 18:00:00',16,NULL,NULL,30,NULL,0,'2026-11-18 12:39:33',5,1),
(7,'Pivní štafeta','pivo','Štafeta 4 × 0,5 l. Pijte zodpovědně.','team','registration','2026-12-02 18:00:00','2026-12-01 18:00:00',8,3,5,30,'Pivní korbely',0,'2026-11-18 12:39:33',4,1),
(8,'FIFA 26 turnaj','PC hry','Turnaj ve FIFA na PS5 v klubovně.','individual','pending','2026-12-08 18:00:00','2026-12-07 18:00:00',16,NULL,NULL,30,NULL,0,'2026-11-18 12:39:33',6,NULL),
(9,'Šipky ve dvojicích','šipky',NULL,'team','pending','2026-12-13 18:00:00','2026-12-12 18:00:00',8,2,2,30,NULL,0,'2026-11-18 12:39:33',2,NULL),
(10,'Karetní večer','karty',NULL,'individual','rejected','2026-11-25 18:00:00','2026-11-24 18:00:00',8,NULL,NULL,30,NULL,0,'2026-11-18 12:39:33',7,NULL);
/*!40000 ALTER TABLE `tournament` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `tournament_match`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tournament_match` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `round` smallint(6) NOT NULL,
  `position` smallint(6) NOT NULL,
  `score1` int(11) DEFAULT NULL,
  `score2` int(11) DEFAULT NULL,
  `scheduled_at` datetime DEFAULT NULL,
  `bye` tinyint(4) NOT NULL,
  `third_place` tinyint(4) NOT NULL,
  `tournament_id` int(11) NOT NULL,
  `participant1_id` int(11) DEFAULT NULL,
  `participant2_id` int(11) DEFAULT NULL,
  `winner_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_match_position` (`tournament_id`,`round`,`position`),
  KEY `IDX_BB0D551C33D1A3E7` (`tournament_id`),
  KEY `IDX_BB0D551CB29A9963` (`participant1_id`),
  KEY `IDX_BB0D551CA02F368D` (`participant2_id`),
  KEY `IDX_BB0D551C5DFCD4B8` (`winner_id`),
  CONSTRAINT `FK_BB0D551C33D1A3E7` FOREIGN KEY (`tournament_id`) REFERENCES `tournament` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_BB0D551C5DFCD4B8` FOREIGN KEY (`winner_id`) REFERENCES `participant` (`id`),
  CONSTRAINT `FK_BB0D551CA02F368D` FOREIGN KEY (`participant2_id`) REFERENCES `participant` (`id`),
  CONSTRAINT `FK_BB0D551CB29A9963` FOREIGN KEY (`participant1_id`) REFERENCES `participant` (`id`),
  CONSTRAINT `chk_match_score` CHECK (`score1` is null or `score1` >= 0 and `score2` >= 0 and `score1` <> `score2`)
) ENGINE=InnoDB AUTO_INCREMENT=56 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `tournament_match` WRITE;
/*!40000 ALTER TABLE `tournament_match` DISABLE KEYS */;
INSERT INTO `tournament_match` VALUES
(1,1,1,2,0,'2026-10-19 18:00:00',0,0,1,1,2,1),
(2,1,2,1,2,'2026-10-19 18:30:00',0,0,1,5,8,8),
(3,1,3,0,2,'2026-10-19 19:00:00',0,0,1,4,7,7),
(4,1,4,0,1,'2026-10-19 19:30:00',0,0,1,6,3,3),
(5,2,1,0,3,'2026-10-19 20:00:00',0,0,1,1,8,8),
(6,2,2,0,1,'2026-10-19 20:30:00',0,0,1,7,3,3),
(7,3,1,1,0,'2026-10-19 21:30:00',0,0,1,8,3,8),
(8,3,2,0,1,'2026-10-19 21:00:00',0,1,1,1,7,7),
(9,1,1,NULL,NULL,NULL,1,0,2,11,NULL,11),
(10,1,2,8,2,'2026-10-29 18:00:00',0,0,2,9,10,9),
(11,2,1,7,2,'2026-10-29 18:30:00',0,0,2,11,9,11),
(12,1,1,NULL,NULL,NULL,1,0,3,14,NULL,14),
(13,1,2,3,1,'2026-11-17 18:00:00',0,0,3,17,16,17),
(14,1,3,NULL,NULL,NULL,1,0,3,15,NULL,15),
(15,1,4,2,3,'2026-11-17 18:30:00',0,0,3,12,13,13),
(16,2,1,0,1,'2026-11-17 19:00:00',0,0,3,14,17,17),
(17,2,2,NULL,NULL,'2026-11-17 19:30:00',0,0,3,15,13,NULL),
(18,3,1,NULL,NULL,'2026-11-17 20:30:00',0,0,3,17,NULL,NULL),
(19,3,2,NULL,NULL,'2026-11-17 20:00:00',0,1,3,14,NULL,NULL),
(20,1,1,NULL,NULL,NULL,1,0,4,27,NULL,27),
(21,1,2,1,2,'2026-11-18 09:00:00',0,0,4,21,42,42),
(22,1,3,0,1,'2026-11-18 09:20:00',0,0,4,41,35,35),
(23,1,4,0,2,'2026-11-18 09:40:00',0,0,4,20,18,18),
(24,1,5,NULL,NULL,NULL,1,0,4,19,NULL,19),
(25,1,6,1,2,'2026-11-18 10:00:00',0,0,4,32,38,38),
(26,1,7,NULL,NULL,NULL,1,0,4,44,NULL,44),
(27,1,8,0,1,'2026-11-18 10:20:00',0,0,4,39,29,29),
(28,1,9,NULL,NULL,NULL,1,0,4,40,NULL,40),
(29,1,10,1,3,'2026-11-18 10:40:00',0,0,4,24,25,25),
(30,1,11,1,3,'2026-11-18 11:00:00',0,0,4,36,33,33),
(31,1,12,1,2,'2026-11-18 11:20:00',0,0,4,26,30,30),
(32,1,13,NULL,NULL,NULL,1,0,4,28,NULL,28),
(33,1,14,3,0,'2026-11-18 11:40:00',0,0,4,22,37,22),
(34,1,15,2,0,'2026-11-18 12:00:00',0,0,4,43,31,43),
(35,1,16,3,0,'2026-11-18 12:20:00',0,0,4,34,23,34),
(36,2,1,1,2,'2026-11-18 12:40:00',0,0,4,27,42,42),
(37,2,2,2,3,'2026-11-18 13:00:00',0,0,4,35,18,18),
(38,2,3,2,1,'2026-11-18 13:20:00',0,0,4,19,38,19),
(39,2,4,2,1,'2026-11-18 13:40:00',0,0,4,44,29,44),
(40,2,5,NULL,NULL,'2026-11-18 14:00:00',0,0,4,40,25,NULL),
(41,2,6,NULL,NULL,'2026-11-18 14:20:00',0,0,4,33,30,NULL),
(42,2,7,NULL,NULL,'2026-11-18 14:40:00',0,0,4,28,22,NULL),
(43,2,8,NULL,NULL,'2026-11-18 15:00:00',0,0,4,43,34,NULL),
(44,3,1,NULL,NULL,'2026-11-18 15:20:00',0,0,4,42,18,NULL),
(45,3,2,NULL,NULL,'2026-11-18 15:40:00',0,0,4,19,44,NULL),
(46,3,3,NULL,NULL,'2026-11-18 16:00:00',0,0,4,NULL,NULL,NULL),
(47,3,4,NULL,NULL,'2026-11-18 16:20:00',0,0,4,NULL,NULL,NULL),
(48,4,1,NULL,NULL,'2026-11-18 16:40:00',0,0,4,NULL,NULL,NULL),
(49,4,2,NULL,NULL,'2026-11-18 17:00:00',0,0,4,NULL,NULL,NULL),
(50,5,1,NULL,NULL,'2026-11-18 17:40:00',0,0,4,NULL,NULL,NULL),
(51,5,2,NULL,NULL,'2026-11-18 17:20:00',0,1,4,NULL,NULL,NULL),
(52,1,1,7,4,'2026-11-18 10:00:00',0,0,5,47,46,47),
(53,1,2,NULL,NULL,'2026-11-18 11:00:00',0,0,5,48,45,NULL),
(54,2,1,NULL,NULL,'2026-11-18 13:00:00',0,0,5,47,NULL,NULL),
(55,2,2,NULL,NULL,'2026-11-18 12:00:00',0,1,5,46,NULL,NULL);
/*!40000 ALTER TABLE `tournament_match` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

