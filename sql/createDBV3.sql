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