USE noite_escura;

CREATE DATABASE noite_escura;

USE noite_escura;

CREATE TABLE comentarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    data_comentario DATETIME NOT NULL,
    texto TEXT NOT NULL
);
 