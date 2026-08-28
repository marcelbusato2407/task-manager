# Task Manager

Sistema de gerenciamento de tarefas desenvolvido em PHP com CodeIgniter 4. Permite criar, listar, editar e excluir tarefas, além de disponibilizar uma API REST para consumo externo.

Projeto desenvolvido como teste técnico de desenvolvimento CodeIgniter.

## Tecnologias

- PHP 8.5.9
- CodeIgniter 4.7.4
- MySQL
- Query Builder (Active Record) do CodeIgniter
- Bootstrap 5

## Funcionalidades

- Cadastro de tarefas com título, descrição e status (pendente, em andamento, concluída)
- Listagem de todas as tarefas cadastradas
- Edição de tarefas existentes
- Exclusão de tarefas
- Validação de formulário no cadastro e na edição
- Proteção contra CSRF nos formulários
- Proteção contra SQL Injection via Query Builder
- API REST para as mesmas operações (bônus)

## Requisitos

- PHP >= 8.2
- Composer
- MySQL (ou outro banco compatível)

## Instalação

1. Clone o repositório e acesse a pasta do projeto.

2. Instale as dependências:

   ```bash
   composer install
   ```

3. Configure o arquivo .env na raiz do projeto com os dados de conexão do banco:

   ```
   CI_ENVIRONMENT = development

   database.default.hostname = localhost
   database.default.database = task_manager
   database.default.username = seu_usuario
   database.default.password = sua_senha
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

4. Crie o banco de dados, caso ainda não exista:

   ```sql
   CREATE DATABASE task_manager;
   ```

5. Execute as migrations para criar a tabela `tasks`:

   ```bash
   php spark migrate
   ```

6. Inicie o servidor de desenvolvimento:

   ```bash
   php spark serve
   ```

7. Acesse `http://localhost:8080/tasks` no navegador.

## Estrutura do projeto

```
app/Controllers/TaskController.php       Controller das telas de tarefas (listar, criar, editar, excluir)
app/Controllers/Api/TaskController.php   Controller da API REST
app/Models/TaskModel.php                 Model da tabela tasks, com as regras de validação
app/Views/tasks/                         Views index.php, create.php e edit.php
app/Database/Migrations/                 Migration de criação da tabela tasks
app/Config/Routes.php                    Definição das rotas da aplicação
```

## Rotas

| Método | URI                 | Ação                        |
|--------|---------------------|------------------------------|
| GET    | /tasks              | Lista todas as tarefas       |
| GET    | /tasks/create        | Formulário de criação        |
| POST   | /tasks              | Salva uma nova tarefa        |
| GET    | /tasks/edit/{id}     | Formulário de edição         |
| POST   | /tasks/update/{id}   | Atualiza uma tarefa          |
| POST   | /tasks/delete/{id}   | Exclui uma tarefa            |

### API REST

| Método | URI              | Ação                          |
|--------|------------------|--------------------------------|
| GET    | /api/tasks       | Lista todas as tarefas (JSON)  |
| GET    | /api/tasks/{id}  | Retorna uma tarefa             |
| POST   | /api/tasks       | Cria uma tarefa                |
| PUT    | /api/tasks/{id}  | Atualiza uma tarefa            |
| DELETE | /api/tasks/{id}  | Exclui uma tarefa              |

## Validação

Regras aplicadas no cadastro e na edição de tarefas (app/Models/TaskModel.php):

- title: obrigatório
- description: obrigatório
- status: obrigatório, restrito aos valores pendente, em andamento ou concluída

## Segurança

- **CSRF**: os formulários de criação e edição incluem o token CSRF (csrf_field()), validado pelo filtro csrf do CodeIgniter em todas as rotas da interface web.
- **SQL Injection**: todo acesso ao banco de dados é feito através do Query Builder do CodeIgniter, sem concatenação de SQL.
