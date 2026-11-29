
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `categorie`;
CREATE TABLE `categorie` (
  `id_categorie` int(11) NOT NULL,
  `nom_categorie` varchar(50) NOT NULL,
  UNIQUE KEY `id_categorie` (`id_categorie`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

LOCK TABLES `categorie` WRITE;
/*!40000 ALTER TABLE `categorie` DISABLE KEYS */;
INSERT INTO `categorie` VALUES (2,'Lunetterie');
INSERT INTO `categorie` VALUES (3,'Contactologie');
INSERT INTO `categorie` VALUES (4,'Atelier optique');
INSERT INTO `categorie` VALUES (5,'Verres optiques');
INSERT INTO `categorie` VALUES (6,'Conseil client');
/*!40000 ALTER TABLE `categorie` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `client`;
CREATE TABLE `client` (
  `id_client` int(100) NOT NULL,
  `nom_client` varchar(100) NOT NULL,
  UNIQUE KEY `id_client` (`id_client`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

LOCK TABLES `client` WRITE;
/*!40000 ALTER TABLE `client` DISABLE KEYS */;
/*!40000 ALTER TABLE `client` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `fournisseur`;
CREATE TABLE `fournisseur` (
  `idfournisseur` int(11) NOT NULL auto_increment,
  `nom` varchar(100) default NULL,
  `responsable` varchar(100) default NULL,
  `adresse` varchar(200) default NULL,
  `ville` varchar(100) default NULL,
  `telephone` varchar(20) default NULL,
  `email` varchar(100) default NULL,
  PRIMARY KEY  (`idfournisseur`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

LOCK TABLES `fournisseur` WRITE;
/*!40000 ALTER TABLE `fournisseur` DISABLE KEYS */;
INSERT INTO `fournisseur` VALUES (1,'Optique Atlas','Said Chafik','12 Avenue Hassan II','Casablanca','0522123456','contact@optiqueatlas.ma');
INSERT INTO `fournisseur` VALUES (2,'Vision Tanger','Youssef El Idrissi','45 Rue Mohammed V','Tanger','0539932145','info@visiontanger.ma');
INSERT INTO `fournisseur` VALUES (3,'Optic Rabat','Karim Bennis','8 Avenue Fal Ould Oumeir','Rabat','0537765432','contact@opticrabat.ma');
INSERT INTO `fournisseur` VALUES (4,'Lunettes Agadir','Said Amrani','21 Boulevard Hassan I','Agadir','0528234567','service@lunettesagadir.ma');
INSERT INTO `fournisseur` VALUES (5,'Optique Fes','Hassan Fassi','15 Rue Allal Ben Abdellah','Fes','0535647382','contact@optiquefes.ma');
/*!40000 ALTER TABLE `fournisseur` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `lentille`;
CREATE TABLE `lentille` (
  `idlentille` varchar(10) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `marque` varchar(5) default NULL,
  `type` enum('journaliÃ¨re','hebdomadaire','mensuelle','annuelle') default NULL,
  `materiau` varchar(50) default NULL,
  `correction` enum('sphÃ©rique','torique','multifocale') default NULL,
  `couleur` varchar(50) default NULL,
  `diametre` decimal(4,1) default NULL,
  `rayon_courbure` decimal(4,2) default NULL,
  `puissance_min` decimal(5,2) default NULL,
  `puissance_max` decimal(5,2) default NULL,
  `prix` decimal(10,2) default NULL,
  `stock` int(11) default '0',
  `idfournisseur` int(11) default NULL,
  `description` varchar(255) default NULL,
  PRIMARY KEY  (`idlentille`),
  KEY `idmarque` (`marque`),
  KEY `idfournisseur` (`idfournisseur`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

LOCK TABLES `lentille` WRITE;
/*!40000 ALTER TABLE `lentille` DISABLE KEYS */;
INSERT INTO `lentille` VALUES ('LT001','Acuvue Oasys','CK','hebdomadaire','Silicone-hydrogel','sphÃ©rique','transparent','14.0','8.40','-6.00','4.00','180.00',50,1,'Lentille haute respirabilitÃ© pour port prolongÃ©');
INSERT INTO `lentille` VALUES ('LT002','Air Optix Night & Day','OK','mensuelle','Silicone-hydrogel','sphÃ©rique','bleu clair','13.8','8.60','-8.00','6.00','220.00',40,2,'Lentille mensuelle autorisÃ©e pour le port nocturne');
INSERT INTO `lentille` VALUES ('LT003','Bausch Soflens Toric','RB','mensuelle','Hydrogel','torique','gris','14.5','8.50','-4.00','2.00','260.00',30,3,'Lentille torique pour correction de l astigmatisme');
/*!40000 ALTER TABLE `lentille` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `marque`;
CREATE TABLE `marque` (
  `idmarque` varchar(10) NOT NULL,
  `nom` varchar(100) default NULL,
  `pays` varchar(100) default NULL,
  `description` varchar(255) default NULL,
  PRIMARY KEY  (`idmarque`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

LOCK TABLES `marque` WRITE;
/*!40000 ALTER TABLE `marque` DISABLE KEYS */;
INSERT INTO `marque` VALUES ('M001','Ray-Ban','USA','Marque cÃ©lÃ¨bre de lunettes de soleil et montures');
INSERT INTO `marque` VALUES ('M002','Oakley','USA','Marque spÃ©cialisÃ©e dans les lunettes sportives');
INSERT INTO `marque` VALUES ('M003','Carrera','Autriche','Marque connue pour ses lunettes de soleil sport');
INSERT INTO `marque` VALUES ('M004','Police','Italie','Marque de lunettes au style urbain');
INSERT INTO `marque` VALUES ('M005','Persol','Italie','Marque italienne de lunettes haut de gamme');
INSERT INTO `marque` VALUES ('M006','Tom Ford','USA','Marque de mode produisant des lunettes de luxe');
INSERT INTO `marque` VALUES ('M007','Gucci','Italie','Marque de luxe proposant des lunettes Ã©lÃ©gantes');
INSERT INTO `marque` VALUES ('M008','Prada','Italie','Marque italienne de mode avec lunettes premium');
INSERT INTO `marque` VALUES ('M009','Versace','Italie','Marque de mode italienne de luxe');
INSERT INTO `marque` VALUES ('M010','Emporio Armani','Italie','Ligne de mode Armani avec lunettes modernes');
INSERT INTO `marque` VALUES ('M011','Dolce & Gabbana','Italie','Marque de luxe italienne trÃ¨s populaire');
INSERT INTO `marque` VALUES ('M012','Chanel','France','Maison de haute couture produisant des lunettes');
INSERT INTO `marque` VALUES ('M013','Dior','France','Marque de luxe franÃ§aise avec lunettes Ã©lÃ©gantes');
INSERT INTO `marque` VALUES ('M014','Burberry','Royaume-Uni','Marque britannique de mode et accessoires');
INSERT INTO `marque` VALUES ('M015','Hugo Boss','Allemagne','Marque allemande de mode et lunettes');
INSERT INTO `marque` VALUES ('M016','Essilor','France','Leader mondial des verres correcteurs');
INSERT INTO `marque` VALUES ('M017','Zeiss','Allemagne','Entreprise spÃ©cialisÃ©e en optique de prÃ©cision');
INSERT INTO `marque` VALUES ('M018','Hoya','Japon','Fabricant japonais de verres optiques');
INSERT INTO `marque` VALUES ('M019','Nikon','Japon','Marque connue pour les verres et instruments optiques');
INSERT INTO `marque` VALUES ('M020','Rodenstock','Allemagne','Fabricant allemand de verres et montures');
INSERT INTO `marque` VALUES ('M021','Seiko','Japon','Marque japonaise produisant des verres optiques');
INSERT INTO `marque` VALUES ('M022','Shamir','IsraÃ«l','Fabricant international de verres ophtalmiques');
INSERT INTO `marque` VALUES ('M023','Tokai','Japon','Fabricant japonais de verres optiques');
INSERT INTO `marque` VALUES ('M024','Lacoste','France','Marque franÃ§aise de sport et mode');
INSERT INTO `marque` VALUES ('M025','Puma','Allemagne','Marque sportive proposant lunettes et accessoires');
INSERT INTO `marque` VALUES ('M026','Adidas','Allemagne','Marque sportive internationale');
INSERT INTO `marque` VALUES ('M027','Guess','USA','Marque de mode amÃ©ricaine avec lunettes tendance');
INSERT INTO `marque` VALUES ('M028','Calvin Klein','USA','Marque de mode amÃ©ricaine minimaliste');
INSERT INTO `marque` VALUES ('M029','Montblanc','Allemagne','Marque de luxe connue pour ses accessoires');
/*!40000 ALTER TABLE `marque` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `monture`;
CREATE TABLE `monture` (
  `idmonture` int(11) NOT NULL auto_increment,
  `reference` varchar(50) NOT NULL,
  `modele` varchar(100) default NULL,
  `couleur` varchar(50) default NULL,
  `materiau` varchar(50) default NULL,
  `genre` enum('homme','femme','enfant','mixte') default NULL,
  `prix` decimal(10,2) default NULL,
  `stock` int(11) default '0',
  `idmarque` varchar(10) default NULL,
  `idfournisseur` int(11) default NULL,
  `idcategorie` varchar(10) default NULL,
  `description` varchar(255) default NULL,
  PRIMARY KEY  (`idmonture`),
  KEY `idmarque` (`idmarque`),
  KEY `idfournisseur` (`idfournisseur`),
  KEY `idcategorie` (`idcategorie`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;

LOCK TABLES `monture` WRITE;
/*!40000 ALTER TABLE `monture` DISABLE KEYS */;
INSERT INTO `monture` VALUES (11,'CH011','Paris Chic','Noir','AcÃ©tate','femme','2800.00',6,'CH',2,'CAT07','Monture Ã©lÃ©gante inspirÃ©e de la mode parisienne');
INSERT INTO `monture` VALUES (12,'TF012','Luxury Vision','Marron','AcÃ©tate','homme','3200.00',5,'TF',3,'CAT08','Monture haut de gamme avec finition premium');
INSERT INTO `monture` VALUES (13,'VS013','Golden Frame','DorÃ©','MÃ©tal','femme','3500.00',3,'VS',1,'CAT07','Monture luxe avec dÃ©tails dorÃ©s');
INSERT INTO `monture` VALUES (14,'AD014','Sport Active','Bleu/Noir','Plastique','homme','1300.00',14,'AD',5,'CAT08','Monture sportive lÃ©gÃ¨re');
INSERT INTO `monture` VALUES (15,'NK015','Optic Clear','Transparent','Plastique','mixte','1700.00',10,'NK',4,'CAT01','Monture discrÃ¨te et lÃ©gÃ¨re');
INSERT INTO `monture` VALUES (16,'MB016','Executive Line','Gris foncÃ©','Titane','homme','2900.00',7,'MB',3,'CAT08','Monture Ã©lÃ©gante pour cadres');
INSERT INTO `monture` VALUES (17,'PL017','Street Style','Noir mat','Plastique','mixte','1500.00',11,'PL',2,'CAT01','Monture urbaine moderne');
INSERT INTO `monture` VALUES (18,'PM018','Kids Sport','Vert','Plastique','enfant','800.00',18,'PM',5,'CAT06','Monture rÃ©sistante pour enfants actifs');
INSERT INTO `monture` VALUES (19,'BV019','Italian Elegance','Bordeaux','AcÃ©tate','femme','3100.00',4,'BV',1,'CAT07','Monture italienne Ã©lÃ©gante');
/*!40000 ALTER TABLE `monture` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `ordonnance`;
CREATE TABLE `ordonnance` (
  `idordonnance` int(11) NOT NULL auto_increment,
  `idpatient` int(11) NOT NULL,
  `date_ordonnance` date NOT NULL,
  `medecin` varchar(100) default NULL,
  `od_sphere` decimal(5,2) default NULL,
  `od_cylindre` decimal(5,2) default NULL,
  `od_axe` int(3) default NULL,
  `od_addition` decimal(4,2) default NULL,
  `og_sphere` decimal(5,2) default NULL,
  `og_cylindre` decimal(5,2) default NULL,
  `og_axe` int(3) default NULL,
  `og_addition` decimal(4,2) default NULL,
  `ecart_pupillaire_vl` decimal(4,1) default NULL,
  `ecart_pupillaire_vp` decimal(4,1) default NULL,
  `idmonture` int(11) default NULL,
  `idverre_od` varchar(10) default NULL,
  `idverre_og` varchar(10) default NULL,
  `idlentille` varchar(10) default NULL,
  `remarques` text,
  `date_creation` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`idordonnance`),
  KEY `idpatient` (`idpatient`),
  KEY `idmonture` (`idmonture`),
  KEY `idverre_od` (`idverre_od`),
  KEY `idverre_og` (`idverre_og`),
  KEY `idlentille` (`idlentille`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

LOCK TABLES `ordonnance` WRITE;
/*!40000 ALTER TABLE `ordonnance` DISABLE KEYS */;
INSERT INTO `ordonnance` VALUES (1,1,'2026-01-15','Dr. Khalid Mansouri','-2.50','-0.75',180,NULL,'-3.00','-0.50',175,NULL,'64.0','61.0',11,'ES19','ES19',NULL,'Patient myope, port de lunettes conseillÃ© en permanence','2026-04-24 09:47:17');
INSERT INTO `ordonnance` VALUES (2,2,'2026-02-03','Dr. Nadia Berrada','1.25',NULL,NULL,'2.00','1.50',NULL,NULL,'2.00','62.0','59.5',15,'HO17','HO17',NULL,'Presbytie dÃ©butante, verres progressifs recommandÃ©s','2026-04-24 09:47:17');
INSERT INTO `ordonnance` VALUES (3,3,'2026-02-20','Dr. Youssef Kettani','-1.00','-1.25',90,NULL,'-1.25','-1.00',85,NULL,'66.0','63.0',NULL,NULL,NULL,'LT003','Astigmatisme, prÃ©fÃ¨re les lentilles toriques aux lunettes','2026-04-24 09:47:17');
INSERT INTO `ordonnance` VALUES (4,4,'2026-03-10','Dr. Khalid Mansouri','-4.50','-0.25',170,NULL,'-4.00','-0.50',165,NULL,'60.0','57.5',19,'ZE18','ZE18',NULL,'Forte myopie, verres Ã  indice Ã©levÃ© conseillÃ©s','2026-04-24 09:47:17');
INSERT INTO `ordonnance` VALUES (5,5,'2026-04-01','Dr. Amina Touzani','2.00',NULL,NULL,NULL,'1.75',NULL,NULL,NULL,'58.0','55.0',18,'NK15','NK15',NULL,'HypermÃ©tropie lÃ©gÃ¨re, enfant - monture souple recommandÃ©e','2026-04-24 09:47:17');
INSERT INTO `ordonnance` VALUES (6,2,'2026-04-24','mmmmm','-0.25','0.25',1,'0.25','0.25','0.25',1,'0.25','0.5','0.5',16,'ES18',NULL,NULL,'aucun','2026-04-24 10:00:58');
/*!40000 ALTER TABLE `ordonnance` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `patient`;
CREATE TABLE `patient` (
  `id` int(11) NOT NULL auto_increment,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `date_naissance` date default NULL,
  `sexe` enum('M','F','Autre') default NULL,
  `telephone` varchar(20) default NULL,
  `email` varchar(100) default NULL,
  `adresse` text,
  `code_postal` varchar(10) default NULL,
  `ville` varchar(50) default NULL,
  `numero_securite_sociale` varchar(15) default NULL,
  `nom_mutuelle` varchar(100) default NULL,
  `numero_adherent_mutuelle` varchar(50) default NULL,
  `date_creation` timestamp NOT NULL default CURRENT_TIMESTAMP,
  `notes_importantes` text,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

LOCK TABLES `patient` WRITE;
/*!40000 ALTER TABLE `patient` DISABLE KEYS */;
INSERT INTO `patient` VALUES (1,'Bennani','Amine','1992-05-14','M','0612345678','amine.bennani@email.com',NULL,NULL,'Casablanca',NULL,'CNSS','123456789','2026-04-24 07:41:53',NULL);
INSERT INTO `patient` VALUES (2,'Alami','Sara','2001-11-23','F','0623456789','sara.alami@email.com',NULL,NULL,'Rabat',NULL,'CNOPS','987654321','2026-04-24 07:41:53',NULL);
INSERT INTO `patient` VALUES (3,'Mansouri','Omar','1965-02-10','M','0634567890','o.mansouri@email.com',NULL,NULL,'Tanger',NULL,'Saham Assurance','A552233','2026-04-24 07:41:53',NULL);
INSERT INTO `patient` VALUES (4,'Idrissi','Leila','1988-08-30','F','0645678901','leila.id@email.com',NULL,NULL,'Marrakech',NULL,'RMA Watanya','B998877','2026-04-24 07:41:53',NULL);
INSERT INTO `patient` VALUES (5,'Tazi','Yassine','2010-04-12','M','0656789012','parent.tazi@email.com',NULL,NULL,'FÃ¨s',NULL,'AXA Assurance','C112233','2026-04-24 07:41:53',NULL);
/*!40000 ALTER TABLE `patient` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `verre`;
CREATE TABLE `verre` (
  `code_verre` varchar(10) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `type_verre` varchar(50) NOT NULL,
  `indice` varchar(10) NOT NULL,
  `traitement` varchar(50) default NULL,
  `prix` decimal(10,2) NOT NULL,
  `code_fournisseur` varchar(10) default NULL,
  `description` text,
  PRIMARY KEY  (`code_verre`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

LOCK TABLES `verre` WRITE;
/*!40000 ALTER TABLE `verre` DISABLE KEYS */;
INSERT INTO `verre` VALUES ('ES15','Essilor Standard','Simple','1.50','Antireflet','350.00','ES','Verre simple vision');
INSERT INTO `verre` VALUES ('ES16','Essilor Aminci','Simple','1.60','Antireflet','500.00','ES','Verre aminci');
INSERT INTO `verre` VALUES ('HO16','Hoya Premium','Simple','1.60','Antireflet','520.00','HO','Verre haute qualitÃ©');
/*!40000 ALTER TABLE `verre` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

