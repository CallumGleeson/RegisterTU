-- V6: staff login (users table)
drop database if exists registertu;
create database registertu;
use registertu;
create table courses
(
    course_id   int auto_increment,
    course_code varchar(10),
    title       varchar(50),
    start_date  date,
    primary key(course_id)
);
create table students
(
    student_id      int auto_increment,
    first_name      varchar(30),
    last_name       varchar(30),
    email           varchar(50),
    student_no      varchar(20),
    dob             date,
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
-- New in V6: users table for staff logins
create table users
(
    user_id     int auto_increment,
    username        varchar(30),
    password_hash   varchar(255),
    primary key(user_id)
);
Insert into courses(course_code,title,start_date) values('TU914','Computing','2027-01-18');
Insert into courses(course_code,title,start_date) values('TU859','Business','2027-02-01');
Insert into courses(course_code,title,start_date) values('TU801','Sport Management','2027-09-06');

Insert into students(first_name,last_name,email,student_no,dob,year_of_study,study_mode,modules,study_hours,agreed_rules,course_id) values('Aoife','Byrne','aoife.byrne@mytudublin.ie','B00123456','2003-04-12',2,'Full-time','Web Development, Data Analytics',25,true,1);
Insert into students(first_name,last_name,email,student_no,dob,year_of_study,study_mode,modules,study_hours,agreed_rules,course_id) values('Jack','Doyle','jack.doyle@mytudublin.ie','B00234567','2004-09-30',1,'Part-time','',12,true,2);

-- the password is Staff123, stored as a hash made with PHP's password_hash()
Insert into users(username,password_hash) values('staff','$2y$10$qpsc/KXQFohcF8KNEVwO5uMnx5I.ACYymXNKRvJKc3tUrUrwd5r1e');
