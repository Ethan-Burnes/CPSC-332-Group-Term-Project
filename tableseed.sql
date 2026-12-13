/* Logan Ibasitas | Ethan Burnes | Hai-Duong To */

USE cs332f??;

/* 3 Professors */
INSERT INTO professor (ssn, professor_name, street, city, state, zip_code, phone_area_code, phone_number, sex, title, salary) VALUES
('938444112', 'Shawn Wang',     '20 Aerington Ave', 'Fullerton', 'CA', '92831', '657', '6570101', 'M', 'Professor', 110000.00),
('912320213', 'John Ibrahim',   '33 Burmingham',    'Anaheim',   'CA', '92123', '714', '9908129', 'M', 'Professor', 99100.00),
('344924192', 'Veronica Smith', '14 Crane',         'Irvine',    'CA', '91152', '949', '1680950', 'F', 'Professor', 102000.00);

/* 2 Departments */
INSERT INTO department (dept_no, dept_name, phone_area_code, phone_number, office_location, chair_ssn) VALUES
(1, 'Computer Science', '657', '5551001', 'ECS-100', '938444112'),
(2, 'Mathematics',      '453', '5551012', 'MH-154',  '344924192');

/* Professor Degrees */
INSERT INTO professor_degree VALUES
('938444112', 'PhD Computer Science'),
('938444112', 'MS Mathematics'),
('912320213', 'PhD Computer Science'),
('344924192', 'PhD Mathematics');

/* 8 Students */
INSERT INTO student (cwid, first_name, last_name, street, city, state, zip_code, phone_area_code, phone_number, major_dept_no) VALUES
('345987341', 'Logan',    'Ibasitas', '64 Fumington',  'San Diego', 'CA', '99821', '714', '5552001', 1),
('999374001', 'Gabriel',  'Palma',    '42 Crash',      'San Diego', 'CA', '99821', '714', '4330855', 1),
('021882635', 'Ethan',    'Albert',   '28 Alma',       'San Diego', 'CA', '99821', '714', '5558080', 1),
('495302433', 'Alex',     'Franklin', '30 Amco',       'La Mesa',   'CA', '91944', '714', '4548987', 1),
('123456789', 'Fredrick', 'Johnson',  '88 Fullerton',  'La Mesa',   'CA', '99821', '714', '4444444', 2),
('102918473', 'Charles',  'Shawn',    '68 Buena Park', 'Oceanside', 'CA', '92056', '714', '4321567', 2),
('748362912', 'Steve',    'Smith',    '80 Ranch',      'Encititas', 'CA', '92024', '714', '5795798', 2),
('723421296', 'Paula',    'Grace',    '45 Flower',     'Oceanside', 'CA', '92054', '714', '2737575', 2);

/* Student Minors */
INSERT INTO student_minor VALUES
('345987341', 2),
('102918473', 1);

/* 4 Courses */
INSERT INTO course (course_no, course_title, textbook, units, dept_no) VALUES
('CPSC 131',  'Data Structures',             'Open Data Structures (C++ edition)',                 3, 1),
('CPSC 121',  'Object-Oriented Programming', 'Starting Out with C++: Early Objects (8th edition)', 3, 1),
('CPSC 332',  'Files & Databases',           'Fundamentals Of Database Systems 7th Edition',       3, 1),
('MATH 150A', 'Calculus I',                  'Calculus',                                           4, 2);

/* Prequisites */
INSERT INTO prerequisite (course_no, prereq_course_no) VALUES
('CPSC 332', 'CPSC 131'),
('CPSC 131', 'CPSC 121');

/* Sections */

INSERT INTO section (course_no, section_no, classroom, num_seats, meeting_days, begin_time, end_time, professor_ssn) VALUES
('CPSC 121',  1, 'ECS-406', 33, 'Mon Wed', '08:00:00', '09:45:00', '938444112'),
('CPSC 131',  1, 'ECS-407', 30, 'Tue Thu', '10:00:00', '11:15:00', '912320213'),
('CPSC 131',  2, 'ECS-407', 30, 'Tue Thu', '11:30:00', '12:45:00', '912320213'),
('CPSC 332',  1, 'H-467',   31, 'Tue Thu', '14:00:00', '15:15:00', '938444112'),
('MATH 150A', 1, 'MH-551',  32, 'Mon Wed', '08:30:00', '09:50:00', '344924192'),
('MATH 150A', 2, 'MH-553',  34, 'Mon Wed', '12:15:00', '13:45:00', '344924192');


/* 20 Enrollment Records */
INSERT INTO enrollment (cwid, course_no, section_no, grade) VALUES
('345987341', 'CPSC 131',  1, 'A'),  ('345987341', 'CPSC 121',  1, 'A-'),
('999374001', 'CPSC 131',  2, 'A+'), ('999374001', 'CPSC 332',  1, 'B'),  ('999374001', 'MATH 150A', 2, 'A+'),
('021882635', 'CPSC 121',  1, 'A+'), ('021882635', 'CPSC 131',  1, 'C+'), ('021882635', 'MATH 150A', 1, 'A+'),
('495302433', 'MATH 150A', 1, 'A+'), ('495302433', 'CPSC 121',  1, 'B+'), ('495302433', 'CPSC 332',  1, 'A'),
('123456789', 'CPSC 131',  1, 'A'),  ('123456789', 'CPSC 121',  1, 'A-'), ('123456789', 'MATH 150A',  2, 'A+'),
('723421296', 'CPSC 332',  1, 'B'),  ('723421296', 'MATH 150A', 2, 'A+'),
('102918473', 'CPSC 121',  1, 'A+'), ('102918473', 'CPSC 131',  1, 'C+'),
('748362912', 'MATH 150A', 1, 'A+'), ('748362912', 'CPSC 131',  2, 'A');
