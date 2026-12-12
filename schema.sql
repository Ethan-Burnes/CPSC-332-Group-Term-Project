/* Logan Ibasitas | Ethan Burnes | Hai-Duong To */

CREATE DATABASE IF NOT EXISTS university_project CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE university_project;

CREATE TABLE professor (
  ssn CHAR(9) PRIMARY KEY,
  professor_name VARCHAR(100) NOT NULL,
  street VARCHAR(100), city VARCHAR(60), state CHAR(2), zip_code VARCHAR(10),
  phone_area_code CHAR(3), phone_number CHAR(7),
  sex VARCHAR(20), title VARCHAR(80), salary DECIMAL(10,2)
);

CREATE TABLE department (
  dept_no INT PRIMARY KEY,
  dept_name VARCHAR(100) NOT NULL,
  phone_area_code CHAR(3), phone_number CHAR(7),
  office_location VARCHAR(100),
  chair_ssn CHAR(9) NOT NULL UNIQUE,
  CONSTRAINT fk_department_chair FOREIGN KEY (chair_ssn) REFERENCES professor(ssn)
);

CREATE TABLE professor_degree (
  ssn CHAR(9) NOT NULL,
  degree VARCHAR(100) NOT NULL,
  PRIMARY KEY (ssn, degree),
  FOREIGN KEY (ssn) REFERENCES professor(ssn)
);

CREATE TABLE student (
  cwid CHAR(9) PRIMARY KEY,
  first_name VARCHAR(60) NOT NULL, last_name VARCHAR(60) NOT NULL,
  street VARCHAR(100), city VARCHAR(60), state CHAR(2), zip_code VARCHAR(10),
  phone_area_code CHAR(3), phone_number CHAR(7),
  major_dept_no INT NOT NULL,
  FOREIGN KEY (major_dept_no) REFERENCES department(dept_no)
);

CREATE TABLE student_minor (
  cwid CHAR(9) NOT NULL,
  dept_no INT NOT NULL,
  PRIMARY KEY (cwid, dept_no),
  FOREIGN KEY (cwid) REFERENCES student(cwid),
  FOREIGN KEY (dept_no) REFERENCES department(dept_no)
);

CREATE TABLE course (
  course_no VARCHAR(20) PRIMARY KEY,
  course_title VARCHAR(100) NOT NULL,
  textbook VARCHAR(150),
  units TINYINT UNSIGNED NOT NULL,
  dept_no INT NOT NULL,
  FOREIGN KEY (dept_no) REFERENCES department(dept_no)
);

CREATE TABLE prerequisite (
  course_no VARCHAR(20) NOT NULL,
  prereq_course_no VARCHAR(20) NOT NULL,
  PRIMARY KEY (course_no, prereq_course_no),
  FOREIGN KEY (course_no) REFERENCES course(course_no),
  FOREIGN KEY (prereq_course_no) REFERENCES course(course_no),
  CONSTRAINT chk_not_own_prerequisite CHECK (course_no <> prereq_course_no)
);

CREATE TABLE section (
  course_no VARCHAR(20) NOT NULL,
  section_no INT NOT NULL,
  classroom VARCHAR(60), num_seats INT UNSIGNED NOT NULL,
  meeting_days VARCHAR(30), begin_time TIME, end_time TIME,
  professor_ssn CHAR(9) NOT NULL,
  PRIMARY KEY (course_no, section_no),
  FOREIGN KEY (course_no) REFERENCES course(course_no),
  FOREIGN KEY (professor_ssn) REFERENCES professor(ssn)
);

CREATE TABLE enrollment (
  cwid CHAR(9) NOT NULL,
  course_no VARCHAR(20) NOT NULL,
  section_no INT NOT NULL,
  grade VARCHAR(3),
  PRIMARY KEY (cwid, course_no, section_no),
  FOREIGN KEY (cwid) REFERENCES student(cwid),
  FOREIGN KEY (course_no, section_no) REFERENCES section(course_no, section_no)
);
