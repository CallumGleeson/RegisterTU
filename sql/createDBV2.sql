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
create table students
(
    student_id  int auto_increment,
    first_name  varchar(30),
    last_name   varchar(30),
    email       varchar(50),
    student_no  varchar(20),
    course_id   int,
    registered_at   timestamp default current_timestamp,
    primary key(student_id),
    foreign key(course_id) references courses(course_id)
);
Insert into courses(course_code,title) values('TU914','Computing');
Insert into courses(course_code,title) values('TU859','Business');
Insert into courses(course_code,title) values('TU801','Sport Management');

Insert into students(first_name,last_name,email,student_no,course_id) values('Aoife','Byrne','aoife.byrne@mytudublin.ie','B00123456',1);
Insert into students(first_name,last_name,email,student_no,course_id) values('Jack','Doyle','jack.doyle@mytudublin.ie','B00234567',2);