CREATE TABLE IF NOT EXISTS `graduates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `age` int(3) NOT NULL,
  `academic_year` varchar(20) NOT NULL,
  `course` varchar(100) NOT NULL,
  `photo` varchar(255) DEFAULT 'default.jpg',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;