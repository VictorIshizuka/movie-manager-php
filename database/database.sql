CREATE TABLE movies (
id integer primary KEY,
title varchar(255) not null,
description text,
year_release integer not null,
user_id integer not null,
image varchar(255),
category_id integer not null
FOREIGN KEY (user_id) REFERENCES users(id)
FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE categories (
id integer primary key,
name varchar(255) not null
);

CREATE TABLE users (
id integer primary key,
name varchar(255) not null,
email varchar(255) not null,
password varchar(255) not null
);

CREATE TABLE evaluation (
id integer primary key,
user_id integer not null,
movie_id integer not null,
comment text,
note integer,
FOREIGN KEY (user_id) REFERENCES users(id)
FOREIGN KEY (movie_id) REFERENCES movies(id)
);

INSERT INTO categories ('name') VALUES 
('Ação'),
('Comédia'),
('Drama'),
('Terror'),
('FIccção Científica'),
('Fantasia'),
('Romance'),
('Animação'),
('Mistério');