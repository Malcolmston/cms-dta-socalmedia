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
    image LONGBLOB,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(id)
);

CREATE PROCEDURE insert_user(
    IN firstname VARCHAR(255),
    IN lastname VARCHAR(255),
    IN username VARCHAR(255),
    IN password VARCHAR(255),
    IN bday DATE,
    IN bio VARCHAR(2000),
    IN lat DECIMAL(10, 8),
    IN lng DECIMAL(10, 8),
    IN image BLOB,
    OUT id INT
) BEGIN
    INSERT INTO user (firstname, lastname, username, password, bday) VALUES (firstname, lastname, username, password, bday);
    SET id = LAST_INSERT_ID();
    INSERT INTO userDetail (user_id, bio, location, image) VALUES (id, bio, ST_SRID(POINT(lat, lng), 4326), image);
END;

CREATE TABLE IF NOT EXISTS post
(
    id         INT                     NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(255)            NOT NULL,
    user_id    INT                     NOT NULL,
    tags       JSON                    NOT NULL,
    media      BLOB                    NOT NULL,
    caption    VARCHAR(255)            NOT NULL,
    views      INT                     NOT NULL DEFAULT 0,
    min_age    INT                     NOT NULL DEFAULT 0,
    max_age    INT                     NOT NULL DEFAULT 150,
    likes      INT                     NOT NULL DEFAULT 0,
    comments   INT                     NOT NULL DEFAULT 0,
    is_public  BOOLEAN                 NOT NULL DEFAULT TRUE,
    type       ENUM ('image', 'video') NOT NULL DEFAULT 'image',
    created_at TIMESTAMP                        DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP                        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP                        DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES user (id),
    CONSTRAINT post_age_check CHECK (min_age >= 10 AND min_age <= 150 AND max_age >= 10 AND max_age <= 150 AND
                                     min_age <= max_age)
);

CREATE TABLE IF NOT EXISTS report (
  reporter INT NOT NULL,
  user_id INT NOT NULL,
  post_id INT NOT NULL,
  type ENUM('spam', 'hate', 'age') NOT NULL,
  level INT AS (CASE type WHEN 'spam' THEN 1 WHEN 'hate' THEN 2 WHEN 'age' THEN 3 END),
  reason VARCHAR(2000) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at TIMESTAMP DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES user(id),
    FOREIGN KEY (post_id) REFERENCES post(id),
  FOREIGN KEY (reporter) REFERENCES user(id)
);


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




INSERT INTO user (firstname, lastname, username, password, bday) VALUES ('Abe', 'Smith', 'admin', 'apple', '1990-04-12');
INSERT INTO user (firstname, lastname, username, password, bday) VALUES ('Bob', 'Jones', 'bob', 'banana', '2000-08-23');
INSERT INTO user (firstname, lastname, username, password, bday) VALUES ('Carol', 'White', 'carol', 'cherry', '2010-11-05');

INSERT INTO user (firstname, lastname, role, username, password, bday) VALUES ('Dave', 'Brown', 'admin', 'dave', 'date', '1985-01-30');


INSERT INTO userDetail (user_id, bio, location)
VALUES (1, 'I am a user', ST_SRID(POINT(10, 10), 4326));
INSERT INTO userDetail (user_id, bio, location)
VALUES (2, 'I am a user', ST_SRID(POINT(10, 10), 4326));
INSERT INTO userDetail (user_id, bio, location)
VALUES (3, 'I am a user', ST_SRID(POINT(10, 10), 4326));

SELECT * from user, userDetail
WHERE user.id = userDetail.user_id;

SELECT * from user
NATURAL JOIN userDetail;


SELECT * FROM user
JOIN userDetail USING (id);

