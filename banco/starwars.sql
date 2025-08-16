CREATE DATABASE IF NOT EXISTS starwars CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE starwars;

-- Tabela de logs
CREATE TABLE IF NOT EXISTS logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data_hora DATETIME NOT NULL,
    solicitacao VARCHAR(255) NOT NULL
);

-- Tabela de filmes em cache
CREATE TABLE IF NOT EXISTS filmes_cache (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    episodio INT UNIQUE NOT NULL,
    sinopse TEXT,
    data_lancamento DATE,
    diretor VARCHAR(255),
    produtores VARCHAR(255),
    personagens TEXT,
    ultima_atualizacao DATETIME
);