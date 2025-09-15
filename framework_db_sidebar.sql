-- MySQL dump 10.13  Distrib 8.0.19, for Win64 (x86_64)
--
-- Host: localhost    Database: framework
-- ------------------------------------------------------
-- Server version	5.7.29-log

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `sb_grup_menu`
--

DROP TABLE IF EXISTS `sb_grup_menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sb_grup_menu` (
  `grup_menu_id` int(11) NOT NULL,
  `grup_menu_icon` text,
  `grup_menu_folder` text,
  `grup_menu_name` text NOT NULL,
  `grup_menu_url` text,
  `grup_menu_order` int(11) DEFAULT NULL,
  `grup_menu_parent` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`grup_menu_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sb_grup_menu`
--

LOCK TABLES `sb_grup_menu` WRITE;
/*!40000 ALTER TABLE `sb_grup_menu` DISABLE KEYS */;
INSERT INTO `sb_grup_menu` VALUES (1000,'<i class=\"fas fa-university\"></i>','master','Master',NULL,1000,NULL);
/*!40000 ALTER TABLE `sb_grup_menu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sb_grup_user`
--

DROP TABLE IF EXISTS `sb_grup_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sb_grup_user` (
  `grup_user_id` int(11) NOT NULL AUTO_INCREMENT,
  `grup_user_name` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`grup_user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sb_grup_user`
--

LOCK TABLES `sb_grup_user` WRITE;
/*!40000 ALTER TABLE `sb_grup_user` DISABLE KEYS */;
INSERT INTO `sb_grup_user` VALUES (1,'Super Administrator');
/*!40000 ALTER TABLE `sb_grup_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sb_mapping_staff_user`
--

DROP TABLE IF EXISTS `sb_mapping_staff_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sb_mapping_staff_user` (
  `mapping_staff_user_id` int(11) NOT NULL AUTO_INCREMENT,
  `staff_id` varchar(45) DEFAULT NULL,
  `grup_user_id` int(11) DEFAULT NULL,
  `khusus` varchar(45) DEFAULT NULL,
  `desc` varchar(45) DEFAULT NULL,
  `session` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`mapping_staff_user_id`),
  UNIQUE KEY `staff_id_UNIQUE` (`staff_id`),
  KEY `group_id_idx` (`grup_user_id`),
  CONSTRAINT `group_id` FOREIGN KEY (`grup_user_id`) REFERENCES `sb_grup_user` (`grup_user_id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sb_mapping_staff_user`
--

LOCK TABLES `sb_mapping_staff_user` WRITE;
/*!40000 ALTER TABLE `sb_mapping_staff_user` DISABLE KEYS */;
INSERT INTO `sb_mapping_staff_user` VALUES (1,'99999',1,NULL,NULL,NULL);
/*!40000 ALTER TABLE `sb_mapping_staff_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sb_mapping_user_menu`
--

DROP TABLE IF EXISTS `sb_mapping_user_menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sb_mapping_user_menu` (
  `mapping_user_menu_id` int(11) NOT NULL AUTO_INCREMENT,
  `grup_user_id` varchar(45) DEFAULT NULL,
  `grup_menu_id` int(11) DEFAULT NULL,
  `allow_insert` tinyint(1) DEFAULT '0',
  `allow_update` tinyint(1) DEFAULT '0',
  `allow_delete` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`mapping_user_menu_id`),
  KEY `menu_idx` (`grup_menu_id`),
  CONSTRAINT `menu` FOREIGN KEY (`grup_menu_id`) REFERENCES `sb_grup_menu` (`grup_menu_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sb_mapping_user_menu`
--

LOCK TABLES `sb_mapping_user_menu` WRITE;
/*!40000 ALTER TABLE `sb_mapping_user_menu` DISABLE KEYS */;
INSERT INTO `sb_mapping_user_menu` VALUES (1,'1',1000,1,1,1);
/*!40000 ALTER TABLE `sb_mapping_user_menu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `sidebar_view`
--

DROP TABLE IF EXISTS `sidebar_view`;
/*!50001 DROP VIEW IF EXISTS `sidebar_view`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `sidebar_view` AS SELECT 
 1 AS `grup_user_id`,
 1 AS `grup_menu_id`,
 1 AS `grup_menu_icon`,
 1 AS `grup_menu_folder`,
 1 AS `grup_menu_name`,
 1 AS `grup_menu_url`,
 1 AS `grup_menu_order`,
 1 AS `grup_menu_parent`,
 1 AS `allow_insert`,
 1 AS `allow_update`,
 1 AS `allow_delete`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `user_priv`
--

DROP TABLE IF EXISTS `user_priv`;
/*!50001 DROP VIEW IF EXISTS `user_priv`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `user_priv` AS SELECT 
 1 AS `staff_id`,
 1 AS `grup_user_name`,
 1 AS `grup_user_id`,
 1 AS `khusus`,
 1 AS `session`*/;
SET character_set_client = @saved_cs_client;

--
-- Final view structure for view `sidebar_view`
--

/*!50001 DROP VIEW IF EXISTS `sidebar_view`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `sidebar_view` AS select `mum`.`grup_user_id` AS `grup_user_id`,`mum`.`grup_menu_id` AS `grup_menu_id`,`sgm`.`grup_menu_icon` AS `grup_menu_icon`,`sgm`.`grup_menu_folder` AS `grup_menu_folder`,`sgm`.`grup_menu_name` AS `grup_menu_name`,`sgm`.`grup_menu_url` AS `grup_menu_url`,`sgm`.`grup_menu_order` AS `grup_menu_order`,`sgm`.`grup_menu_parent` AS `grup_menu_parent`,`mum`.`allow_insert` AS `allow_insert`,`mum`.`allow_update` AS `allow_update`,`mum`.`allow_delete` AS `allow_delete` from (`sb_mapping_user_menu` `mum` join `sb_grup_menu` `sgm` on((`mum`.`grup_menu_id` = `sgm`.`grup_menu_id`))) order by `mum`.`grup_user_id`,cast(`mum`.`grup_menu_id` as unsigned) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `user_priv`
--

/*!50001 DROP VIEW IF EXISTS `user_priv`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `user_priv` AS select `a`.`staff_id` AS `staff_id`,`b`.`grup_user_name` AS `grup_user_name`,`a`.`grup_user_id` AS `grup_user_id`,`a`.`khusus` AS `khusus`,`a`.`session` AS `session` from (`sb_mapping_staff_user` `a` left join `sb_grup_user` `b` on((`a`.`grup_user_id` = `b`.`grup_user_id`))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2021-03-24  9:02:50
