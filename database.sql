-- CSC 3800 Project Part 1 - Task 2
-- Created by Jonathan Harmon
-- Database: ACMJonathan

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

-- Insert sample login records
-- Ray: cowboy
-- Selva: supplied password hash

INSERT INTO memberPW (UserName, PassWord, eMail)
VALUES
('Ray', '248510136410798c784ba702df249756ad286be4', NULL),
('Selva', 'c60266a8adad2f8ee67d793b4fd3fd0ffd73cc61', NULL);
