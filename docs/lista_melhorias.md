# Lista das Melhorias Aplicadas

Este documento descreve as melhorias implementadas no projeto **Star Wars API** em relação à versão inicial.

## 1. Estrutura MVC

- Separação do código em **Models, Views e Controllers**.
- `Core/` contém funções e a conexão com o banco (`Funcoes.php`, `db.php`).
- `Controllers/` gerencia a lógica de negócios (`FilmeController.php`, `DetalhesController.php`).
- `Public/` contém o front-end e endpoints (`index.html`, `detalhes.html`, `api/`).

## 2. Cache de Filmes

- Implementação de cache no banco (`filmes_cache`) para reduzir chamadas externas à SWAPI.
- Atualização automática do cache a cada acesso ou conforme necessidade.
- Armazenamento de personagens e dados detalhados do filme.

## 3. Ordenação de Filmes

- Filmes retornados do cache são ordenados por **idade**, do menor para o maior.
- Cálculo da idade baseado na data de lançamento.

## 4. Barra de Pesquisa

- Front-end possui barra de pesquisa centralizada.
- Pesquisa em tempo real pelo título do filme.
- Filtragem instantânea sem necessidade de recarregar a página.

## 5. Logs de Acesso e Erros

- Todas as ações relevantes e erros são registrados na tabela `logs`.
- Permite auditoria de acesso, sucesso e falhas no uso da API.

## 6. Consumo de API via AJAX

- Front-end (`index.html` e `detalhes.html`) consome os endpoints JSON do back-end.
- Uso de jQuery para requisições assíncronas.
- Tratamento de erros e mensagens amigáveis ao usuário.

## 7. Otimização de Personagens

- Apenas os **5 primeiros personagens** são exibidos em cada filme para performance.
- Personagens armazenados como lista separada por vírgula no cache e convertidos para array no front-end.

## 8. Suporte a Detalhes do Filme

- Endpoint específico para detalhes (`detalhes.php`) que retorna:
  - Informações completas do filme
  - Personagens
  - Idade do filme
  - Última atualização do cache

## 9. Segurança e Boas Práticas

- Uso de **PDO** para proteger contra SQL Injection.
- Tratamento de erros com logs e mensagens amigáveis.
- Código organizado e modularizado para facilitar manutenção futura.

## 10. Documentação e Instalação

- Arquivos `.md` criados:
  - **instalacao.md**
  - **documentacao_api.md**
  - **lista_melhorias.md**
- Facilita o entendimento, instalação e uso da API.