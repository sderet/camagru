CREATE TABLE IF NOT EXISTS users (id int, username varchar(40), salt varchar(10), password varchar(255), mail varchar(255));

CREATE TABLE IF NOT EXISTS posts (id int, posterID int, posttime int, content varchar(255));

CREATE TABLE IF NOT EXISTS comments (id int, posterID int, postID int, posttime int, content varchar(1000));