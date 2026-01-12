# Sistema de Cadastro de Usuários

## Descrição do Projeto

Este projeto consiste em um sistema de cadastro de usuários com operações de CRUD
(Create, Read, Update e Delete), utilizando uma API REST desenvolvida em NestJS,
conectada a um banco de dados SQL. 

A interface de visualização e interação com os dados
é feita em PHP, que consome a API para exibir e manipular os registros de usuários.

## Funcionalidades

- Cadastro de usuários
- Listagem de usuários
- Visualização de usuário individual
- Atualização de dados do usuário
- Exclusão de usuários
- Comunicação entre PHP e API via HTTP
- Comunicação entre API e Banco de dados

## Tecnologias Utilizadas

- NestJS – Framework para criação da API
- TypeORM – ORM para comunicação com o banco de dados
- MySQL – Banco de dados relacional SQL
- PHP – Interface de exibição e consumo da API
- HTML – Estrutura das páginas
- Postman – Testes dos endpoints da API

## Como Executar o Projeto

1. Inicie o banco de dados MySQL
2. Inicie a API: npm run start:dev
3. Coloque os arquivos PHP no `htdocs` (XAMPP) ou `www` (WAMP)
4. Acesse no navegador: http://localhost/projeto-crud/crud-php/index.php





