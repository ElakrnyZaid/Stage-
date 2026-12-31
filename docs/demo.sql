
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `candidature` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `created_at` datetime NOT NULL,
  `nom_candidat` varchar(150) NOT NULL,
  `email_candidat` varchar(180) NOT NULL,
  `date_candidature` date NOT NULL,
  `statut` varchar(20) NOT NULL,
  `offre_stage_id` int(11) NOT NULL,
  `cv_filename` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_E33BD3B861D3AB38195A2A28` (`email_candidat`,`offre_stage_id`),
  KEY `IDX_E33BD3B8195A2A28` (`offre_stage_id`),
  CONSTRAINT `FK_E33BD3B8195A2A28` FOREIGN KEY (`offre_stage_id`) REFERENCES `offre_stage` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `candidature` WRITE;
/*!40000 ALTER TABLE `candidature` DISABLE KEYS */;
INSERT INTO `candidature` VALUES (1,'2026-12-28 00:00:00','Lina Alaoui','stage0@example.com','2026-12-28','Reçue',1,NULL),(2,'2026-12-21 00:00:00','Youssef Alaoui','stage1@example.com','2026-12-21','Retenue',2,NULL),(3,'2026-12-22 00:00:00','Salma Alaoui','stage2@example.com','2026-12-22','Reçue',2,NULL),(4,'2026-12-23 00:00:00','Mehdi Alaoui','stage3@example.com','2026-12-23','Refusée',2,NULL),(5,'2026-12-24 00:00:00','Aya Alaoui','stage4@example.com','2026-12-24','Retenue',2,NULL),(6,'2026-12-14 00:00:00','Omar Alaoui','stage5@example.com','2026-12-14','Reçue',3,NULL),(7,'2026-12-15 00:00:00','Imane Alaoui','stage6@example.com','2026-12-15','Refusée',3,NULL),(8,'2026-12-07 00:00:00','Nora Alaoui','stage7@example.com','2026-12-07','Reçue',4,NULL),(9,'2026-12-08 00:00:00','Adam Alaoui','stage8@example.com','2026-12-08','Retenue',4,NULL),(10,'2026-12-09 00:00:00','Rania Alaoui','stage9@example.com','2026-12-09','Reçue',4,NULL),(11,'2026-12-10 00:00:00','Lina Tahiri','stage10@example.com','2026-12-10','Refusée',4,NULL),(12,'2026-12-11 00:00:00','Youssef Tahiri','stage11@example.com','2026-12-11','Retenue',4,NULL),(13,'2026-11-30 00:00:00','Salma Tahiri','stage12@example.com','2026-11-30','Reçue',5,NULL),(14,'2026-12-01 00:00:00','Mehdi Tahiri','stage13@example.com','2026-12-01','Refusée',5,NULL),(15,'2026-12-02 00:00:00','Aya Tahiri','stage14@example.com','2026-12-02','Reçue',5,NULL),(16,'2026-11-23 00:00:00','Omar Tahiri','stage15@example.com','2026-11-23','Retenue',6,NULL),(17,'2026-11-16 00:00:00','Imane Tahiri','stage16@example.com','2026-11-16','Reçue',7,NULL),(18,'2026-11-17 00:00:00','Nora Tahiri','stage17@example.com','2026-11-17','Refusée',7,NULL),(19,'2026-11-18 00:00:00','Adam Tahiri','stage18@example.com','2026-11-18','Retenue',7,NULL),(20,'2026-11-19 00:00:00','Rania Tahiri','stage19@example.com','2026-11-19','Reçue',7,NULL),(21,'2026-11-09 00:00:00','Lina Bennani','stage20@example.com','2026-11-09','Refusée',8,NULL),(22,'2026-11-10 00:00:00','Youssef Bennani','stage21@example.com','2026-11-10','Reçue',8,NULL),(23,'2026-11-02 00:00:00','Salma Bennani','stage22@example.com','2026-11-02','Retenue',9,NULL),(24,'2026-11-03 00:00:00','Mehdi Bennani','stage23@example.com','2026-11-03','Reçue',9,NULL),(25,'2026-11-04 00:00:00','Aya Bennani','stage24@example.com','2026-11-04','Refusée',9,NULL),(26,'2026-11-05 00:00:00','Omar Bennani','stage25@example.com','2026-11-05','Retenue',9,NULL),(27,'2026-11-06 00:00:00','Imane Bennani','stage26@example.com','2026-11-06','Reçue',9,NULL),(28,'2026-10-26 00:00:00','Nora Bennani','stage27@example.com','2026-10-26','Refusée',10,NULL),(29,'2026-10-27 00:00:00','Adam Bennani','stage28@example.com','2026-10-27','Reçue',10,NULL),(30,'2026-10-28 00:00:00','Rania Bennani','stage29@example.com','2026-10-28','Retenue',10,NULL),(31,'2026-10-19 00:00:00','Lina Idrissi','stage30@example.com','2026-10-19','Reçue',11,NULL),(32,'2026-10-12 00:00:00','Youssef Idrissi','stage31@example.com','2026-10-12','Refusée',12,NULL),(33,'2026-10-13 00:00:00','Salma Idrissi','stage32@example.com','2026-10-13','Retenue',12,NULL),(34,'2026-10-14 00:00:00','Mehdi Idrissi','stage33@example.com','2026-10-14','Reçue',12,NULL),(35,'2026-10-15 00:00:00','Aya Idrissi','stage34@example.com','2026-10-15','Refusée',12,NULL),(36,'2026-10-05 00:00:00','Omar Idrissi','stage35@example.com','2026-10-05','Reçue',13,NULL),(37,'2026-10-06 00:00:00','Imane Idrissi','stage36@example.com','2026-10-06','Retenue',13,NULL),(38,'2026-09-28 00:00:00','Nora Idrissi','stage37@example.com','2026-09-28','Reçue',14,NULL),(39,'2026-09-29 00:00:00','Adam Idrissi','stage38@example.com','2026-09-29','Refusée',14,NULL),(40,'2026-09-30 00:00:00','Rania Idrissi','stage39@example.com','2026-09-30','Retenue',14,NULL),(41,'2026-10-01 00:00:00','Lina Amrani','stage40@example.com','2026-10-01','Reçue',14,NULL),(42,'2026-10-02 00:00:00','Youssef Amrani','stage41@example.com','2026-10-02','Refusée',14,NULL),(43,'2026-09-21 00:00:00','Salma Amrani','stage42@example.com','2026-09-21','Reçue',15,NULL),(44,'2026-09-22 00:00:00','Mehdi Amrani','stage43@example.com','2026-09-22','Retenue',15,NULL),(45,'2026-09-23 00:00:00','Aya Amrani','stage44@example.com','2026-09-23','Reçue',15,NULL),(46,'2026-09-14 00:00:00','Omar Amrani','stage45@example.com','2026-09-14','Refusée',16,NULL),(47,'2026-09-07 00:00:00','Imane Amrani','stage46@example.com','2026-09-07','Retenue',17,NULL),(48,'2026-09-08 00:00:00','Nora Amrani','stage47@example.com','2026-09-08','Reçue',17,NULL),(49,'2026-09-09 00:00:00','Adam Amrani','stage48@example.com','2026-09-09','Refusée',17,NULL),(50,'2026-09-10 00:00:00','Rania Amrani','stage49@example.com','2026-09-10','Reçue',17,NULL),(51,'2026-08-31 00:00:00','Lina El Fassi','stage50@example.com','2026-08-31','Retenue',18,NULL),(52,'2026-09-01 00:00:00','Youssef El Fassi','stage51@example.com','2026-09-01','Reçue',18,NULL),(53,'2026-08-24 00:00:00','Salma El Fassi','stage52@example.com','2026-08-24','Refusée',19,NULL),(54,'2026-08-25 00:00:00','Mehdi El Fassi','stage53@example.com','2026-08-25','Retenue',19,NULL),(55,'2026-08-26 00:00:00','Aya El Fassi','stage54@example.com','2026-08-26','Reçue',19,NULL),(56,'2026-08-27 00:00:00','Omar El Fassi','stage55@example.com','2026-08-27','Refusée',19,NULL),(57,'2026-08-28 00:00:00','Imane El Fassi','stage56@example.com','2026-08-28','Reçue',19,NULL),(58,'2026-08-17 00:00:00','Nora El Fassi','stage57@example.com','2026-08-17','Retenue',20,NULL),(59,'2026-08-18 00:00:00','Adam El Fassi','stage58@example.com','2026-08-18','Reçue',20,NULL),(60,'2026-08-19 00:00:00','Rania El Fassi','stage59@example.com','2026-08-19','Refusée',20,NULL),(61,'2026-08-10 00:00:00','Lina Saadi','stage60@example.com','2026-08-10','Retenue',21,NULL),(62,'2026-08-03 00:00:00','Youssef Saadi','stage61@example.com','2026-08-03','Reçue',22,NULL),(63,'2026-08-04 00:00:00','Salma Saadi','stage62@example.com','2026-08-04','Refusée',22,NULL),(64,'2026-08-05 00:00:00','Mehdi Saadi','stage63@example.com','2026-08-05','Reçue',22,NULL),(65,'2026-08-06 00:00:00','Aya Saadi','stage64@example.com','2026-08-06','Retenue',22,NULL),(66,'2026-07-27 00:00:00','Omar Saadi','stage65@example.com','2026-07-27','Reçue',23,NULL),(67,'2026-07-28 00:00:00','Imane Saadi','stage66@example.com','2026-07-28','Refusée',23,NULL),(68,'2026-07-20 00:00:00','Nora Saadi','stage67@example.com','2026-07-20','Retenue',24,NULL),(69,'2026-07-21 00:00:00','Adam Saadi','stage68@example.com','2026-07-21','Reçue',24,NULL),(70,'2026-07-22 00:00:00','Rania Saadi','stage69@example.com','2026-07-22','Refusée',24,NULL),(71,'2026-07-23 00:00:00','Lina Naciri','stage70@example.com','2026-07-23','Reçue',24,NULL),(72,'2026-07-24 00:00:00','Youssef Naciri','stage71@example.com','2026-07-24','Retenue',24,NULL),(73,'2026-07-13 00:00:00','Salma Naciri','stage72@example.com','2026-07-13','Reçue',25,NULL),(74,'2026-07-14 00:00:00','Mehdi Naciri','stage73@example.com','2026-07-14','Refusée',25,NULL),(75,'2026-07-15 00:00:00','Aya Naciri','stage74@example.com','2026-07-15','Retenue',25,NULL);
/*!40000 ALTER TABLE `candidature` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `doctrine_migration_versions` WRITE;
/*!40000 ALTER TABLE `doctrine_migration_versions` DISABLE KEYS */;
INSERT INTO `doctrine_migration_versions` VALUES ('DoctrineMigrations\\Version20261229112913','2026-12-29 12:29:18',149),('DoctrineMigrations\\Version20261229113731','2026-12-29 12:37:32',8);
/*!40000 ALTER TABLE `doctrine_migration_versions` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `entreprise` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `created_at` datetime NOT NULL,
  `nom` varchar(150) NOT NULL,
  `ville` varchar(100) NOT NULL,
  `secteur` varchar(100) NOT NULL,
  `email` varchar(180) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_D19FA606C6E55B543C3D9C3` (`nom`,`ville`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `entreprise` WRITE;
/*!40000 ALTER TABLE `entreprise` DISABLE KEYS */;
INSERT INTO `entreprise` VALUES (1,'2025-12-29 00:00:00','Capgemini Maroc','Casablanca','Informatique','contact0@example.com'),(2,'2025-12-29 00:00:00','Orange Maroc','Rabat','Télécoms','contact1@example.com'),(3,'2025-12-29 00:00:00','Maroc Telecom','Marrakech','Télécoms','contact2@example.com'),(4,'2025-12-29 00:00:00','OCP','Tanger','Industrie','contact3@example.com'),(5,'2025-12-29 00:00:00','Attijariwafa Bank','Fès','Banque','contact4@example.com'),(6,'2025-12-29 00:00:00','CGI Maroc','Agadir','Informatique','contact5@example.com'),(7,'2025-12-29 00:00:00','Inetum','Casablanca','Informatique','contact6@example.com'),(8,'2025-12-29 00:00:00','HPS','Rabat','Finance','contact7@example.com'),(9,'2025-12-29 00:00:00','Managem','Marrakech','Industrie','contact8@example.com'),(10,'2025-12-29 00:00:00','Royal Air Maroc','Tanger','Transport','contact9@example.com'),(11,'2025-12-29 00:00:00','inwi','Fès','Télécoms','contact10@example.com'),(12,'2025-12-29 00:00:00','Deloitte Maroc','Agadir','Conseil','contact11@example.com');
/*!40000 ALTER TABLE `entreprise` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `offre_stage` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `created_at` datetime NOT NULL,
  `titre` varchar(200) NOT NULL,
  `description` longtext NOT NULL,
  `duree_mois` int(11) NOT NULL,
  `lieu` varchar(150) NOT NULL,
  `date_limite` date NOT NULL,
  `entreprise_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_955674F2A4AEAFEA` (`entreprise_id`),
  CONSTRAINT `FK_955674F2A4AEAFEA` FOREIGN KEY (`entreprise_id`) REFERENCES `entreprise` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `offre_stage` WRITE;
/*!40000 ALTER TABLE `offre_stage` DISABLE KEYS */;
INSERT INTO `offre_stage` VALUES (1,'2026-12-26 00:00:00','Développeur PHP Symfony','Créer un portail de gestion avec Doctrine et Twig. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',1,'Casablanca','2027-02-07',1),(2,'2026-12-19 00:00:00','Développeur Full Stack','Relier une interface React à une API métier. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',2,'Rabat','2027-02-16',2),(3,'2026-12-12 00:00:00','Développeur Java Spring Boot','Tester des services REST avec Spring Boot. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',3,'Marrakech','2027-02-25',3),(4,'2026-12-05 00:00:00','Analyste Data','Construire un tableau de bord des ventes. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',4,'Tanger','2027-03-06',4),(5,'2026-11-28 00:00:00','Ingénieur réseaux','Documenter le réseau interne. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',6,'Fès','2027-01-26',5),(6,'2026-11-21 00:00:00','Assistant chef de projet','Préparer les revues de sprint. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',1,'Agadir','2027-02-04',6),(7,'2026-11-14 00:00:00','Développeur mobile','Concevoir une application de suivi des livraisons. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',2,'Casablanca','2027-02-13',7),(8,'2026-11-07 00:00:00','Designer UI/UX','Prototyper un parcours client accessible. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',3,'Rabat','2027-02-22',8),(9,'2026-10-31 00:00:00','Analyste cybersécurité','Classer les alertes du centre de supervision. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',4,'Marrakech','2027-01-14',9),(10,'2026-10-24 00:00:00','Administrateur de bases de données','Optimiser les requêtes de reporting. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',6,'Tanger','2027-01-23',10),(11,'2026-10-17 00:00:00','Développeur PHP Symfony','Créer un portail de gestion avec Doctrine et Twig. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',1,'Fès','2027-02-01',11),(12,'2026-10-10 00:00:00','Développeur Full Stack','Relier une interface React à une API métier. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',2,'Agadir','2027-02-10',12),(13,'2026-10-03 00:00:00','Développeur Java Spring Boot','Tester des services REST avec Spring Boot. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',3,'Agadir','2027-01-02',6),(14,'2026-09-26 00:00:00','Analyste Data','Construire un tableau de bord des ventes. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',4,'Casablanca','2027-01-11',7),(15,'2026-09-19 00:00:00','Ingénieur réseaux','Documenter le réseau interne. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',6,'Casablanca','2027-01-20',1),(16,'2026-09-12 00:00:00','Assistant chef de projet','Préparer les revues de sprint. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',1,'Rabat','2027-01-29',2),(17,'2026-09-05 00:00:00','Développeur mobile','Concevoir une application de suivi des livraisons. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',2,'Marrakech','2026-12-21',3),(18,'2026-08-29 00:00:00','Designer UI/UX','Prototyper un parcours client accessible. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',3,'Tanger','2026-12-30',4),(19,'2026-08-22 00:00:00','Analyste cybersécurité','Classer les alertes du centre de supervision. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',4,'Fès','2027-01-08',5),(20,'2026-08-15 00:00:00','Administrateur de bases de données','Optimiser les requêtes de reporting. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',6,'Agadir','2027-01-17',6),(21,'2026-08-08 00:00:00','Développeur PHP Symfony','Créer un portail de gestion avec Doctrine et Twig. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',1,'Casablanca','2026-12-09',7),(22,'2026-08-01 00:00:00','Développeur Full Stack','Relier une interface React à une API métier. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',2,'Casablanca','2026-12-18',1),(23,'2026-07-25 00:00:00','Développeur Java Spring Boot','Tester des services REST avec Spring Boot. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',3,'Rabat','2026-12-27',2),(24,'2026-07-18 00:00:00','Analyste Data','Construire un tableau de bord des ventes. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',4,'Marrakech','2027-01-05',3),(25,'2026-07-11 00:00:00','Ingénieur réseaux','Documenter le réseau interne. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.',6,'Tanger','2026-11-27',4);
/*!40000 ALTER TABLE `offre_stage` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

