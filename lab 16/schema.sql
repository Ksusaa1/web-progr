CREATE DATABASE IF NOT EXISTS lab16
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE lab16;

CREATE TABLE authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL
);

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author_id INT NULL,
    FOREIGN KEY (author_id)
        REFERENCES authors(id)
        ON DELETE SET NULL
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