drop database if exists registertu;
create database registertu;
use registertu;
create table students
(
	student_id	int auto_increment,
	first_name	varchar(30),
	last_name	varchar(30),
	email		varchar(50),
	student_no	varchar(20),
	registered_at	timestamp default current_timestamp,
	primary key(student_id)
);
Insert into students(first_name,last_name,email,student_no) values('Aoife','Byrne','aoife.byrne@mytudublin.ie','B00123456');
Insert into students(first_name,last_name,email,student_no) values('Jack','Doyle','jack.doyle@mytudublin.ie','B00234567');
