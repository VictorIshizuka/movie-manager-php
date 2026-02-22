CREATE TABLE movies (
id integer primary KEY,
title varchar(255) not null,
description text,
year_release integer,
user_id,
FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE users (
id integer primary key,
name varchar(255) not null,
email varchar(255) not null,
password varchar(255) not null
);

CREATE TABLE evaluation (
id integer primary key,
user_id integer,
movie_id integer,
comment text,
note integer,
FOREIGN KEY (user_id) REFERENCES users(id)
FOREIGN KEY (movie_id) REFERENCES movies(id)
);