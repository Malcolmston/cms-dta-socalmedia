DROP DATABASE IF EXISTS social_media;

CREATE DATABASE social_media;

use social_media;

CREATE TABLE IF NOT EXISTS user (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(255) NOT NULL,
    lastname  VARCHAR(255) NOT NULL,
    bday DATE NOT NULL,
    age      INT DEFAULT 0,
    age_type INT DEFAULT 0,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP DEFAULT NULL
);

CREATE TABLE userDetail (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    bio VARCHAR(2000) NOT NULL,
    location POINT srid 4326 NOT NULL,
    image BLOB NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(id)
);


INSERT INTO user (name, username, password) VALUES ('abe', 'admin', 'apple');
INSERT INTO user (name, username, password) VALUES ('bob', 'bob', 'banana');
INSERT INTO user (name, username, password) VALUES ('carol', 'carol', 'cherry');


CREATE TRIGGER before_user_insert
    BEFORE INSERT ON user FOR EACH ROW
BEGIN
    SET NEW.age      = TIMESTAMPDIFF(YEAR, NEW.bday, CURDATE());
    SET NEW.age_type = CASE WHEN NEW.age <= 10 THEN 0 WHEN NEW.age < 18 THEN 1 ELSE 2 END;
END;

CREATE TRIGGER before_user_update
    BEFORE UPDATE ON user FOR EACH ROW
BEGIN
    SET NEW.age      = TIMESTAMPDIFF(YEAR, NEW.bday, CURDATE());
    SET NEW.age_type = CASE WHEN NEW.age <= 10 THEN 0 WHEN NEW.age < 18 THEN 1 ELSE 2 END;
END;

INSERT INTO user (name, username, password, bday) VALUES ('abe', 'admin', 'apple', '1990-04-12');
INSERT INTO user (name, username, password, bday) VALUES ('bob', 'bob', 'banana', '2000-08-23');
INSERT INTO user (name, username, password, bday) VALUES ('carol', 'carol', 'cherry', '2010-11-05');

INSERT INTO user (name, role, username, password, bday) VALUES ('dave', 'admin', 'dave', 'date', '1985-01-30');
