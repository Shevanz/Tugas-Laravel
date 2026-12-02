-- Database praktikum (bab CRUD): company
CREATE DATABASE IF NOT EXISTS `company`;
USE `company`;

CREATE TABLE `employes` (
  `id` int(4) NOT NULL,
  `nama` varchar(30) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `gender` enum('L','P') DEFAULT NULL,
  `gaji` int(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `employes`
  ADD PRIMARY KEY (`id`);
COMMIT;
