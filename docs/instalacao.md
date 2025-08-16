# Projeto Star Wars API

## Instruções de Instalação

Siga os passos abaixo para rodar o projeto Star Wars:

Requisitos

PHP >= 7.4

MySQL

XAMPP ou similar

Navegador moderno

Passos

Clone o projeto para o diretório do XAMPP:

git clone <URL_DO_REPOSITORIO> C:\xampp\htdocs\projeto_starwars

Crie o banco de dados MySQL:

CREATE DATABASE starwars CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

Crie as tabelas:

-- Tabela de logs
CREATE TABLE logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data_hora DATETIME NOT NULL,
    solicitacao VARCHAR(255) NOT NULL
);

-- Tabela de filmes em cache
CREATE TABLE filmes_cache (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255),
    episodio INT UNIQUE,
    sinopse TEXT,
    data_lancamento DATE,
    diretor VARCHAR(255),
    produtores VARCHAR(255),
    personagens TEXT,
    ultima_atualizacao DATETIME
);

Configure a conexão com o banco em app/Core/db.php:

$host = "127.0.0.1";
$db   = 'starwars';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

Abra o XAMPP e inicie Apache e MySQL.

Acesse o projeto no navegador:

http://localhost/projeto_starwars/public/index.html

Documentação da API

Listar filmes

GET public/api/filmes.php

Retorna todos os filmes do cache, ordenados pela idade (menor para maior).

Exemplo de resposta:

[
  {
    "id": 1,
    "titulo": "A New Hope",
    "episodio": 4,
    "sinopse": "...",
    "data_lancamento": "1977-05-25",
    "diretor": "George Lucas",
    "produtores": "Gary Kurtz, Rick McCallum",
    "personagens": "Luke Skywalker, C-3PO, R2-D2, Darth Vader, Leia Organa",
    "ultima_atualizacao": "2025-08-16 20:00:00",
    "age": 48
  }
]

Detalhes de um filme

GET public/api/detalhes.php?id={episodio}

Parâmetros:

id (obrigatório): número do episódio do filme.

Exemplo de resposta:

{
  "id": 1,
  "titulo": "A New Hope",
  "episodio": 4,
  "sinopse": "...",
  "data_lancamento": "1977-05-25",
  "diretor": "George Lucas",
  "produtores": "Gary Kurtz, Rick McCallum",
  "personagens": ["Luke Skywalker", "C-3PO", "R2-D2", "Darth Vader", "Leia Organa"],
  "ultima_atualizacao": "2025-08-16 20:00:00",
  "idade": 48
}

Melhorias Aplicadas

Refatoração para padrão MVC:

Controllers (FilmeController.php) controlam a lógica.

Core (Funcoes.php, db.php) contém funções e conexão.

Public (index.html, detalhes.html) contém front-end e endpoints.

Implementação de cache:

Filmes armazenados no banco filmes_cache para reduzir chamadas à SWAPI.

Ordenação de filmes por idade:

Exibidos do mais novo para o mais antigo.

Barra de pesquisa no front-end:

Pesquisa em tempo real pelo título do filme.

Logs de acesso e erros:

Tabela logs registra interações com a API e falhas.

AJAX front-end:

index.html e detalhes.html consomem endpoints JSON do back-end.

Suporte a múltiplos personagens:

Apenas os 5 primeiros personagens são exibidos para performance.

