-- CREATE DATABASE
CREATE DATABASE IF NOT EXISTS outpass_db;
USE outpass_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(50)
);

INSERT INTO users (username,password)
VALUES ('student1','12345');

-- TABLE CREATE
CREATE TABLE outpass (
    id INT AUTO_INCREMENT PRIMARY KEY,

    sno INT NOT NULL,

    student_name VARCHAR(100) NOT NULL,
    class_section VARCHAR(50) NOT NULL,

    date DATE NOT NULL,
    time TIME NOT NULL,

    reason TEXT NOT NULL,

    with_whom VARCHAR(50) NOT NULL,
    guardian_name VARCHAR(100),

    van_number VARCHAR(20)
);