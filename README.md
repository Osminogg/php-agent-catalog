# Catalog Project

A lightweight PHP foundation for a small content website. This repository currently contains the local Docker environment, Composer configuration, development tool configuration, and a minimal front controller. Domain features are intentionally out of scope.

## Requirements

- Docker with Docker Compose
- Git

PHP and MySQL run in Docker containers; they do not need to be installed on the host machine.

## Getting Started

1. Copy the environment template and choose local database passwords:

   ```sh
   cp .env.example .env
   ```

2. Build and start the containers:

   ```sh
   docker compose up --build -d
   ```

3. Open `http://localhost:8080/health` (or replace `8080` with the port set by `APP_PORT`). The infrastructure health route returns `Application is running.`.

After the first startup, create the dedicated test database and user:

```sh
docker compose exec db sh /usr/local/bin/setup-test-database
```

Check container status and logs with:

```sh
docker compose ps
docker compose logs -f app db
```

Unhandled application exceptions are logged to the PHP container's standard error stream. In production, clients receive a generic HTTP 500 response.

Stop the containers with:

```sh
docker compose down
```

The MySQL data is kept in the `mysql_data` Docker volume when the containers are stopped.

## Environment Variables

The local `.env` file is loaded by Docker Compose and must not be committed. `.env.example` documents the variables used by the current Compose configuration:

| Variable | Purpose | Default |
| --- | --- | --- |
| `APP_PORT` | Host port for Apache | `8080` |
| `APP_ENV` | Application environment | `development` |
| `DB_DATABASE` | MySQL database name | `app` |
| `DB_USERNAME` | Application database user | `app` |
| `DB_PASSWORD` | Application database password | Set locally |
| `DB_ROOT_PASSWORD` | MySQL root password | Set locally |
| `DB_PORT` | Host port for MySQL | `3306` |
| `DB_TEST_DATABASE` | Dedicated test database name | `app_test` |
| `DB_TEST_USERNAME` | Test database user | `app_test` |
| `DB_TEST_PASSWORD` | Test database password | Set locally |

The application container reaches MySQL at host `db`, port `3306`. Tools on the host can use `localhost` and the configured `DB_PORT`.

## Database Migrations

Phinx is configured with separate `development` and `testing` environments. Check migration status or apply migrations with:

```sh
docker compose exec app vendor/bin/phinx status -e development
docker compose exec app vendor/bin/phinx migrate -e development
docker compose exec app vendor/bin/phinx status -e testing
docker compose exec app vendor/bin/phinx migrate -e testing
```

## Content Seed Data

Insert the sample categories, articles, and category links with:

```sh
docker compose exec app composer db:seed
```

The seed contains six categories and 33 articles, including a category with 15 active articles for pagination checks, multi-category relationships, varied views and dates, and inactive records. The command is repeatable and replaces only records created by this seed. Clear all rows from the development content tables with:

```sh
docker compose exec app composer db:clear
```

Both commands require `APP_ENV=development`; clearing refuses to run in testing or production. Seeded articles use `http://localhost:8080/placeholder.jpeg` as their absolute image URL.

The MySQL service includes an idempotent setup script for the dedicated test database and user. Run it again after changing the `DB_TEST_*` values in `.env`:

```sh
docker compose exec db sh /usr/local/bin/setup-test-database
```

## Composer and Development Commands

Composer is available inside the PHP container. Install locked dependencies with:

```sh
docker compose exec app composer install
```

Run the configured project commands with:

```sh
docker compose exec app composer test
docker compose exec app composer analyse
docker compose exec app composer cs-check
docker compose exec app composer cs-fix
```

The PHPUnit, PHPStan, and PHP-CS-Fixer configuration files are in the project root. Add or update tests as the corresponding infrastructure is implemented.

## Project Layout

- `public/` — the only Apache document root and the application entry point
- `src/` — application source, organized into core, controllers, services, repositories, DTOs, and exceptions
- `templates/` — view templates and reusable components
- `database/migrations/` — Phinx migrations
- `database/seeds/` — database seed files
- `tests/` — unit, integration, and functional tests
- `config/` — application configuration
- `docs/` — architecture and database documentation
- `tasks/` — pending, in-progress, review, and completed task notes
- `docker/php/` — PHP and Apache image definition

Only `public/` is exposed by Apache. Keep secrets and internal application files outside it.

## Documentation

- [Architecture](docs/architecture.md)
- [Database configuration and migrations](docs/database.md)

## Current Scope

The project includes the content database schema, development seed data, a homepage grouped by active category, category pages with active article sorting and pagination, and article detail pages with related articles and view counts. Smarty is configured for server-side rendering with automatic HTML escaping enabled by default. Template names are validated before loading. `App\Core\HtmlEscaper::escape()` is available for safe HTML output outside templates.
