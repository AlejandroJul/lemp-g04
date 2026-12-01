CREATE DATABASE IF NOT EXISTS lemp_g04
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE lemp_g04;

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    anio INT NOT NULL,
    categoria_id INT NOT NULL,
    CONSTRAINT fk_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id)
) ENGINE=InnoDB;

INSERT INTO categorias (nombre) VALUES
('Sistemas Operativos'), ('Redes'), ('Bases de Datos'), ('Programación'), ('Seguridad');

INSERT INTO libros (titulo, autor, anio, categoria_id) VALUES
('Sistemas Operativos Modernos', 'Andrew Tanenbaum', 2015, 1),
('Linux Administration Handbook', 'Evi Nemeth', 2017, 1),
('Redes de Computadoras', 'Andrew Tanenbaum', 2012, 2),
('TCP/IP Illustrated', 'Kevin Fall', 2011, 2),
('Fundamentos de Bases de Datos', 'Abraham Silberschatz', 2014, 3),
('SQL Performance Explained', 'Markus Winand', 2012, 3),
('Clean Code', 'Robert C. Martin', 2008, 4),
('The Pragmatic Programmer', 'David Thomas', 2019, 4),
('Hacking: The Art of Exploitation', 'Jon Erickson', 2008, 5),
('The Web Application Hacker Handbook', 'Dafydd Stuttard', 2011, 5);
