# Documentação de Uso da API - Projeto Star Wars

## Visão Geral

Esta API fornece acesso aos filmes de Star Wars armazenados em cache no banco de dados filmes_cache.Ela utiliza cache local para reduzir chamadas à SWAPI e permite consultar detalhes dos filmes e listar todos os filmes disponíveis.

Endpoints

1. Listar Filmes

URL:

GET /public/api/FilmeController.php

Descrição:Retorna todos os filmes armazenados em cache, ordenados pela idade (do mais jovem para o mais velho).

Parâmetros:Nenhum.

Exemplo de Resposta:

[
  {
    "id": 1,
    "titulo": "A New Hope",
    "episodio": 4,
    "sinopse": "Luke Skywalker joins the Rebel Alliance...",
    "data_lancamento": "1977-05-25",
    "diretor": "George Lucas",
    "produtores": "Gary Kurtz, Rick McCallum",
    "personagens": "Luke Skywalker, C-3PO, R2-D2, Darth Vader, Leia Organa",
    "ultima_atualizacao": "2025-08-16 20:00:00",
    "age": 48
  },
  {
    "id": 2,
    "titulo": "The Empire Strikes Back",
    "episodio": 5,
    "sinopse": "...",
    "data_lancamento": "1980-05-21",
    "diretor": "Irvin Kershner",
    "produtores": "Gary Kurtz, Rick McCallum",
    "personagens": "Luke Skywalker, Han Solo, Leia Organa, C-3PO, R2-D2",
    "ultima_atualizacao": "2025-08-16 20:00:00",
    "age": 45
  }
]

2. Consultar Detalhes de um Filme

URL:

GET /public/api/detalhes.php?id={episodio}

Descrição:Retorna os detalhes de um filme específico pelo número do episódio.

Parâmetros:

Parâmetro

Tipo

Obrigatório

Descrição

id

int

Sim

Número do episódio do filme (campo episodio)

Exemplo de Requisição:

GET /public/api/detalhes.php?id=4

Exemplo de Resposta:

{
  "id": 1,
  "titulo": "A New Hope",
  "episodio": 4,
  "sinopse": "Luke Skywalker joins the Rebel Alliance...",
  "data_lancamento": "1977-05-25",
  "diretor": "George Lucas",
  "produtores": "Gary Kurtz, Rick McCallum",
  "personagens": ["Luke Skywalker", "C-3PO", "R2-D2", "Darth Vader", "Leia Organa"],
  "ultima_atualizacao": "2025-08-16 20:00:00",
  "idade": 48
}

Exemplo de Erro (ID não informado):

{
  "error": "ID do filme não informado"
}

Exemplo de Erro (Filme não encontrado):

{
  "error": "Filme não encontrado"
}

Logs

Todas as interações com a API são registradas na tabela logs.Campos registrados:

data_hora - Data e hora da ação

solicitacao - Descrição do acesso ou erro

Observações

Apenas os 5 primeiros personagens são retornados para performance.

A idade dos filmes é calculada automaticamente com base na data de lançamento.

A lista de filmes é sempre ordenada do mais jovem para o mais velho.

