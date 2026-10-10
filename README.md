# Task Manager

![Last Commit](https://img.shields.io/github/last-commit/marcelbusato2407/task-manager)

A task management web application built with PHP and CodeIgniter 4, featuring CRUD operations and a REST API for external access.

## Key Features

- Create, edit, and delete tasks
- List all registered tasks
- Manage task statuses (Pending, In Progress, Completed)
- Form validation when creating and editing tasks
- CSRF protection for web forms
- SQL injection protection through CodeIgniter's Query Builder
- REST API for task management operations

## Usage

```bash
# Clone the repository
git clone YOUR_REPOSITORY_URL

# Navigate to the project directory
cd YOUR_PROJECT_DIRECTORY

# Install dependencies
composer install
```

Configure the `.env` file in the project root with your database connection settings:

```ini
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = task_manager
database.default.username = your_username
database.default.password = your_password
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Create the database if it does not already exist:

```sql
CREATE DATABASE task_manager;
```

Run the database migrations and start the development server:

```bash
php spark migrate
php spark serve
```

Open `http://localhost:8080/tasks` in your browser.

## Technologies

- PHP
- CodeIgniter 4
- MySQL
- Query Builder (Active Record)
- Bootstrap 5
