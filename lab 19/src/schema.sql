CREATE DATABASE IF NOT EXISTS lab19
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE lab19;

CREATE TABLE authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL
);

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author_id INT NULL,
    FOREIGN KEY (author_id)
        REFERENCES authors(id)
        ON DELETE SET NULL
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL,
    email VARCHAR(150) NOT NULL
);

INSERT INTO authors (name) VALUES
('Тарас Шевченко'),
('Леся Українка'),
('Іван Франко'),
('Ліна Костенко');

INSERT INTO books (title, author_id) VALUES
('Кобзар', 1),
('Гайдамаки', 1),
('Лісова пісня', 2),
('Захар Беркут', 3),
('Невідомий автор', NULL);

INSERT INTO users (username, email) VALUES
('Олена', 'olena@example.com'),
('Андрій', 'andriy@example.com'),
('Марія', 'maria@example.com');