DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS comments;

CREATE TABLE IF NOT EXISTS users (
        id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(40) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        mail VARCHAR(255) NOT NULL UNIQUE,
        confirmed_mail BOOLEAN NOT NULL DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS posts (
        id INT,
        posterID INT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        content VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS comments (
        id INT,
        posterID INT,
        postID INT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        content VARCHAR(1000)
);