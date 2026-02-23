DROP DATABASE IF EXISTS social_media;

CREATE DATABASE social_media;

use social_media;

CREATE TABLE IF NOT EXISTS user (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO user (name, username, password) VALUES ('abe', 'admin', 'apple');
INSERT INTO user (name, username, password) VALUES ('bob', 'bob', 'banana');
INSERT INTO user (name, username, password) VALUES ('carol', 'carol', 'cherry');
