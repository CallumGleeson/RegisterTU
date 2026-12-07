-- RegisterTU: adds dob to students and a courses table with start_date
-- WARNING: this drops and recreates students and courses (existing rows are lost)

CREATE DATABASE IF NOT EXISTS `registertu` DEFAULT CHARACTER SET utf8mb4;
USE `registertu`;

DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `student_id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(30) DEFAULT NULL,
  `last_name` varchar(30) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `student_no` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `registered_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `students` (`first_name`, `last_name`, `email`, `student_no`, `dob`) VALUES
	('Aoife', 'Byrne', 'aoife.byrne@mytudublin.ie', 'B00123456', '2003-04-12'),
	('Jack', 'Doyle', 'jack.doyle@mytudublin.ie', 'B00234567', '2004-09-30'),
	('Sean', 'O\'Brien', 'sean.obrien@mytudublin.ie', 'B00999999', '2002-12-06');

DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `course_id` int NOT NULL AUTO_INCREMENT,
  `course_name` varchar(60) NOT NULL,
  `start_date` date NOT NULL,
  PRIMARY KEY (`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `courses` (`course_name`, `start_date`) VALUES
	('Computing', '2027-01-18'),
	('Business', '2027-02-01'),
	('Engineering', '2027-09-06'),
	('Evening Cert in IT', '2026-09-07');
