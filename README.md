# Sistema de Gestão de Produtos - API REST em Laravel

Sistema web e API RESTful desenvolvidos com **Laravel** para gerenciamento de cadastro de produtos, contendo listagem, busca avançada combinada com filtros (por nome, faixas de preço e estoque), edição, exclusão e testes automatizados com PHPUnit.

---

## Funcionalidades

- **CRUD Completo de Produtos:**
  - Cadastrar produtos com validação de campos (nome, descrição, preço, quantidade de estoque).
  - Listar todos os produtos cadastrados.
  - Buscar produto por termo (ID ou Nome).
  - Atualizar informações de um produto existente.
  - Excluir produto por ID.
- **Busca e Filtragem Avançada Dinâmica:**
  - Filtro por nome do produto (busca parcial via `LIKE`).
  - Filtro por preço mínimo e preço máximo.
  - Filtro por estoque mínimo disponível.
- **Testes Automatizados (PHPUnit):**
  - Cobertura dos fluxos vitais de criação, listagem e busca por filtros via endpoints HTTP.
- **Integração com Insomnia:**
  - Suporte total para importação de collections JSON com ambientes configurados.

---

## 🛠️ Tecnologias Utilizadas

- **Backend:** PHP 8.x / Laravel 11.x (ou equivalente)
- **Banco de Dados:** MySQL / PostgreSQL / SQLite
- **Frontend/AJAX:** JavaScript (jQuery / Fetch API)
- **Testes Automatizados:** PHPUnit / Pest PHP
- **Documentação de API:** Insomnia REST Client

---

## 📋 Pró-requisitos

Antes de iniciar, você precisará ter instalado em sua máquina:
- [PHP](https://www.php.net/) (>= 8.2)
- [Composer](https://getcomposer.org/)
- Servidor de Banco de Dados (MySQL / MariaDB/ SQLite)
- [Insomnia](https://insomnia.rest/) *(Opcional, para testes de API)*

---


## Instale as dependências do Composer:
Bash
    composer install


## Configure as Variáveis de Ambiente:
*Copie o arquivo .env.example para .env:

Bash
    cp .env.example .env


## Abra o arquivo .env e ajuste as credenciais do seu banco de dados:

    Snippet de código
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=nome_do_seu_banco
    DB_USERNAME=seu_usuario
    DB_PASSWORD=sua_senha
    Gere a Chave da Aplicação:

Bash
    php artisan key:generate


## Execute as Migrations do Banco de Dados:
Bash
    php artisan migrate


## Inicie o Servidor de Desenvolvimento:
Bash
    php artisan serve

*A aplicação estará rodando no endereço: http://127.0.0.1:8000