-- CSC 3800 Project Part 1 - Task 2
-- Database name follows the assignment's ACM + first-name convention.
-- If your instructor requires a different exact database name, change it here
-- and use the same name in the PHP connection files.

CREATE DATABASE IF NOT EXISTS ACMJonathan;
USE ACMJonathan;

-- memberPW stores login information.
-- MemberNo is generated here and is used to connect the member record.
CREATE TABLE IF NOT EXISTS memberPW (
    MemberNo INT NOT NULL AUTO_INCREMENT,
    UserName VARCHAR(50) NOT NULL,
    PassWord VARCHAR(255) NOT NULL,
    eMail VARCHAR(120) DEFAULT NULL,
    PRIMARY KEY (MemberNo),
    UNIQUE KEY unique_username (UserName)
) ENGINE=InnoDB;

-- member stores personal/member information.
-- MemberNo is the primary key and references memberPW.MemberNo.
CREATE TABLE IF NOT EXISTS member (
    MemberNo INT NOT NULL,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    Deposit DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    PRIMARY KEY (MemberNo),
    CONSTRAINT fk_member_memberpw
        FOREIGN KEY (MemberNo)
        REFERENCES memberPW (MemberNo)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- The assignment asks for mock-up records in memberPW and matching
-- records in member. Add the instructor-provided mock-up data through
-- phpMyAdmin after creating the tables. Do not invent missing names,
-- emails, deposits, or passwords.
--
-- Known assignment details:
-- Ray's username is Ray; password is cowboy.
-- SHA-1("cowboy") = 248510136410798c784ba702df249756ad286be4
-- Selva's supplied SHA-1 password hash is:
-- c60266a8adad2f8ee67d793b4fd3fd0ffd73cc61
--
-- These two example INSERT statements create login rows only.
-- Add matching member rows with the correct FirstName, LastName, and
-- Deposit values from the instructor's mock-up data before using the JOIN.
INSERT INTO memberPW (UserName, PassWord, eMail)
VALUES
('Ray', '248510136410798c784ba702df249756ad286be4', NULL),
('Selva', 'c60266a8adad2f8ee67d793b4fd3fd0ffd73cc61', NULL);
