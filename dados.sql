CREATE DATABASE cloudsong;
USE cloudsong;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

-- Inserindo um usuário de teste (Senha: 123456)
INSERT INTO usuarios (nome, email, senha) 
VALUES ('Artista Teste', 'teste@email.com', '123456');