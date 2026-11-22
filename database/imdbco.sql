DROP DATABASE IF EXISTS imdbco;
CREATE DATABASE imdbco CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE imdbco;

CREATE TABLE address(
   id_address INT UNSIGNED AUTO_INCREMENT,
   street VARCHAR(100),
   zipcode VARCHAR(15),
   city VARCHAR(50),
   PRIMARY KEY(id_address)
);

CREATE TABLE movie(
   id_movie INT UNSIGNED AUTO_INCREMENT,
   title VARCHAR(50),
   synopsis TEXT,
   release_date DATE,
   duration TIME,
   price DECIMAL(3,2),
   last_modification DATETIME,
   poster VARCHAR(255),
   PRIMARY KEY(id_movie)
);

CREATE TABLE director(
   id_director INT UNSIGNED AUTO_INCREMENT,
   firstname VARCHAR(50) DEFAULT 'Anonymous',
   lastname VARCHAR(50) DEFAULT'Anonymous',
   birth_date DATE,
   PRIMARY KEY(id_director)
);

CREATE TABLE actor(
   id_actor INT UNSIGNED AUTO_INCREMENT,
   firstname VARCHAR(50),
   lastname VARCHAR(50),
   birth_date DATE,
   PRIMARY KEY(id_actor)
);

CREATE TABLE category(
   id_category INT UNSIGNED AUTO_INCREMENT,
   name VARCHAR(50),
   PRIMARY KEY(id_category)
);

CREATE TABLE user(
   email VARCHAR(50) NOT NULL,
   password VARCHAR(255),
   username VARCHAR(50) NOT NULL,
   firstname VARCHAR(50),
   lastname VARCHAR(50),
   birth_date DATE,
   id_address INT UNSIGNED,
   PRIMARY KEY(email),
   FOREIGN KEY(id_address) REFERENCES address(id_address)
);

CREATE TABLE purchase(
   id_purchase INT UNSIGNED AUTO_INCREMENT,
   date_purchase DATETIME,
   email VARCHAR(50) NOT NULL,
   PRIMARY KEY(id_purchase),
   FOREIGN KEY(email) REFERENCES user(email)
);

CREATE TABLE realise(
   id_movie INT UNSIGNED,
   id_director INT UNSIGNED,
   PRIMARY KEY(id_movie, id_director),
   FOREIGN KEY(id_movie) REFERENCES movie(id_movie),
   FOREIGN KEY(id_director) REFERENCES director(id_director)
);

CREATE TABLE play(
   id_movie INT UNSIGNED,
   id_actor INT UNSIGNED,
   PRIMARY KEY(id_movie, id_actor),
   FOREIGN KEY(id_movie) REFERENCES movie(id_movie),
   FOREIGN KEY(id_actor) REFERENCES actor(id_actor)
);

CREATE TABLE is_in_category(
   id_movie INT UNSIGNED,
   id_category INT UNSIGNED,
   PRIMARY KEY(id_movie, id_category),
   FOREIGN KEY(id_movie) REFERENCES movie(id_movie),
   FOREIGN KEY(id_category) REFERENCES category(id_category)
);

CREATE TABLE cart(
   email VARCHAR(50) NOT NULL,
   id_movie INT UNSIGNED,
   PRIMARY KEY(email, id_movie),
   FOREIGN KEY(email) REFERENCES user(email),
   FOREIGN KEY(id_movie) REFERENCES movie(id_movie)
);

CREATE TABLE is_in_purchase(
   id_movie INT UNSIGNED,
   id_purchase INT UNSIGNED,
   PRIMARY KEY(id_movie, id_purchase),
   FOREIGN KEY(id_movie) REFERENCES movie(id_movie),
   FOREIGN KEY(id_purchase) REFERENCES purchase(id_purchase)
);

/*insert*/

INSERT INTO category(name)
VALUES('Action'),('Drama'),('Comedy'),('Crime'),('Adventure'),('Fantasy'),('Science fiction'),('Thriller'),('Horror'),('Animation'),('Romance'),('Mystery'),('War'),('Biography'),('Documentary');

/*insertion d'un compte administrateur*/

INSERT INTO user(email,password,username)
VALUES('administrator@database.com','$2y$10$ZLZMX3sPEuTJysUNvGbl8eRCaS/lch5KbYepmmXQWVlWQI7yum98K','admin')

