DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS likes;

CREATE TABLE IF NOT EXISTS users (
        id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(40) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        mail VARCHAR(255) NOT NULL UNIQUE,
        confirmed_mail BOOLEAN NOT NULL DEFAULT 0,
        mail_confirm_id VARCHAR(32) NOT NULL UNIQUE,
        mail_from_comments BOOLEAN NOT NULL DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS posts (
        id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
        userID INT,
        image VARCHAR(255),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        content VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS comments (
        id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
        userID INT,
        postID INT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        content VARCHAR(1000)
);

CREATE TABLE IF NOT EXISTS likes (
        userID INT NOT NULL,
        postID INT NOT NULL,
        foreign key (postID) references posts(id) on delete cascade on update cascade,
        foreign key (userID) references users(id) on delete cascade on update cascade,
        PRIMARY KEY(postID, userID)
);