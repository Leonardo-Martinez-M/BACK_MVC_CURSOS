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
-- Table structure for table `ordenes_cliente`
--

DROP TABLE IF EXISTS `ordenes_cliente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ordenes_cliente` (
  `id_orden` int NOT NULL AUTO_INCREMENT,
  `id_clientes_cursos` int NOT NULL,
  `id_metodo_pago` int NOT NULL,
  `fecha_orden` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_orden`),
  KEY `fk_ordenes_cliente_clientes_cursos_idx` (`id_clientes_cursos`),
  KEY `fk_ordenes_cliente_metodos_pago_idx` (`id_metodo_pago`),
  CONSTRAINT `fk_ordenes_cliente_clientes_cursos` FOREIGN KEY (`id_clientes_cursos`) REFERENCES `clientes_cursos` (`id_clientes_cursos`),
  CONSTRAINT `fk_ordenes_cliente_metodos_pago` FOREIGN KEY (`id_metodo_pago`) REFERENCES `metodos_pago` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ordenes_cliente`
--

LOCK TABLES `ordenes_cliente` WRITE;
/*!40000 ALTER TABLE `ordenes_cliente` DISABLE KEYS */;
INSERT INTO `ordenes_cliente` VALUES (1,1,1,'2025-06-18 06:17:52',150.00,'2025-06-18 06:17:52','2025-06-18 06:17:52'),(2,2,2,'2025-06-18 06:17:52',200.00,'2025-06-18 06:17:52','2025-06-18 06:17:52'),(3,3,3,'2025-06-18 06:17:52',300.00,'2025-06-18 06:17:52','2025-06-18 06:17:52'),(4,4,1,'2025-06-18 06:17:52',150.00,'2025-06-18 06:17:52','2025-06-18 06:17:52'),(5,5,5,'2025-06-18 06:17:52',180.00,'2025-06-18 06:17:52','2025-06-18 06:17:52');
/*!40000 ALTER TABLE `ordenes_cliente` ENABLE KEYS */;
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
