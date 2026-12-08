<<<<<<< HEAD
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
=======
-- V4: rich registration form (year, study mode, modules, study hours, college rules)
drop database if exists registertu;
create database registertu;
use registertu;
create table courses
(
    course_id   int auto_increment,
    course_code varchar(10),
    title       varchar(50),
    primary key(course_id)
);
-- New in V4: year_of_study, study_mode, modules, study_hours, agreed_rules
create table students
(
    student_id      int auto_increment,
    first_name      varchar(30),
    last_name       varchar(30),
    email           varchar(50),
    student_no      varchar(20),
    year_of_study   int,
    study_mode      varchar(10),
    modules         varchar(255),
    study_hours     int,
    agreed_rules    boolean,
    course_id       int,
    registered_at   timestamp default current_timestamp,
    primary key(student_id),
    foreign key(course_id) references courses(course_id)
);
Insert into courses(course_code,title) values('TU914','Computing');
Insert into courses(course_code,title) values('TU859','Business');
Insert into courses(course_code,title) values('TU801','Sport Management');

Insert into students(first_name,last_name,email,student_no,year_of_study,study_mode,modules,study_hours,agreed_rules,course_id) values('Aoife','Byrne','aoife.byrne@mytudublin.ie','B00123456',2,'Full-time','Web Development, Data Analytics',25,true,1);
Insert into students(first_name,last_name,email,student_no,year_of_study,study_mode,modules,study_hours,agreed_rules,course_id) values('Jack','Doyle','jack.doyle@mytudublin.ie','B00234567',1,'Part-time','',12,true,2);
>>>>>>> ee80288c9f04c008319bbbbd970968a2905612e1
