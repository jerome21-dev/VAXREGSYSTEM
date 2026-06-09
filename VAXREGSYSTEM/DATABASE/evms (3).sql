-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 14, 2026 at 11:37 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `evms`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `acc_no` int(11) NOT NULL,
  `emp_id` varchar(10) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `acc_type` varchar(255) NOT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `acc_status` varchar(255) NOT NULL,
  `creation_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`acc_no`, `emp_id`, `username`, `password`, `acc_type`, `reset_token`, `acc_status`, `creation_date`) VALUES
(9, 'TGH-0310', 'admin', '$2y$10$KwuU4d90qeb79x1arRAinuXejKQ1D.0UnVJZ8S51ysNNHCoMpvHJ2', 'Administrator', NULL, 'Active', '2026-05-07 09:10:40'),
(10, 'TGH-0448', 'admin123', '$2y$10$BF7XGTlkwea9Edk0lzmvnOWJWt8EgxtZq3.inqQuN/HS17n6gKs/O', 'Administrator', NULL, 'Pending', '2026-05-07 04:31:11');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `emp_id` varchar(11) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `mname` varchar(255) DEFAULT NULL,
  `ename` varchar(255) DEFAULT NULL,
  `birthday` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `contact_no` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `position` varchar(255) NOT NULL,
  `office_unit` varchar(255) DEFAULT NULL,
  `emp_type` varchar(255) DEFAULT NULL,
  `emp_status` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`emp_id`, `lname`, `fname`, `mname`, `ename`, `birthday`, `address`, `contact_no`, `email`, `position`, `office_unit`, `emp_type`, `emp_status`) VALUES
('TGH-0384', 'Abad', 'Chrissie Gayle', 'Francisco', NULL, '1990-07-23', 'Pulong San Miguel, Talavera, Nueva Ecija', '09051297668', NULL, 'Nursing Attendant', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0461', 'Abad', 'Christian Jeremy', 'Francisco', NULL, '1997-06-26', 'Pag-Asa District, Talavera, Nueva Ecija', '09064682500', 'je@gmail.com', 'Administrative Aide Iii', 'Billing', 'Contract of Service', 'Active'),
('TGH-0535', 'Alabado', 'Romeo', 'Lopez', NULL, '1971-01-17', '299 Zone 7 Matias District, Talavera, Nueva Ecija', '09365032320', 'd@gmail.com', 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0454', 'Alacar', 'Anna Marie', 'Juan', NULL, '1993-07-22', 'Malayantoc, Santo Domingo, Nueva Ecija', '09776093908', NULL, 'Accountant Ii', NULL, 'Permanent', 'Active'),
('TGH-0448', 'Alcantara', 'Ronel', 'Nogal', NULL, '1994-01-01', 'San Miguel Na Munti, Talavera, Nueva Ecija', '09268484212', 'a@gmail.com', 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0590', 'Alcantara', 'Joshua', 'Inotiba', NULL, '1999-12-15', '558, District 5, San Pascual, Talavera, Nueva Ecija', '09266084019', '', 'Administrative Aide Vi', 'Billing', 'Contract of Service', 'Active'),
('TGH-0310', 'Alcantara', 'Jerome', 'Amozo', '', '1998-03-21', 'Pinagpanaan, Talavera, Nueva Ecija', '09761279122', 'jeje@gmail.com', 'Administrative Assistant Ii', 'Accounting', 'Permanent', 'Active'),
('TGH-0459', 'Alla', 'Sean James', 'Verendia', NULL, '1989-01-14', 'San Francisco, Sto. Domingo, Nueva Ecija', '09691833516', 'sa@gmail.co', 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0366', 'Ancheta', 'Jerika Maleth', 'Benigno', NULL, '1984-08-29', 'Villa Ofelia, Cabanatuan City, Nueva Ecija', '09175504101', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0595', 'Andres', 'Andrew', 'Laus', NULL, '1985-07-04', 'Purok 5 Brgy Kabulihan Sagaba Sto.Domingo Nueva Ecija', '09998717394', 'sample@gmail.com', 'Electrician', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0492', 'Angeles', 'Reimhar', 'Bernabe', NULL, '1999-10-08', 'Maestrang Kikay, Talavera, Nueva Ecija', '09270457786', NULL, 'Administrative Aide Vi', NULL, 'Permanent', 'Active'),
('TGH-0503', 'Villafuerte', 'Joey Angelo', NULL, NULL, '1991-06-30', 'Purok 3 Brgy. Sicsican Matanda, Talavera, Nueva Ecija', '09234433836', NULL, 'Medical Transcriptionist', NULL, 'Contract of Service', 'Active'),
('TGH-0491', 'Antolin', 'Razel Joy', 'Flores', NULL, '1993-10-08', 'Gulod, Talavera, Nueva Ecija', '09124324259', 'null', 'Food Server', 'Dietary', 'Contract of Service', 'Active'),
('TGH-0021', 'Antonio', 'Delis', 'Julieta', NULL, '1973-07-21', 'Maestrang Kikay, Talavera, Nueva Ecija', '09178816956', 'haha@gmail.com', 'Nurse Iii', 'Nursing', 'Permanent', 'Active'),
('TGH-0337', 'Aquino', 'Bren', 'De Lara', NULL, '1990-10-22', 'Sumacab Sur, Cabanatuan City, Nueva Ecija', '09278761282', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0055', 'Arcilla', 'Alexander', 'Serrano', NULL, '1973-09-16', 'Maestrang Kikay, Talavera, Nueva Ecija', '09350676566', NULL, 'Nursing Attendant Ii', NULL, 'Permanent', 'Active'),
('TGH-0354', 'Arguilles', 'Justine May', 'Lubguban', NULL, '1997-04-06', 'Poblacion Sur, Talavera, Nueva Ecija', '09656885189', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0539', 'Arimbuyutan', 'Renato', 'Tabamo', 'Jr.', '1978-12-07', '496 Roxas St., Maestrang Kikay Dist., Talavera, Nueva Ecija', '09526490590', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0206', 'Arimbuyutan', 'Liway', 'Perpose', NULL, '1982-07-12', 'Pula, Cabanatuan City, Nueva Ecija', '09152360352', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0247', 'Ayap - Junio', 'Arianne Camille', 'Ancheta', NULL, '1989-09-26', 'Bunol, Guimba, Nueva Ecija', '09566806926', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0394', 'Bacoli', 'Khara Leann', 'Oliveros', NULL, '1998-03-15', 'Mabini Homesite, Cabanatuan City, Nueva Ecija', '09958430126', 'null', 'Administrative Aide Iii', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0446', 'Balajadia', 'Jannelle', 'Gabriel', NULL, '1990-01-09', 'San Francisco, Sto. Domingo, Nueva Ecija', '09276134104', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0455', 'Balajadia', 'Melissa', 'Yuzon', NULL, '1996-04-26', 'Andal Ali?o, Talavera, Nueva Ecija', '09972347267', NULL, 'Social Welfare Aide', 'Mss', 'Contract of Service', 'Active'),
('TGH-0056', 'Balay', 'Erika Lyn', 'Tapang', NULL, '1983-07-22', 'Esguerra, Talavera, Nueva Ecija', '09264479249', '', 'Nursing Attendant Ii', 'nursing', 'Permanent', 'Active'),
('TGH-0474', 'Baldedara', 'Chaztie Lie', 'Santos', NULL, '2000-07-05', 'Andal Ali?o, Talavera, Nueva Ecija', '09153436069', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0513', 'Baluran', 'Junelle', 'Tolentino', NULL, '1999-06-02', 'Roseville Heights Subd. Ext. Sto. Tomas, San Jose', '09350915843', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0196', 'Barrientos', 'Jason', 'Galang', NULL, '1982-08-24', 'General Ricarte, Llanera, Nueva Ecija', '09478243535', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0159', 'Baterina', 'Dhonna Sheila', 'Aquilizan', NULL, '1983-10-26', 'Sangitan, Cabanatuan City, Nueva Ecija', '09175126883', NULL, 'Chief Of Medical Professional Staff I', NULL, 'Permanent', 'Active'),
('TGH-0586', 'Bautista', 'Amia Francezka', 'Aquino', NULL, '2002-10-07', '03 Matias Dist Talavera Nueva Ecija', '09776250729', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0058', 'Bautista', 'Andrea', 'Manabat', NULL, '1985-02-26', 'Poblacion Sur, Talavera, Nueva Ecija', '09178341852', NULL, 'Nurse Iii', NULL, 'Permanent', 'Active'),
('TGH-0110', 'Bernardo', 'Gladys Dianne', 'Paulino', NULL, '1994-01-21', 'Purok Sampaguita, Pulong San Miguel, Talavera, Nueva Ecija', '09361055644', NULL, 'Pharmacist I', NULL, 'Permanent', 'Active'),
('TGH-0565', 'Bestante', 'Genalyn', 'Bulanadi', NULL, '1998-07-18', 'Purok 3 Brgy. Bantug Hacienda, Talavera, Nueva Ecija', '09673904058', NULL, 'Aministrative Aide Vi', NULL, 'Permanent', 'Active'),
('TGH-0564', 'Binuya', 'Leo Linden', 'De Guzman', NULL, '1982-09-03', '06 Jacinto Street, Andal Ali?o, Talavera, Nueva Ecija', '09569135481', NULL, 'Watchman', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0398', 'Bongolan', 'Beatriz', 'Salazar', NULL, '1996-02-13', 'Maestrang Kikay, Talavera, Nueva Ecija', '09178077208', NULL, 'Pharmacist I', 'Pharmacy', 'Contract of Service', 'Active'),
('TGH-0242', 'Bote', 'Arkeen', 'Domingo', NULL, '1995-07-08', 'Basang Hamog, Talavera, Nueva Ecija', '09678011134', NULL, 'Respiratory Therapist I', NULL, 'Permanent', 'Active'),
('TGH-0583', 'Bringera', 'John Edeltheo', 'Pangilinan', NULL, '2000-11-20', '406 Edmar, Maestrang Kikay, Talavera, Nueva Ecija', '09610189507', NULL, 'Pharmacist I', 'Pharmacy', 'Contract of Service', 'Active'),
('TGH-0160', 'Bringera', 'Leilanie', 'Pangilinan', NULL, '1969-02-26', 'Maestrang Kikay, Talavera, Nueva Ecija', '09193988361', NULL, 'Administrative Aide Vi', NULL, 'Permanent', 'Active'),
('TGH-0360', 'Bulanadi', 'Emmanuel Jorey', 'Ferrer', NULL, '1998-07-13', 'Pag-Asa, Talavera, Nueva Ecija', '09759130331', NULL, 'Nursing Attendant Ii', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0045', 'Cabrera', 'Maria Katherine', 'Rufino', NULL, '1990-09-12', 'San Ricardo, Talavera, Nueva Ecija', '09173252223', NULL, 'Nurse Ii', NULL, 'Permanent', 'Active'),
('TGH-0425', 'Cabuhat', 'Jann Arden', 'Hermano', NULL, '1993-09-10', 'Bibiclat, Aliaga, Nueva Ecija', NULL, NULL, 'Food Server', 'Dietary', 'Contract of Service', 'Active'),
('TGH-0211', 'Cabute', 'Czarina', 'Samaniego', NULL, '1991-02-04', 'San Pascual, Talavera, Nueva Ecija', '09655721285', NULL, 'Administrative Aide Vi', NULL, 'Permanent', 'Active'),
('TGH-0248', 'Cachero', 'Imee', 'Salazar', NULL, '1977-08-12', 'Calipahan, Talavera, Nueva Ecija', '09278645234', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0444', 'Cadag', 'Mark Gil', 'Grospe', NULL, '1987-10-03', 'Andal Ali?o, Talavera, Nueva Ecija', '09706492506', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0338', 'Caisip', 'Mark Angelo', 'Garcia', NULL, '1997-04-16', 'Minabuyoc, Talavera, Nueva Ecija', '09369504137', NULL, 'Nursing Attendant Ii', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0414', 'Calbay', 'Bryan', 'Dela Cruz', NULL, '1984-05-23', 'Poblacion South, Science City Of Mu?oz, Nueva Ecija', '09556493780', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0591', 'Calderon', 'Mary Jean', 'Tanglao', NULL, '1983-07-26', '309 Del Pilar West Zaragoza Nueva Ecija', '09988689091', NULL, 'Radiologic Technologist I', 'Radiology', 'Contract of Service', 'Active'),
('TGH-0412', 'Caling', 'Rovie Rizza', 'Castillo', NULL, '1988-09-13', 'Bantug, Talavera, Nueva Ecija', '09165722166', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0508', 'Capati', 'Frances Beanne', 'Reyes', NULL, '1995-04-02', 'Block 11 Lot 5&7 Cecilia Village 2, Brgy. D.S Garcia, Cabanatuan City, Nueva Ecija', '09189402950', NULL, 'Pharmacist I', 'Pharmacy', 'Contract of Service', 'Active'),
('TGH-0423', 'Capati', 'Sharey', 'Reyes', NULL, '1993-11-08', 'Cecilia Village 2, Cabanatuan City, Nueva Ecija', '09287210806', NULL, 'Medical Technologist Iii', NULL, 'Permanent', 'Active'),
('TGH-0106', 'Carbonel', 'Roldan', 'Pagaduan', NULL, '1989-08-08', 'Andal Ali?o, Talavera, Nueva Ecija', '09778163363', NULL, 'Accountant Iii', NULL, 'Permanent', 'Active'),
('TGH-0415', 'Cardines', 'Jaylee', 'Delos Ama', NULL, '1991-08-28', 'Calipahan, Talavera, Nueva Ecija', '09550828939', NULL, 'Nursing Attendant', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0514', 'Caresusa', 'Sheryll', 'Kacoma', NULL, '1987-01-10', '#86 Cabaruan Guimba, Nueva Ecija', '09565624838', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0157', 'Caresusa', 'Francis', 'Racoma', NULL, '1982-09-24', 'Cabaruan, Guimba, Nueva Ecija', '09610696253', NULL, 'Medical Specialist Ii', NULL, 'Permanent', 'Active'),
('TGH-0259', 'Caresusa', 'Geralyn', 'Gayol', NULL, '1984-07-08', 'Cabaruan, Guimba, Nueva Ecija', '09610696252', NULL, 'Medical Officer Iv', NULL, 'Permanent', 'Active'),
('TGH-0115', 'Carlos', 'John Reynald', 'Santiago', NULL, '1994-02-11', 'General Tinio, Cabanatuan City, Nueva Ecija', '09567661724', NULL, 'Nurse Ii', NULL, 'Permanent', 'Active'),
('TGH-0305', 'Carlos', 'Loida', 'Quiroz', NULL, '1976-08-01', 'Andal Ali?o, Talavera, Nueva Ecija', '09752643306', NULL, 'Nurse Attendant Ii', NULL, 'Permanent', 'Active'),
('TGH-0109', 'Carpio', 'Zarah-Cel', 'Topacio', NULL, '1983-08-01', 'San Pascual, Talavera, Nueva Ecija', '09675046057', NULL, 'Administrative Officer I', NULL, 'Permanent', 'Active'),
('TGH-0419', 'Castillo', 'Mariel', 'Eser', NULL, '1994-10-27', 'Maestrang Kikay, Talavera, Nueva Ecija', '09758226212', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0524', 'Castillo', 'Arjay', 'David', NULL, '1987-05-30', 'Brgy. Esguerra, Talavera, Nueva Ecija', '09650493457', NULL, 'Carpenter I', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0379', 'Castro', 'Daynielle Louise Ann', 'Pascual', NULL, '1999-02-21', 'Calipahan, Talavera, Nueva Ecija', '09952670699', NULL, 'Respiratory Therapist I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-020', 'Cauzo', 'Jay Angelo', 'Mendoza', NULL, '1986-08-11', 'Matias, Talavera, Nueva Ecija', '09364065857', NULL, 'Nurse Iii', NULL, 'Permanent', 'Active'),
('TGH-0599', 'Cipriano', 'Angelica Cassandra', 'Dela Cruz', NULL, '2002-10-09', '#008, Cipriano St. Brgy Poblacion Sur, Talavera, Nueva Ecija', '09359226285', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0287', 'Clamonte', 'Rodel', 'Santiago', NULL, '1976-02-16', 'Poblacion Sur, Talavera, Nueva Ecija', '09228679397', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0552', 'Clamor', 'Michael', 'Macabante', NULL, '1976-01-07', 'Purok Camia, San Miguel Na Munti, Talavera, Nueva Ecija', '09776500624', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0162', 'Co', 'San Pedro', 'Joseph', NULL, '1988-01-11', 'Poblacion. South, Science City Of Mu?oz, Nueva Ecija', '09161198419', NULL, 'Nursing Attendant I', NULL, 'Permanent', 'Active'),
('TGH-0044', 'Co So', 'Gian Paolo', 'Mendoza', NULL, '1993-04-04', 'Aduas Centro, Cabanatuan City, Nueva Ecija', '09190068223', NULL, 'Administrative Assistant I', NULL, 'Permanent', 'Active'),
('TGH-0569', 'Cometa', 'Christina Grace', 'Prado', NULL, '1987-10-30', 'Catalan St. Don Jose De Real Subd., Cabanatuan City', '09159248099', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0416', 'Cornes', 'Elpie', 'Dimaapi', NULL, '1987-11-15', 'Paludpod, Talavera, Nueva Ecija', '09684702362', NULL, 'Nursing Attendant', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0485', 'Coronel', 'Reynaldo', 'Serrano', 'Jr', '1995-09-19', 'Concepcion, Sto. Domingo, Nueva Ecija', '09516363512', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0554', 'Coronel', 'Renniel', 'Hubattib', NULL, '2000-11-06', 'Malasin Sto. Domingo, Nueva Ecija', '09494375099', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0427', 'Corpuz', 'Lito', 'Estrella', NULL, '1981-04-14', 'Maestrang Kikay, Talavera, Nueva Ecija', '09658328386', NULL, 'House Keeping | Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0536', 'Credo', 'R-Riz', 'Perez', NULL, '1983-06-19', '#10 San Roque Norte Melencio St., Cabanatuan City, Nueva Ecija', '09557433924', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0466', 'Cruz', 'Chervin', 'Villanueva', NULL, '1987-10-02', 'Bangad, Cabanatuan City, Nueva Ecija', '09776491164', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0518', 'Cruz', 'Mark Ryan', 'Maligaya', NULL, '1979-11-26', '14, T. Delos Santos St., Munoz. Nueva Ecija', '09333488134', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0250', 'Cruz', 'Darwin', 'Deguzman', NULL, '1983-04-15', 'Bantug Hacienda Talavera Nueva Ecija', '09367947994', NULL, 'Nursing Attendant 1', NULL, 'Permanent', 'Active'),
('TGH-0271', 'Cruz', 'Zha-Za', 'Topacio', NULL, '1986-03-15', 'Bantug Norte, Cabanatuan City, Nueva Ecija', '09154120012', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0468', 'Cruz', 'Vicente', 'Lajom', 'Iii', '1987-03-16', 'Blk 17 Lt 22 Amaia Scapes Brgy. Bangad Cabanatuan City Nueva Ecija', '09155019690', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0582', 'Cruzado', 'Anja Zena', 'Fernandez', NULL, '1987-12-08', 'Narra St., Brgy. Ma. Theresa, Cabanatuan City, Nueva Ecija 3100', '09166406140', NULL, 'Medical Specialist Ii (Part Time)', NULL, 'Contract of Service', 'Active'),
('TGH-0594', 'Cudal', 'Irish Mae', 'Mimis', NULL, '1998-09-14', '#35 Blk 1 Gen. Ricarte, Llanera, Nueva Ecija', '09255383250', NULL, 'Medical Officer Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0255', 'Cudal', 'Mary Cyrile', 'Santiago', NULL, '1993-01-08', 'General Ricarte, Llanera, Nueva Ecija', '09171065331', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0006', 'Dadez', 'April Rose', 'Ibarra', NULL, '1977-04-04', 'Kapitan Pepe, Cabanatuan City, Nueva Ecija', '09173201092', NULL, 'Medical Specialist Iii', NULL, 'Permanent', 'Active'),
('TGH-0505', 'Dayson', 'Clarisse', 'Manapat', NULL, '2000-11-19', 'Paltic, Dingalan, Aurora', '09272702343', NULL, 'Radiologic Technologist Aide', 'Radiology', 'Contract of Service', 'Active'),
('TGH-0151', 'De Asis', 'Raff Manuel', 'Garcia', NULL, '1993-12-18', 'Pulong San Miguel, Talavera, Nueva Ecija', '09553849528', NULL, 'Nursing Attendant I', NULL, 'Permanent', 'Active'),
('TGH-0428', 'De Guzman', 'Jerald', 'Pinto', NULL, '1999-05-09', 'Maestrang Kikay, Talavera, Nueva Ecija', '09271647473', NULL, 'House Keeping | Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0495', 'De Guzman', 'Maricar', 'Perez', NULL, '1995-04-27', '289 Purok 7, Bantug Hacienda, Talavera, Nueva Ecija', '09534863829', NULL, 'Medical Transcriptionist', NULL, 'Contract of Service', 'Active'),
('TGH-0528', 'De Guzman', 'Mary Rose', 'Bernabe', NULL, '2003-01-02', '#296 Garcia 2, Esguerra District, Talavera, Nueva Ecija', '09692555832', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0561', 'De Guzman', 'Erwin', 'Isla', NULL, '1992-11-26', 'Esguerra District, Talavera, Nueva Ecija', '09938102885', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0098', 'De Guzman', 'Melissa', 'Carlos', NULL, '1966-03-20', 'Magsaysay Norte, Cabanatuan City, Nueva Ecija', '09088919518', NULL, 'Medical Specialist Iii', NULL, 'Permanent', 'Active'),
('TGH-0142', 'De Guzman', 'Ryan', 'Binuya', NULL, '1989-11-10', 'Pantoc Bulac, Talavera, Nueva Ecija', '09171522595', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0525', 'De Guzman', 'Faustine', 'Marquez', NULL, '1998-10-05', '305 Esguerra District, Talavera, Nueva Ecija', '09161274742', NULL, 'Administrative Aide Vi', NULL, 'Permanent', 'Active'),
('TGH-0327', 'De Lara', 'Joan Amabel', 'Lopez', NULL, '1988-10-05', 'Bitas, Cabanatuan City, Nueva Ecija', '09273891657', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0198', 'De Leon', 'Jan Marthy', 'Pacheco', NULL, '1997-12-22', '079 Purok 7 San Isidro Cabanatuan City', '09661908971', NULL, 'Radiologic Technologist I', NULL, 'Permanent', 'Active'),
('TGH-0463', 'De Leon', 'Peter Johan', 'Ramirez', NULL, '1989-12-10', 'Lucao District, Dagupan, Pangasinan', '09367869150', NULL, 'Medical Specialist Ii', NULL, 'Permanent', 'Active'),
('TGH-0475', 'De Leon', 'De Guzman', 'Jennieca', NULL, '1993-06-09', 'Pag-Asa, Talavera, Nueva Ecija', '09066714386', NULL, 'Administrative Assistant Ii', NULL, 'Permanent', 'Active'),
('TGH-0176', 'De Mesa', 'Riolyn', 'Balmater', NULL, '1988-03-04', 'Mamandil, Talavera, Nueva Ecija', '09359226357', NULL, 'Nurse Ii', NULL, 'Permanent', 'Active'),
('TGH-0537', 'De Vera', 'Dinah Muschelle', 'Ramil', NULL, '1998-10-16', 'Guimba, Nueva Ecija', '09753283367', NULL, 'Medical Technologist I', NULL, 'Contract of Service', 'Active'),
('TGH-0307', 'Del Prado', 'Ollen John', 'Punzal', NULL, '1990-02-19', 'Bantug Na Buli, Talavera, Nueva Ecija', '09059286902', NULL, 'Social Service Aide', 'Mss', 'Contract of Service', 'Active'),
('TGH-0034', 'Del Rosario', 'Dennis', 'Santos', NULL, '1976-03-11', 'Dulong Bayan, Quezon, Nueva Ecija', '09988865980', NULL, 'Medical Specialist Iii', NULL, 'Permanent', 'Active'),
('TGH-0559', 'Dela Cruz', 'Mark Kenji', 'Sarile', NULL, '2001-09-20', 'Esguerra District, Talavera, Nueva Ecija', '09976177704', NULL, 'Nursing Attendant', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0073', 'Dela Cruz', 'Hael', 'Marilou', NULL, '1976-10-08', 'Campos, Talavera, Nueva Ecija', '09978918795', NULL, 'Nursing Attendant Ii', NULL, 'Permanent', 'Active'),
('TGH-0212', 'Dela Cruz', 'Maribel', 'V', NULL, '1976-11-26', 'Dimasalang Sur, Talavera, Nueva Ecija', '09365018071', NULL, 'Administrative Aide Iii', NULL, 'Permanent', 'Active'),
('TGH-0435', 'Dela Cruz', 'Camille', 'Alvendia', NULL, '1989-09-03', 'La Torre, Talavera, Nueva Ecija', '09611909820', NULL, 'Nurse I (J.O)', NULL, 'Permanent', 'Active'),
('TGH-0437', 'Dela Cruz', 'Rhoy', 'Ton', NULL, '1995-08-29', 'Sapang Cawayan, Mu?oz, Nueva Ecija', '09658992581', NULL, 'Nursing Attendant I', NULL, 'Permanent', 'Active'),
('TGH-0490', 'Dela Rosa', 'Jonalyn', 'Villanueva', NULL, '1997-08-16', 'Burnay, Talavera, Nueva Ecija', '09059386014', NULL, 'Administrative Aide Vi', NULL, 'Permanent', 'Active'),
('TGH-0353', 'Dela Torre', 'Alexander', 'Sagun', 'Jr', '1994-11-24', 'San Pascual, Talavera, Nueva Ecija', '09750366652', NULL, 'Driver', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0534', 'Delis', 'Euan Jemrys', 'Antonio', NULL, '2002-03-16', 'Maestrang Kikay District, Talavera, Nueva Ecija', '09285933325', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0480', 'Deveraturda', 'Paul Allen', 'Domingo', NULL, '1992-01-03', 'Maestrang Kikay, Talavera, Nueva Ecija', '09991572088', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0385', 'Dimasaca', 'Joey', 'Luna', NULL, '1986-10-08', 'Bagong Sikat, Science City Of Mu?oz, Nueva Ecija', '09177151981', NULL, 'Nursing Attendant', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0341', 'Di?o', 'Marc Anthony', 'Vallespin', NULL, '1987-09-22', 'San Miguel Na Munti, Talavera, Nueva Ecija', '09128843558', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0602', 'Dizon', 'Christine Apple', 'De Guzman', NULL, '2003-09-29', 'Brgy. Maestrang Kikay, Talavera, Nueva Ecija', '09212624380', NULL, 'Administrative Aide Vi', NULL, 'Contract of Service', 'Active'),
('TGH-0279', 'Dizon', 'Julyann Marey', 'Sambu', NULL, '1995-07-24', 'Maestrang Kikay, Talavera, Nueva Ecija', '09453261814', NULL, 'Pharmacist I', NULL, 'Permanent', 'Active'),
('TGH-0436', 'Domingo', 'Nomar Fort', 'Nangel', NULL, '1982-07-24', 'La Torre, Talavera, Nueva Ecija', '09158630503', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0523', 'Domingo', 'John Paul', 'Mipalar', NULL, '1999-01-07', 'Maestrang Kikay, Talavera, Nueva Ecija', '09812556128', NULL, 'Carpenter I', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0493', 'Duldulao', 'Florencio', 'Balajadia', NULL, '1978-02-25', 'Mabini Homesite, Cabanatuan City, Nueva Ecija', '09999816629', NULL, 'Engineer Ii', NULL, 'Permanent', 'Active'),
('TGH-0579', 'Eser Jose', 'Ardee Jones', 'Garcia', NULL, '1984-12-22', 'Block 48 Lot 6 Bella Vita Subdivision, Cabanatuan City', '09273914004', NULL, 'Driver', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0589', 'Estares', 'Fhamie', 'Pangilinan', NULL, '1998-03-21', 'Purok 4, Brgy Bantug Hacienda Talavera Nueva Ecija', '09053167202', NULL, 'Admin Aide Vi', NULL, 'Contract of Service', 'Active'),
('TGH-0460', 'Evangelista', 'Chirstopher Jason', 'Maumay', NULL, '1992-11-22', 'Poblacion South, Science City Of Mu?oz, Nueva Ecija', '09279976270', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0180', 'Evangelista', 'Tracy Anne', 'Nimes', NULL, '1988-10-24', 'Pag-Asa, Talavera, Nueva Ecija', '09171206400', NULL, 'Administrative Officer V', NULL, 'Permanent', 'Active'),
('TGH-0091', 'Fabito', 'Rovienne', 'Ortiz', NULL, '1989-01-10', 'Ma. Theresa Subd., Cabanatuan City, Nueva Ecija', '09171531220', NULL, 'Medical Officer Iv', NULL, 'Permanent', 'Active'),
('TGH-0311', 'Fabito', 'Elmer', 'Fagyan', 'Jr', '1986-04-15', 'Ma. Theresa Subd., Cabanatuan City, Nueva Ecija', '09175283217', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0297', 'Fajardo', 'Wency', 'Rodriguez', NULL, '1989-06-06', 'Maestrang Kikay Talvera Nueva Ecija', '09054453136', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0567', 'Fernandez', 'Roman', 'Dela Cruz', NULL, '1971-05-02', '207 Burgos St. Santor, Bonagabon Nueva Ecija', '09953407061', NULL, 'Admin. Aide Iv (Electrician I)', NULL, 'Contract of Service', 'Active'),
('TGH-0048', 'Fernando', 'Ana Catherine', 'Valdez', NULL, '1987-07-21', 'Magsaysay Sur, Cabanatuan City, Nueva Ecija', '09171648899', NULL, 'Nurse Ii', NULL, 'Permanent', 'Active'),
('TGH-0072', 'Fernando', 'Dan Erwin', 'Uy', NULL, '1985-02-14', 'Baloc, Sto. Domingo, Nueva Ecija', '09158465848', NULL, 'Nurse Iii', NULL, 'Permanent', 'Active'),
('TGH-0229', 'Ferrer', 'Mary Ann', 'Grospe', NULL, '1971-05-12', 'Matias District, Talavera, Nueva Ecija', '09053774941', NULL, 'Administrative Aide Vi', NULL, 'Permanent', 'Active'),
('TGH-0509', 'Ferry', 'Mariella', 'Ignacio', NULL, '2001-12-09', 'Brgy. Sibul, Talavera, Nueva Ecija', '09164246822', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0376', 'Francia', 'Mark Criznar Oustine', NULL, NULL, '1998-04-08', 'Bagong Buhay, Cabiao, Nueva Ecija', '09152814980', NULL, 'X-Ray Technologist', 'Radiology', 'Contract of Service', 'Active'),
('TGH-0481', 'Francisco', 'Ryan Jose', 'Dela Cruz', NULL, '2003-06-19', 'Bibiclat, Aliaga, Nueva Ecija', '09268791903', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0520', 'Franco', 'Joey', 'Simbillo', NULL, '1982-11-14', 'P9, San Vicente Cabiao, Nueva Ecija', '09361507116', NULL, 'Carpenter I', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0265', 'Franco', 'April Jonalyn', 'Mangilit', NULL, '1992-04-14', 'San Vicente, Cabiao, Nueva Ecija', '09271774386', NULL, 'Nursing Attendant I', NULL, 'Permanent', 'Active'),
('TGH-0516', 'Fulgencio', 'Majogette', 'Lirios', NULL, '1985-09-11', 'Brgy. Malayantoc, Sto. Domingo, Talavera, Nueva Ecija', '09949642081', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0457', 'Gabriel', 'Ruth Masvilla', 'Dela Cruz', NULL, '1976-09-09', 'Catalanacan, Science City Of Mu?oz, Nueva Ecija', '09261121873', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0522', 'Gabriel', 'Arnold', 'Valdez', NULL, '1976-11-22', 'Purok-5, Catalanacan, Science City Of Mu?oz', '09324678358', NULL, 'Administrative Aide Vi (Driver Jo)', NULL, 'Contract of Service', 'Active'),
('TGH-0547', 'Gabriel', 'Harivic', 'Apostol', NULL, '1995-01-31', 'Catalanacan, Science City Of Mu?oz, Nueva Ecija', '09701700413', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0197', 'Gabriel', 'R-C', 'Salamanca', NULL, '1989-12-18', 'San Pascual, Talavera, Nueva Ecija', '09052439416', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0512', 'Gabutin', 'Jerrieh Anne', 'Sobredo', NULL, '1989-12-18', '#546 Maestrang Kikay Dist., Talavera, Nueva Ecija', '09610576748', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0093', 'Gallardo', 'Kristine Bernadette', 'Lina', NULL, '1992-11-17', 'Plaridel, Llanera, Nueva Ecija', '09171064618', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0533', 'Gamay', 'Kelvin', 'Dote', NULL, '1996-12-08', 'Sicsican Matanda, Talavera, Nueva Ecija', '09753213728', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0472', 'Gamit', 'Ariane', 'Corpuz', NULL, '1986-05-15', 'San Pascual, Santo Domingo, Nueva Ecija', '09561138285', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0104', 'Gamit', 'Aldous Amiel', 'Tolentino', NULL, '1985-07-08', 'San Pascual,Sto Domingo,Nueva Ecija', '09152639822', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0560', 'Garcia', 'Racquel', 'Bulanadi', NULL, '1988-08-10', 'Calipahan, Talavera, Nueva Ecija', '09162628371', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0367', 'Gascon', 'Anna Jamela', 'Quiroz', NULL, '1992-01-10', 'Pinagpanaan, Talavera, Nueva Ecija', '09177231446', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0349', 'Gatdula', 'Isagani', 'B', NULL, '1968-04-30', 'Pag-Asa, Talavera, Nueva Ecija', '09051872968', NULL, 'Watchman', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0507', 'Gohilde', 'Violito Jr.', 'Sadoran', NULL, '1988-09-26', '#663 Purok 2, Baloc, Sto. Domingo, Nueva Ecija', '09610057870', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0413', 'Gomez', 'Alden Sergio', 'Cabrera', NULL, '1994-12-08', 'Bical, Science City Of Mu?oz, Nueva Ecija', '09297097891', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0003', 'Gonzales', 'Ramir', 'Delos Reyes', NULL, '1994-02-23', 'Gumamela 2, San Miguel Na Munti, Talavera, Nueva Ecija', '09482996162', NULL, 'Administrative Aide Vi (Opd Konsulta)', NULL, 'Contract of Service', 'Active'),
('TGH-0138', 'Graneta', 'Ana Lyn', 'Adriano', NULL, '1974-09-08', 'Agbannawag, Rizal, Nueva Ecija', '09282240995', NULL, 'Medical Officer Iv', NULL, 'Permanent', 'Active'),
('TGH-0545', 'Grivialde', 'Ricardo', 'Hernando', 'Jr.', '1988-05-14', '219 Salvador St. Brgy. Bagumbayan, Llanera, Nueva Ecija', '09059761235', NULL, 'Administrative Aide Vi', NULL, 'Contract of Service', 'Active'),
('TGH-0146', 'Grivialde', 'Rachelle', 'Hernando', NULL, '1979-06-17', 'Mabini Homesite, Cabanatuan City, Nueva Ecija', '09985506483', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0322', 'Grospe', 'Czarmaine Tricia', 'Resue?o', NULL, '1994-07-31', 'Pinagpanaan, Talavera, Nueva Ecija', '09084171525', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0073', 'Hael', 'Marilou', 'Dela Cruz', NULL, '1976-10-08', 'Campos, Talavera, Nueva Ecija', '09459841558', NULL, 'Administrative Assistant I', NULL, 'Permanent', 'Active'),
('TGH-0397', 'Hernandez', 'Christine Bernadette', 'Gundran', NULL, '1990-11-06', 'San Cristobal, Licab, Nueva Ecija', '09062757453', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0573', 'Herrera', 'Ranni Julian Nicol', 'Pangilinan', NULL, '2002-08-16', '326 Roxas Street Maestrang Kikay Talavera Nueva Ecija', '09610577617', NULL, 'Admin Aide Medical Transcriptionist', NULL, 'Contract of Service', 'Active'),
('TGH-0549', 'Hipolito', 'Hadji', 'Palma', NULL, '1977-12-10', 'Bibiclat, Aliaga, Nueva Ecija', '09552801683', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0578', 'Honrade', 'Billy', 'Cadacio', NULL, '1991-04-16', 'Zone 4 Edmar St. Maestrang Kikay Talavera', '09537865067', NULL, 'Driver', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0136', 'Ibay', 'Jomar', 'Portugal', NULL, '1997-12-18', 'La Torre Talavera Nueva Ecija', '09057574851', NULL, 'Administrative Aide Iii', NULL, 'Permanent', 'Active'),
('TGH-0511', 'Ignacio', 'Relisa', 'Mallari', NULL, '1994-11-14', 'Pamaldan, Cabanatuan City', '09056722151', NULL, 'Administrative Aide Vi', NULL, 'Contract of Service', 'Active'),
('TGH-0540', 'Ignacio', 'Rhydl', 'Dela Cruz', NULL, '1997-05-05', '#414 Brgy. Sibul, Talavera, Nueva Ecija', '09368217747', NULL, 'Social Welfare Aide', 'Mss', 'Contract of Service', 'Active'),
('TGH-0546', 'Ignacio', 'Vicente', 'Del Rosario', 'Jr.', '1987-04-07', 'Barlis St., Mayapyap Norte, Cabanatuan City, Nueva Ecija', '09531929716', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0566', 'Japitana', 'Richard Jeric', 'Viterbo', NULL, '1994-01-10', '545 Mansanas Road Maestrang Kikay, Talavera, Nueva Ecija', '09161986151', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0372', 'Javate', 'Rechele', 'Manalad', NULL, '1982-10-21', 'Pag-Asa, Talavera, Nueva Ecija', '09952649163', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0469', 'Joaquin', 'Myrelle', 'Roxas', NULL, '1990-07-08', 'Pinagpanaan, Talavera, Nueva Ecija', '09351096638', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0434', 'Lagasca', 'Marco Pocholo', 'Pascual', NULL, '1987-09-19', 'San Agustin, Santo Domingo, Nueva Ecija', '09219222789', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0252', 'Lagasca', 'Apple Joy', 'Bulanadi', NULL, '1991-09-28', 'Pag-Asa, Talavera, Nueva Ecija', '09182189638', NULL, 'Nursing Attendant I', NULL, 'Permanent', 'Active'),
('TGH-0391', 'Laus', 'Julius', 'Tolentino', NULL, '1983-03-08', 'P-5 Sagaba Kabulihan, Sto. Domingo, Nueva Ecija', NULL, NULL, 'Watchman', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0383', 'Laya', 'Christine Loren', 'Talanay', NULL, '1999-03-10', 'Bantug Norte, Cabanatuan City, Nueva Ecija', '09310051085', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0417', 'Leoncio', 'Rhealene', 'Naguimbing', NULL, '1996-09-14', 'Maestrang Kikay, Talavera, Nueva Ecija', '09066078714', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0557', 'Leoncio', 'Edgar', 'Del Rosario', NULL, '1970-12-16', 'Villa Rufina, Pag-Asa Disctrict, Talavera, Nueva Ecija', '09757754697', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0452', 'Libunao', 'John Joseph', 'Ronquillo', NULL, '1994-10-18', 'Poblacion Sur, Talavera, Nueva Ecija', '09275820747', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0476', 'Libunao', 'Claraine', 'Catillo', NULL, '1998-07-17', 'Mapalad, Santa Rosa, Nueva Ecija', '09153590717', NULL, 'Medical Technologist I', NULL, 'Contract of Service', 'Active'),
('TGH-0251', 'Lingad', 'Christine Dianne', 'Fernandez', NULL, '1990-07-22', 'Poblacion South, Science City Of Mu?oz, Nueva Ecija', '09650438113', NULL, 'Respiratory Therapist Ii', NULL, 'Permanent', 'Active'),
('TGH-0593', 'Longalong', 'Alma', 'Pastorin', NULL, '1971-04-21', 'Purok 2 Cabisuculan, Science City Of Munoz, 3119 Nueva Ecija', '09219712383', NULL, 'Radiologic Technologist', 'Radiology', 'Contract of Service', 'Active'),
('TGH-0123', 'Longno', 'Leand', 'Binuya', NULL, '1984-05-26', 'Andal Ali?o, Talavera, Nueva Ecija', '09664520660', NULL, 'Nurse Ii', NULL, 'Permanent', 'Active'),
('TGH-0204', 'Lorenzo', 'Diana Jean', 'Agustin', NULL, '1995-03-23', 'San Fabian, Santo Domingo, Nueva Ecija', '09954571063', NULL, 'Pharmacist I', NULL, 'Permanent', 'Active'),
('TGH-0204', 'Lorenzo', 'Diana Jean', 'Agustin', NULL, '1995-03-23', '#119 Zone 2 San Fabian, Santo Domingo, Nueva Ecija', '09954571063', NULL, 'Pharmacist I', NULL, 'Permanent', 'Active'),
('TGH-0577', 'Lucas', 'Bryan', 'Vicente', NULL, '2000-02-12', 'Purok 7, Bantug Hacienda, Talavera, Nueva Ecija', '09354954610', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0598', 'Luis Augusto', 'Gallardo', 'Sanchez', 'Iii', '1994-10-07', 'Mu?oz, Nueva Ecija', '09491767298', NULL, 'Medical Officer 3', NULL, 'Permanent', 'Active'),
('TGH-0592', 'Lumabas', 'Althea Marie', 'Sanchez', NULL, '2003-08-21', '199 Osme?a St. Brgy. Ligaya Gabaldon Nueva Ecija', '09098047412', NULL, 'Radiologic Technologist I', 'Radiology', 'Contract of Service', 'Active'),
('TGH-0538', 'Mababa', 'Lenerlyn', 'Labrador', NULL, '1996-12-27', '178 Jose Abad Santos St., Pinagpanaan, Talavera, Nueva Ecija', '09763707513', NULL, 'Medical Technologist I', NULL, 'Contract of Service', 'Active'),
('TGH-0149', 'Mabutol', 'Inah Patricia', 'Ayson', NULL, '1992-05-22', 'Kapitan Pepe, Cabanatuan City, Nueva Ecija', '09958878535', NULL, 'Nurse Ii', NULL, 'Permanent', 'Active'),
('TGH-0517', 'Macapagal', 'Gladys Grace', 'Cauyao', NULL, '1986-02-03', 'Purok 3, Buliran, Cabanatuan City, Nueva Ecija', '09360947446', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0483', 'Malibiran', 'Gen Barrien', 'Beltran', NULL, '1996-03-02', 'San Isidro, Cabanatuan City, Nueva Ecija', '09616089471', NULL, 'Radiologic Technologist', 'Radiology', 'Contract of Service', 'Active'),
('TGH-0532', 'Mallari', 'Keith Charlotte', 'Mariano', NULL, '2002-07-01', '980 Bonifacio District, Cabanatuan City, Nueva Ecija', '09206234696', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0113', 'Mamuyac', 'Melinda', 'Laureta', NULL, '1989-09-27', 'Cabubulaunan, Talavera, Nueva Ecija', '09167012089', NULL, 'Nurse Ii', NULL, 'Permanent', 'Active'),
('TGH-0145', 'Mamuyac', 'Kristine Joy', 'Laureta', NULL, '1992-12-25', 'Cabubulaunan, Talavera, Nueva Ecija', '09173164304', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0499', 'Manabat', 'Marvin', 'Raymundo', NULL, '1985-11-02', '320 Roxas Street, Poblacion Sur, Talavera, Nueva Ecija', '09369802565', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0576', 'Manalo', 'Patrick', 'Suarez', NULL, '1993-01-03', 'Sta. Arcadia, Cabanatuan City', '09948186589', NULL, 'Administrative Aide Vi', NULL, 'Contract of Service', 'Active'),
('TGH-0166', 'Manalo', 'Edison', 'Suarez', NULL, '1995-02-28', 'Sta. Arcadia, Cabanatuan City, Nueva Ecija', '09289254030', NULL, 'Radiologic Technologist Ii', NULL, 'Permanent', 'Active'),
('TGH-0005', 'Mananquil', 'Maria Socorro', 'Vergara', NULL, '1958-07-03', 'Rosary Ville Ave., Guiguinto, Bulacan', '09178201048', NULL, 'Medical Specialist Iii', NULL, 'Permanent', 'Active'),
('TGH-0470', 'Mangahas', 'Jessie', 'Marcelo', NULL, '1986-12-25', 'Pula, Talavera, Nueva Ecija', '09052569388', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0527', 'Mangilit', 'Ayessa Laine', 'Bato', NULL, '2002-03-22', '#168 Andal Ali?o, Talavera, Nueva Ecija', '09266704499', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0504', 'Manuel', 'Mark Joseph', 'Borres', NULL, '1988-11-17', '207 Tomas Joson Ave, Dulong Bayan, Quezon, Nueva Ecija', '09270096518', NULL, 'Respiratory Therapist I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0441', 'Marquez', 'Troy', 'Dandan', NULL, '2005-01-28', 'Esguerra, Talavera, Nueva Ecija', '09557146411', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0445', 'Marquez', 'Tricia', 'Dan Dan', NULL, '2003-04-28', 'Esguerra, Talavera, Nueva Ecija', '09974662204', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0420', 'Masilang', 'Siena', 'Navarro', NULL, '1986-04-29', 'Pag-Asa, Talavera, Nueva Ecija', '09274089940', NULL, 'Met I', NULL, 'Permanent', 'Active'),
('TGH-0301', 'Medina', 'Azriel Deanne', 'Mallari', NULL, '1999-03-08', 'Magsaysay Sur, Cabanatuan City, Nueva Ecija', '09777512808', 'admmedina99@gmail.com', 'Administrative Assistant Ii', 'HRMO', 'Permanent', 'Active'),
('TGH-0453', 'Medina-Rodriguez', 'Princess Miracle Joy', 'Manabat', NULL, '1993-06-24', 'Magsaysay Sur, Cabanatuan City, Nueva Ecija', '09190052353', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0267', 'Mejia', 'Ramil', 'Santos', NULL, '1991-03-20', 'Sto. Ni?o 3Rd, San Jose City, Nueva Ecija', '09532988367', NULL, 'Nursing Attendant', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0440', 'Mendoza', 'Mark Anthony', 'Javate', NULL, '1986-10-25', 'Maestrang Kikay, Talavera, Nueva Ecija', '09810299069', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0596', 'Mendoza', 'Domingo', 'Dumaya', NULL, '1999-07-04', '001, Purok 1 Mabuhay, Talavera, Nueva Ecija', '09762796586', NULL, 'Administrative Aide Vi', NULL, 'Contract of Service', 'Active'),
('TGH-0597', 'Mendoza', 'Colin Bryan', 'De Vera', NULL, '1979-05-29', '319 Roxas Street, Maestrang Kikay, Talavera, Nueva Ecija', '09175623936', NULL, 'Laundry Worker Ii (Cos)', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0263', 'Mendoza', 'Mutya', 'Andres', NULL, '1983-10-06', 'Esguerra, Talavera, Nueva Ecija', '09752204083', NULL, 'Nursing Attendant I', NULL, 'Permanent', 'Active'),
('TGH-0447', 'Mesa', 'Gezerel', 'Torion', NULL, '1996-09-14', 'Esguerra, Talavera, Nueva Ecija', '09512365293', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0542', 'Miguel', 'Diandra', 'Fausto', NULL, '1988-03-23', 'Purok Garcia Esguerra Dsitrict, Talavera, Nueva Ecija', '09359656139', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0521', 'Millete', 'Alberto', 'Jimenez', NULL, '1970-02-26', 'Maestrang Kikay District, Talavera, Nueva Ecija', '09487167105', NULL, 'Carpenter I', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0571', 'Molina', 'Jan Marteen', 'Diaz', NULL, '1992-05-15', '253 Brgy. Maligaya, Tarlac City', '09171107760', NULL, 'Medical Officer Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0425', 'Mora', 'Amanda Luise', 'Millan', NULL, '1978-04-07', 'Felicidad Village Ii, Gulod Malaya, San Mateo Rizal', '09173041328', NULL, 'Medical Specialist Iii', NULL, 'Permanent', 'Active'),
('TGH-0471', 'Mudlong', 'Ramoncito', 'Dela Cruz', NULL, '1993-10-13', 'Pag-Asa Dist. Talavera, Nueva Ecija', '09073553402', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0439', 'Mu?oz', 'Jherieco Matthew', 'Mendoza', NULL, '1999-10-30', 'Pulong San Miguel, Talavera, Nueva Ecija', '09558918780', NULL, 'Watchman', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0233', 'Mu?oz', 'Cherrylyn', 'Mendoza', NULL, '1978-09-10', 'Pulong San Miguel, Talavera, Nueva Ecija', '09071836717', NULL, 'Nursing Attendant Ii', NULL, 'Permanent', 'Active'),
('TGH-0601', 'Nabong', 'Trisha', 'Relucio', NULL, '2002-08-25', 'Purok 5, Betes, Aliaga, Nueva Ecija', '09235309401', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0451', 'Natividad', 'Kristianne', 'Francisco', NULL, '1983-03-13', 'San Pascual, Talavera, Nueva Ecija', '09171387251', NULL, 'Administrative Aide Vi', NULL, 'Permanent', 'Active'),
('TGH-0458', 'Navarro', 'Christian', 'Garcia', NULL, '1981-04-19', 'Calipahan, Talavera, Nueva Ecija', '09264517975', NULL, 'Administrative Aide Iii(Jo)', NULL, 'Contract of Service', 'Active'),
('TGH-0494', 'Navarro', 'Karl Micharl', 'N/A', NULL, '2001-02-14', 'Mabarak, Gapan City, Nueva Ecija', '09182072043', NULL, 'Radiologic Technologist', 'Radiology', 'Contract of Service', 'Active'),
('TGH-0478', 'Navor', 'Mary Ann', 'Mudlong', NULL, '1981-05-14', 'Pinagpanaan, Talavera, Nueva Ecija', '09391495556', NULL, 'Administrative Aide Iv', NULL, 'Permanent', 'Active'),
('TGH-0408', 'Nazar', 'Melissa Joy', 'Villafuerte', NULL, '1989-11-18', 'Pag-Asa, Talavera, Nueva Ecija', '09616082910', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0462', 'Neo', 'Mary Angel', 'Odon', NULL, '1983-10-02', 'Maestrang Kikay Dist., Talavera, Nueva Ecija', '09324638751', NULL, 'Administrative Aide Vi', NULL, 'Permanent', 'Active'),
('TGH-0498', 'Nimenzo', 'Mark Angelo', 'Villafuerte', NULL, '1997-11-15', 'Poblacion Sur, Talavera, Nueva Ecija', '09278135222', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0433', 'Nocum', 'Jonathan', 'Garcia', NULL, '1985-05-21', 'Andal Ali?o, Talavera, Nueva Ecija', '09998496048', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0182', 'Nocum', 'Yvonne', 'Balmater', NULL, '1988-02-05', 'Andal Ali?o, Talavera, Nueva Ecija', '09359451175', NULL, 'Nurse Ii', NULL, 'Permanent', 'Active'),
('TGH-0321', 'Olar', 'Florabelle', 'Legaspi', NULL, '1992-02-16', 'Barrera District, Cabanatuan City, Nueva Ecija', '09977840450', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0365', 'Oliveros', 'Vanessa', 'Dasalla', NULL, '1983-10-27', 'Pagas, Cabanatuan City, Nueva Ecija', '09171882827', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0351', 'Pabustan', 'Sahara Joy', 'Guillermo', NULL, '1996-04-13', '86, Camia, Caimito, Palayan City, N.E', '09081390568', NULL, 'Respiratory Therapy', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0412', 'Pader', 'Lord Mer', 'De Guzman', NULL, '1994-01-19', 'Sto. Ni?o 2Nd, San Jose City, Nueva Ecija', '09455199299', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0377', 'Padilla', 'Jomar', 'Gabriel', NULL, '1994-12-27', 'Sangitan West, Cabanatuan City, Nueva Ecija', '09264912335', NULL, 'Nursing Attendant Ii', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0406', 'Padilla', 'Harold', 'Parcasio', NULL, '1979-01-29', 'Bantug, Science City Of Mu?oz, Nueva Ecija', '09175990129', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0600', 'Pajar', 'Jazztine Raven', 'Cauzon', NULL, '2001-11-08', 'Zone 2 Concepcion Sto. Domingo Nueva Ecija', '09914472838', NULL, 'Administrative Aide Vi (Clerk Iii)', NULL, 'Contract of Service', 'Active'),
('TGH-0200', 'Pangilinan', 'Jardie Neil', 'Ruiz', NULL, '1990-04-17', 'Concepcion East, Zaragoza, Nueva Ecija', '09369206795', NULL, 'Radiologic Technologist', 'Radiology', 'Contract of Service', 'Active'),
('TGH-0309', 'Pangilinan', 'Ramiro', 'Dela Cruz', 'Jr', '1998-04-04', 'Basang Hamog, Talavera, Nueva Ecija', '09157009275', NULL, 'Augmentation', NULL, 'Contract of Service', 'Active'),
('TGH-0500', 'Pangilinan', 'Edilberto', 'Fernandez', NULL, '1988-06-07', 'Calipahan, Talavera, Nueva Ecija', '09168489541', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0531', 'Pangilinan', 'Arisa Dawn', 'De Guzman', NULL, '2001-09-23', '329 Roxas Street, Maestrang Kikay, Talavera, Nueva Ecija', '09621955075', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0587', 'Pangilinan', 'Miguelito', 'Salamanca', NULL, '1971-09-23', '329 Roxas Street Maestrang Kikay District Talavera, Nueva Ec?Ja', '09190777948', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0588', 'Pangilinan', 'Mavel', 'Paulino', NULL, '1996-10-31', '#191 Brgy. Pulong San Miguel, Talavera, Nueva Ecija', '09666675826', NULL, 'Administrative Aide Vi', NULL, 'Contract of Service', 'Active'),
('TGH-0025', 'Pangilinan', 'Mary Ann', 'Bernabe', NULL, '1970-04-19', 'La Torre, Talavera, Nueva Ecija', '09064555514', NULL, 'Radiologic Technologist Iii', NULL, 'Permanent', 'Active'),
('TGH-0235', 'Pangilinan', 'Ni?a Lilian', 'Santos', NULL, '1998-01-27', 'La Torre, Talavera, Nueva Ecija', '09057433701', NULL, 'Administrative Assistant Ii', NULL, 'Permanent', 'Active'),
('TGH-0227', 'Parocha', 'Sergio', 'Guevarra', 'Jr', '1991-08-10', 'Zulueta, Cabanatuan City, Nueva Ecija', '09277185342', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0264', 'Pascua', 'Rey Gerome', 'Perez', NULL, '1991-02-27', 'Pag-Asa, Talavera, Nueva Ecija', '09668800193', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0422', 'Pascual', 'Maria Christelle', 'Sangalang', NULL, '1997-04-19', 'Bantug, Talavera, Nueva Ecija', '09758207240', NULL, 'Nursing Attendant I', NULL, 'Permanent', 'Active'),
('TGH-0422', 'Pascual', 'Maria Christelle', 'Sangalang', NULL, '1997-04-19', 'Bantug, Talavera, Nueva Ecija', '09758207240', NULL, 'Nursing Attendant I', NULL, 'Permanent', 'Active'),
('TGH-0563', 'Patdo', 'Ryza Liezel', 'Layus', NULL, '1993-07-05', '1601 Marianas St., Brgy Abar 1St, San Jose City, Nueva Ecija', '09626522379', NULL, 'Psychologist Ii', NULL, 'Permanent', 'Active'),
('TGH-0134', 'Patricio', 'Iandrof', 'Gagelonia', NULL, '1983-01-24', 'Kapitan Pepe, Cabanatuan City, Nueva Ecija', '09156971938', NULL, 'Medical Specialist Iii', NULL, 'Permanent', 'Active'),
('TGH-0004', 'Peralta', 'Isabelita', 'Relucio', NULL, '1968-06-16', 'Pamaldan, Cabanatuan City, Nueva Ecija', '09057335859', NULL, 'Medical Specialist Iii', NULL, 'Permanent', 'Active'),
('TGH-0426', 'Pescasio-Ramirez', 'Jenny Rose', 'Wadwasin', NULL, '1988-06-20', 'Valle, Talavera, Nueva Ecija', '09276690118', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0429', 'Pulanco', 'Wilmarie', 'Buenaventura', NULL, '1998-01-19', 'Sta. Clara, Quezon, Nueva Ecija', '09059517677', NULL, 'Administrative Aide Iii', NULL, 'Permanent', 'Active'),
('TGH-0389', 'Quimson', 'Charolyn', 'Gulbique', NULL, '1976-12-20', 'Poblacion East, Rizal, Nueva Ecija', '09477040433', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0442', 'Quitoriano', 'Alejandro', 'Tomas', 'Ii', '1991-02-10', 'Kalikid Sur, Cabanatuan City, Nueva Ecija', '09356470619', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0541', 'Ramos', 'Feldy', 'Bacani', NULL, '1979-03-03', '#712 La Torre, Talavera, Nueva Ecija', '09771785166', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0548', 'Ramos', 'Marlon', 'Penilla', NULL, '1993-03-21', 'Purok 1, Caimito Street, Maestrang Kikay, Talavera, Nueva Ecija', '09650433895', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0558', 'Ramos', 'Clarissa', 'Mariano', NULL, '1994-03-23', 'Zone 2, Escribano St. Malayantoc, Sto. Domingo, N.E', '09757813833', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0526', 'Restua', 'Donna Ann', 'Esteban', NULL, '1991-08-29', '#535 Gatmaitan St. Poblacion Sur, Talavera, Nueva Ecija', '09561530536', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0515', 'Reyes', 'Beatriz Erika', 'Mones', NULL, '1999-08-08', 'Esguerra, Talavera, Nueva Ecija', '09550252442', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0584', 'Reyes', 'Angel', 'Rivera', 'Jr.', '1977-07-21', '387 Ubas St. Villa Benita Subdivision, Brgy. H.Concepcion Sr., Cabanatuan City Nueva Ecija', '09174097417', NULL, 'Medical Specialist Ii (Part-Time)', NULL, 'Contract of Service', 'Active'),
('TGH-0378', 'Reynado', 'Sheena', 'Talud', NULL, '1985-08-19', 'Andal Ali?o, Talavera, Nueva Ecija', '09071151446', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0423', 'Rodriguez', 'Alexander', 'Villafuerte', 'Jr.', '1980-08-01', 'Villaflor Street, Pag-Asa Dist., Talavera, Nueva Ecija', '09179420950', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0551', 'Romero', 'Manolito', 'Bulanadi', NULL, '1997-02-17', 'Purok 3, Gulod, Talavera, Nueva Ecija', '09534958699', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0575', 'Rondina', 'Razmin Ariza', 'Bustamante', NULL, '1998-12-23', 'La Torre, Talavera, Nueva Ecija', '09104343842', NULL, 'Admin Aide Vi', NULL, 'Contract of Service', 'Active'),
('TGH-0033', 'Ronquillo', 'Rey Romualdo', 'Nu?ez', NULL, '1968-01-11', 'Aduas Norte, Cabanatuan City, Nueva Ecija', '0927768403', NULL, 'Medical Officer Iv', NULL, 'Permanent', 'Active'),
('TGH-0497', 'Roque', 'Ruperto', 'Pascual', 'Jr', '1976-12-06', 'Pantoc Bulac, Talavera, Nueva Ecija', '09557628205', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0401', 'Rubin', 'Cristita Ruby Ann', 'Ruiz', NULL, '1990-12-25', 'Poblacion East, Rizal, Nueva Ecija', '09150827060', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0581', 'Ruizan', 'Lerevi Rizza', 'Dale', NULL, '1987-12-12', '273 M. Roxas St., Maestrang Kikay District, Talavera, Nueva Ecija', '09386203019', NULL, 'Chemist Ii', NULL, 'Permanent', 'Active'),
('TGH-0281', 'Ruiz-Nieves', 'Noreen', 'Piga', NULL, '1981-07-15', 'Santa Arcadia, Cabanatuan City, Nueva Ecija', '09155336648', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active');
INSERT INTO `employee` (`emp_id`, `lname`, `fname`, `mname`, `ename`, `birthday`, `address`, `contact_no`, `email`, `position`, `office_unit`, `emp_type`, `emp_status`) VALUES
('TGH-0225', 'Sabar', 'Sheryl Ann', 'Dela Cruz', NULL, '1983-02-06', 'Bantug Norte Cabanatuan City, Ne', '09328860032', NULL, 'Medical Specialist Ii', NULL, 'Permanent', 'Active'),
('TGH-0421', 'Saclolo', 'Princess Ma. Areliza', 'Soro', NULL, '1989-12-04', 'Marcos District, Talavera, Nueva Ecija', '09260134174', NULL, 'Medical Transcriptionist', NULL, 'Contract of Service', 'Active'),
('TGH-0088', 'Salazar', 'Bongolan', 'Theresa', NULL, '1966-06-16', 'G. Bunyi St. Buting Pasig City', '09178560043', NULL, 'Dentist Ii', NULL, 'Permanent', 'Active'),
('TGH-0139', 'Salazar', 'Mario', 'Javate', 'Jr', '1977-10-10', 'Maestrang Kikay, Talavera, Nueva Ecija', '09957951688', NULL, 'Nursing Attendant I', NULL, 'Permanent', 'Active'),
('TGH-0312', 'Salazar', 'Dennis Raymond', 'Fernando', NULL, '1973-01-30', 'Camella, Mabini Homesite, Cabanatuan City, Nueva Ecija', '09175966667', NULL, 'Medical Specialist Ii', NULL, 'Permanent', 'Active'),
('TGH-0502', 'Sales', 'Benedict', 'Montealegre', NULL, '1976-05-28', '221, Zone 1, Maestrang Kikay, Talavera, Nueva Ecija', '09125238255', NULL, 'Nursing Attendant I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0438', 'Salvahan', 'Samuel', 'Reyes', NULL, '1983-04-01', 'Baloc, Santo Domingo, Nueva Ecija', '09634928687', NULL, 'Driver', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0570', 'Samaniego', 'April Lyn', 'Buenaventura', NULL, '1995-04-22', 'Maria Theresa, Cabanatuan City, Nueva Ecija', '09176850200', NULL, 'Medical Officer Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0555', 'San Pedro', 'Joseph', 'Abayari', NULL, '1985-08-30', '441 Purok 6 Barangay Militar Fort Magsaysay Palayan City Nueva Ecija', '09399077193', NULL, 'Medical Specialist Ii (Part-Time)', NULL, 'Contract of Service', 'Active'),
('TGH-0556', 'San Pedro', 'Mae Ferrolyn', 'Quitolbo', NULL, '1983-11-04', '441 Purok 6 Barangay Militar Fort Magsaysay Palayan City Nueva Ecija', '09171723204', NULL, 'Medical Specialist Ii (Part-Time)', NULL, 'Contract of Service', 'Active'),
('TGH-0432', 'San Pedro', 'Joanna Marie', 'Vercaza', NULL, '1986-07-18', 'Purok 6, Homestead Ii,Talavera', '09260050793', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0374', 'Sangalang', 'Joyce Ann', 'Salas', NULL, '1999-02-12', 'La Torre, Talavera, Nueva Ecija', '09972272810', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0012', 'Sangalang', 'Lourdes', 'Manabat', NULL, '1977-02-26', 'Poblacion Sur, Talavera, Nueva Ecija', '09175660488', NULL, 'Pharmacist Iii', NULL, 'Permanent', 'Active'),
('TGH-0411', 'Santiago', 'Alma Grace', 'Valdez', NULL, '1987-08-03', 'Sicsican Matanda, Talavera, \nNueva Ecija', '09055422612', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0449', 'Santiago', 'Geneve Ann', 'Dabu', NULL, '1992-10-11', 'Poblacion North, Science City Of Mu?oz, Nueva Ecija', '09327183396', NULL, 'Medical Technologist Ii', NULL, 'Permanent', 'Active'),
('TGH-0450', 'Santin', 'Christine', 'Basilio', NULL, '1989-01-16', 'Pag-Asa Dist., Talavera, Nueva Ecija', '09179636954', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0489', 'Santos', 'Princes Joie', 'Reyes', NULL, '1993-06-14', 'Baloc, Santo Domingo, Nueva Ecija', '09265734520', NULL, 'Admitting Clerk', NULL, 'Contract of Service', 'Active'),
('TGH-0550', 'Sapiandante', 'Abner', 'Dela Cruz', NULL, '1993-09-02', 'Purok Diego Silang, Pinagpanaan, Talavera, Nueva Ecija', '09067883479', NULL, 'Watchman', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0510', 'Sarde?a', 'Ma. Mikaela', 'Caliboso', NULL, '1999-08-14', '578 Roxas St. Maestrang Kikay Dist. Talavera, Nueva Ecija', '09951906427', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0496', 'Sarmiento', 'Rafael', 'Yakat', NULL, '1992-12-19', 'Mayapyap Sur, Cabanatuan City, Nueva Ecija', '09350348035', NULL, 'Accountant Ii', NULL, 'Permanent', 'Active'),
('TGH-0544', 'Sedonio', 'Ian Miles Francis', 'Pataleta', NULL, '2000-03-12', '#4 D. Garcia St.Aduas Centro, Cabanatuan City, Nueva Ecija', '09568845298', NULL, 'Administrative Aide Iii', NULL, 'Contract of Service', 'Active'),
('TGH-0529', 'Sicat', 'Cindy', 'Yauco', NULL, '1988-08-18', '283 Blk 1 Dvf  Homes, Esguerra, Talavera, Nueva Ecija', '09558271890', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0100', 'Sitchon', 'Shienna Marlotte', 'De Guzman', NULL, '1991-04-06', 'Imelda District, Cabanatuan City, Nueva Ecija', '09285209523', NULL, 'Administrative Officer V', NULL, 'Permanent', 'Active'),
('TGH-0173', 'Soriano', 'Syrel', 'Presentacion', NULL, '1990-04-09', 'Mabini, Cabanatuan City, Nueva Ecija', '09178919013', NULL, 'Nutritionist-Dietitian Iii', NULL, 'Permanent', 'Active'),
('TGH-0464', 'Sta. Maria', 'Everlou', 'Tapang', NULL, '1988-01-04', 'Maestrang Kikay, Talavera, Nueva Ecija', '09126313895', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0562', 'Sundanum', 'Sydney', 'Hora', NULL, '1992-08-27', 'Purok 3, Obrero, Cabanatuan City, Nueva Eciha', '09617898359', NULL, 'Swo I', NULL, 'Contract of Service', 'Active'),
('TGH-0530', 'Tadeo', 'Victorino', 'Espino', NULL, '1993-03-25', '106 Ireneville Subd., Brgy. San Isidro, Cabanatuan City, Nueva Ecija', '09206751169', NULL, 'Medical Technologist I', NULL, 'Contract of Service', 'Active'),
('TGH-0456', 'Tambio', 'Emmanuel Noli', 'Concepcion', NULL, '1991-02-09', 'Mabini Homesite, Cabanatuan City, Nueva Ecija', '09296040833', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0506', 'Tipay', 'Yancy', 'Bonilla', NULL, '1995-12-07', 'Sto. Tomas Feria, Quezon, Nueva Ecija', '09363326270', NULL, 'Radiologic Technologist Aide', 'Radiology', 'Contract of Service', 'Active'),
('TGH-0418', 'Torres', 'Mary Joy', 'Santiago', NULL, '1986-08-12', 'Sta. Cruz Subd., San Antonio, Nueva Ecija', '09173149129', NULL, 'Medical Specialist Ii', NULL, 'Permanent', 'Active'),
('TGH-0580', 'Trajano', 'Ronaldo', 'Roque', 'Jr', '2000-03-27', 'La Torre Talavera Nueva Ecija', '09916392507', NULL, 'Watchman', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0431', 'Trinidad', 'Ma. Lourdes Bernadette', 'Domingo', NULL, '1989-03-26', '797 Burgos Ave. Fatima, Cabanatuan City', '09178091867', NULL, 'Medical Specialist Ii (Part-Time)', NULL, 'Permanent', 'Active'),
('TGH-0424', 'Trinos', 'Alia Joan Vernadine', 'Pablo', NULL, '1991-06-24', 'Malaya, Sto. Domingo, Nueva Ecija', '09173001687', NULL, 'Medical Officer Iv', NULL, 'Permanent', 'Active'),
('TGH-0467', 'Tumampo', 'Cherry Joy', 'Francisco', NULL, '1991-08-06', 'Sto. Tomas, San Jose City, Nueva Ecija', '09219717489', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0574', 'Urap-Urap', 'Majelyn', 'Tiangco', NULL, '1993-02-21', '148 Purok 2, Bantug, Talavera, Nueva Ecija', '09559109190', NULL, 'Admin Aide Vi', NULL, 'Contract of Service', 'Active'),
('TGH-0477', 'Uy', 'Trisha Mae', 'Espino', NULL, '2000-06-01', 'Baloc, Santo Domingo, Nueva Ecija', '09553707649', NULL, 'Medical Transcriptionist', NULL, 'Contract of Service', 'Active'),
('TGH-0501', 'Uy', 'Trisha Mae', 'Espino', NULL, '2000-06-01', 'Baloc, Santo Domingo, Nueva Ecija', '09553707649', NULL, 'Nurse I', 'Nursing', 'Contract of Service', 'Active'),
('TGH-0543', 'Valeda', 'Ian Christopher', 'Mariano', NULL, '1996-12-05', '0308 Narra I, Bitas, Cabanatuan City, Nueva Ecija', '09278848680', NULL, 'Administrative Aide Vi', NULL, 'Contract of Service', 'Active'),
('TGH-0124', 'Velarde', 'Jonafel', 'Ibarra', NULL, '1990-12-20', 'Baluga, Talavera, Nueva Ecija', '09171206433', NULL, 'Nurse Ii', NULL, 'Permanent', 'Active'),
('TGH-0371', 'Venturina', 'Aldrian Gabriel', 'Mauro', NULL, '1994-04-08', 'Bantug, Science City Of Mu?oz, Nueva Ecija', '09270025078', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0361', 'Villacorte', 'Van Dave', 'Diaz', NULL, '1998-01-16', 'Maestrang Kikay, Talavera, Nueva Ecija', '09495871086', NULL, 'Administrative Aide Iii', NULL, 'Permanent', 'Active'),
('TGH-0568', 'Villanueva', 'Kalvin Raeson', 'Cruz', NULL, '1994-04-30', '352 Maestrang Kikay, Talavera, Nueva Ecija', '09753107665', NULL, 'Admin. Aide Iii (Utility Worker)', NULL, 'Contract of Service', 'Active'),
('TGH-0585', 'Villanueva', 'Jaker', 'Padilla', NULL, '2003-08-29', 'Gulod, Talavera, Nueva Ecija', '09152587164', NULL, 'Administrative Aide Vi', NULL, 'Contract of Service', 'Active'),
('TGH-0266', 'Villanueva', 'Nicole Dianne', 'Santos', NULL, '1996-04-24', 'Esguerra, Talavera, Nueva Ecija', '09553705452', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0254', 'Viterbo', 'Amiel Reinerson', 'Daigdigan', NULL, '1988-09-28', 'Andal Ali?o, Talavera, Nueva Ecija', '09276139558', NULL, 'Nurse I', NULL, 'Permanent', 'Active'),
('TGH-0370', 'Vito', 'Princess Jasmine', 'Lopez', NULL, '1993-12-12', 'Pag-Asa, Talavera, Nueva Ecija', '09669809230', NULL, 'Medical Officer Iii', NULL, 'Permanent', 'Active'),
('TGH-0603', 'Wadwasin', 'Laurence Joyce', 'Tomas', NULL, '2001-07-09', '323, Purok 7, Collado Talavera, Nueva Ecija', '09564167778', NULL, 'Administrative Aide Vi', NULL, 'Contract of Service', 'Active'),
('TGH-0465', 'Yanguas', 'Janzen', 'Rivera', NULL, '2000-07-01', 'Bantug, Talavera, Nueva Ecija', '09362339824', NULL, 'Utility', 'Engineering', 'Contract of Service', 'Active'),
('TGH-0092', 'Yanguas', 'Pepito', 'Villaviza', NULL, '1977-02-15', 'Bantug, Talavera, Nueva Ecija', '09333965247', NULL, 'Administrative Aide Iv', NULL, 'Permanent', 'Active'),
('TGH-0388', 'Ylar', 'Annabelle', 'Azurin', NULL, '1982-09-10', 'Villa Ofelia Cabanatuan City, Nueva Ecija', '09391489733', NULL, 'Sonographer', 'Radiology', 'Contract of Service', 'Active'),
('TGH-0261', 'Yu', 'Kathleen Mae', 'Padre', NULL, '1998-09-09', 'Kapt Pepe Subd, Cabanatuan City, Nueva Ecija', '09190967617', NULL, 'Nurse 1', NULL, 'Permanent', 'Active'),
('TEST001', 'DOE', 'JOHN', NULL, NULL, '1990-01-01', '123 Test St', '09123456789', 'john.doe@test.com', 'Staff', 'IT Dept', 'Permanent', ''),
('TTGH-0001', 'sa', 'sa', 'sa', NULL, '2026-05-01', 'sa', '0950000000', '', 'sa', 'sa', 'Permanent', 'Active'),
('TTGH-0002', 'as', 'as', 'as', NULL, '2026-04-26', 'as', '', '', 'as', 'as', 'Permanent', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `vaccination`
--

CREATE TABLE `vaccination` (
  `vax_id` int(11) NOT NULL,
  `emp_id` varchar(255) NOT NULL,
  `vac_id` int(11) NOT NULL,
  `vax_date` varchar(255) NOT NULL,
  `vax_status` varchar(255) NOT NULL,
  `remarks` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vaccination`
--

INSERT INTO `vaccination` (`vax_id`, `emp_id`, `vac_id`, `vax_date`, `vax_status`, `remarks`) VALUES
(32, 'TGH-0535', 1, '2026-05-07', 'Vaccinated', ''),
(33, 'TGH-0448', 1, '2026-05-07', 'Deferred', 'zsczscszcszczsczsczsczsczscscs wsdc s dawd aws dawd aw daw daw d'),
(35, 'TGH-0310', 1, '2026-05-07', 'Vaccinated', ''),
(36, 'TGH-0590', 1, '2026-05-07', 'Vaccinated', ''),
(37, 'TTGH-0001', 1, '2026-05-07', 'Deferred', 'Not showed'),
(38, 'TGH-0310', 3, '2026-05-07', 'Deferred', 'high blood');

-- --------------------------------------------------------

--
-- Table structure for table `vaccine`
--

CREATE TABLE `vaccine` (
  `vac_id` int(11) NOT NULL,
  `vaccine_name` varchar(255) NOT NULL,
  `vac_lot` varchar(20) NOT NULL,
  `vac_quantity` int(11) NOT NULL,
  `vac_unit` varchar(20) NOT NULL,
  `vac_doses` int(11) NOT NULL,
  `expiry_date` varchar(50) NOT NULL,
  `vac_status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vaccine`
--

INSERT INTO `vaccine` (`vac_id`, `vaccine_name`, `vac_lot`, `vac_quantity`, `vac_unit`, `vac_doses`, `expiry_date`, `vac_status`) VALUES
(1, 'FLUQUADRI', '000001', 200, 'vial', 6, '2028-11-09', 'Active'),
(2, 'QUADRIVALENT INFLUENZA VACCINE', 'Y3A213V', 200, 'vial', 6, '2029-05-20', 'Active'),
(3, 'VAX1', 'LO1', 200, 'Vial', 3, '2029-06-05', 'Active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`acc_no`);

--
-- Indexes for table `vaccination`
--
ALTER TABLE `vaccination`
  ADD PRIMARY KEY (`vax_id`);

--
-- Indexes for table `vaccine`
--
ALTER TABLE `vaccine`
  ADD PRIMARY KEY (`vac_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `acc_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `vaccination`
--
ALTER TABLE `vaccination`
  MODIFY `vax_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `vaccine`
--
ALTER TABLE `vaccine`
  MODIFY `vac_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
