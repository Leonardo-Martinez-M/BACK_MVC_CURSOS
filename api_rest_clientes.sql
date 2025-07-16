-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: localhost    Database: api_rest
-- ------------------------------------------------------
-- Server version	9.3.0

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
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clientes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` text NOT NULL,
  `apellido` text NOT NULL,
  `email` text NOT NULL,
  `id_cliente` text NOT NULL,
  `llave_secreta` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clientes`
--

LOCK TABLES `clientes` WRITE;
/*!40000 ALTER TABLE `clientes` DISABLE KEYS */;
INSERT INTO `clientes` VALUES (1,'Empresa','Cursos','empresa@cursos.com','a2ya10a1Dr1WY/GrB99.zssr.4n6ex0cy5MS3cBNe6G0MhHEKwgwYnzugb4K','o2yo12oPGJq.G72z9uF39Hw8bEYte3SGa6WkBslKwmgN2BDTpjq4rTmJUR26','2019-12-13 23:34:37','2019-12-13 23:34:37'),(2,'Juan','Urrego','juan@gmail.com','a2ya10aOOhStuSIdnoYVqXgLh3exO9VIdBMIS5/BwtEbyYZ7YGItI2pWv5Hq','o2yo12o6V0RHuvNjpSHRxjvUbGTgOMsOcVjX3RkOg0MX8C.orU0loT0mVo0q','2019-12-13 23:35:01','2019-12-13 23:35:01'),(3,'Ana','Monsalve','ana@hotmail.com','a2ya10aMuahxUWc/.BW1wCVauXY4.ReZk43j4Oj5Cs2H6cloudinaryAVHwo.i','o2yo12oQDBwoYmZX2G.1WqahB7t2eBNXD2W1GIgyvLPvJCZVbo8NumL3PwRC','2019-12-13 23:35:16','2019-12-13 23:35:16'),(7,'Diego','Perez','diego@gmail.com','a2aa07adfhdfrexfhgdfhdferttgevvOSMMdMWxwqCvMWgKzQQXLdns/Vnsq','o2ao07odfhdfrexfhgdfhdferttgeBsYFw7JL1KxXkyss9hLy0PqUKdscY5i',NULL,NULL),(8,'Maria','Del Valle','maria@gmail.com','a2aa07adfhdfrexfhgdfhdferttgeEcPNgBOUduvYGHBLRqF37K2c5skRXOa','o2ao07odfhdfrexfhgdfhdferttge3tWe/tV9aVZB0zJ08vkFW/2DdEMBIx2','2019-12-13 21:43:34','2019-12-13 21:43:34'),(9,'Miguel','Angel','migeu@gmail.com','a2aa07adfhdfrexfhgdfhdferttgeT/jYg9QsD6p1VeaivGTnQX5G2FHI5SC','o2ao07odfhdfrexfhgdfhdferttgeA8f5GUl2rhKihaqmWWmZqlokTwioKze',NULL,NULL),(10,'Jose','Angel','jose@gmail.com','a2aa07adfhdfrexfhgdfhdferttgexMrmb1lhVfU4lnaPczfP5LUQUcW.qZq','o2ao07odfhdfrexfhgdfhdferttgeTrqQbttato9j5CJDLL/xM0/NlPg0R12','2019-12-17 07:01:37','2019-12-17 07:01:37'),(11,'Arturo','Gómez','arturo@gmail.com','a2aa07aafartwetsdAD52356FEDGe6fBD.fdJrbQQTgxeONzA8QZYFhhLA9u','o2ao07oafartwetsdAD52356FEDGei4/zVpERdu0u5N.7gpClej/4nUCyXKK','2019-12-18 12:00:40','2019-12-18 12:00:40'),(12,'Elizabeth','Valencia','eli@gmail.com','a2ya10adINcsRqFRZCDPj977DuVO.cETYbxAbNG6cZRby3BQvHDlvwg0dkHW','o2yo12oe4.fd83w./VyczQ5l05J5eSLrxAISc2B3zhOHJMRKKeP9ZMeo2WfS','2019-12-19 01:36:56','2019-12-19 01:36:56'),(13,'luis','bueno','luis@gmail.com','c2ac07cafartwetsdAD52356FEDGehMHduF/G6ATd6dSOLRP5WPKDb0QCtn6','a2aa07aafartwetsdAD52356FEDGeHdHfSI7pfisajXLqOsrxta6maF3XY6C','2022-06-21 16:26:03','2022-06-21 16:26:03'),(14,'luis','bueno','luris@gmail.com','c2ac07cafartwetsdAD52356FEDGe/ZBr9OdN8guiovpJ3REFPV88E9TiH42','a2aa07aafartwetsdAD52356FEDGeFy0rZbDYfn1lUkS8qlWyVoOZQUYzUk6','2022-06-21 16:26:26','2022-06-21 16:26:26'),(15,'luis','bueno','lurivs@gmail.com','c2ac07cafartwetsdAD52356FEDGeEGm2e8rjhXqe4L.cNRvHzjes65qhP1a','a2aa07aafartwetsdAD52356FEDGeW8pFNWBPuAQH/l1Ctpf4voFuXf.MpjO','2022-06-21 16:27:37','2022-06-21 16:27:37'),(16,'luis','bueno','nuenro3@gmail.com','c2ac07cafartwetsdAD52356FEDGe8.UseCmxDUu91wfiDY7HZlPxljJlZ2i','a2aa07aafartwetsdAD52356FEDGejvhRQ4gfurLHajAgoaZeypK5dZch/e6','2022-06-21 16:29:07','2022-06-21 16:29:07'),(17,'Admin','Creador','Admin@1234.com','a2ycy5MS3cBNe6G0MhHEKwgwYnzugb4K','Admin1234',NULL,NULL),(18,'Martin','Martinez','Martin.M@gmail.com','a2ycy5MS3cBNe6G0MhHEKwgwYnzugb4K','Admin1234','2025-06-11 21:13:08','2025-06-11 21:13:08'),(19,'JUARES','Martinez','Martin.J@gmail.com','a2ycy5MS3cBNe6G0MhHEKwgwYnzugb4K','Admin1234','2025-06-12 22:27:06','2025-06-12 22:27:06');
/*!40000 ALTER TABLE `clientes` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-06-18 16:16:09
