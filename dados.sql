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

-- Tabela de musicas



CREATE TABLE IF NOT EXISTS musicas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    artista VARCHAR(120) NOT NULL,
    caminho_audio VARCHAR(255) NOT NULL,
    caminho_capa VARCHAR(255) DEFAULT NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_musicas_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON DELETE CASCADE
);