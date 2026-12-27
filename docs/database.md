# Database Configuration

## Local MySQL Service

MySQL 8 runs as the `db` service in Docker Compose. Its data is stored in the `mysql_data` named volume and remains available after `docker compose down`.

The PHP container connects to MySQL using host `db` and internal port `3306`. The `DB_PORT` setting controls only the host port published by Docker for tools running outside the containers.

## Environment Variables

Copy `.env.example` to `.env` and set local passwords. The `.env` file is ignored by Git and must not contain production credentials in a development checkout.

| Variable | Description |
| --- | --- |
| `APP_ENV` | Application environment; use `development`, `testing`, or `production`. |
| `DB_HOST` | MySQL hostname for the PHP container; Compose sets this to `db`. |
| `DB_CONNECTION_PORT` | MySQL port inside the Compose network; Compose sets this to `3306`. |
| `DB_DATABASE` | Development database name. |
| `DB_USERNAME` | Development database user. |
| `DB_PASSWORD` | Development database password. |
| `DB_ROOT_PASSWORD` | Local MySQL root password used by the database service. |
| `DB_PORT` | Host port published for MySQL. |
| `DB_TEST_DATABASE` | Dedicated test database name. |
| `DB_TEST_USERNAME` | Test database user. |
| `DB_TEST_PASSWORD` | Test database password. |

`Environment::load()` loads `.env` when present. Container-provided environment values take precedence. `CompositionRoot` selects `DB_TEST_*` credentials when `APP_ENV=testing`; otherwise it selects the `DB_*` application credentials.

## PDO

`PdoConnectionFactory` creates a MySQL PDO connection using UTF-8 (`utf8mb4`). It enables exception mode, associative fetches, native prepared statements, and a five-second connection timeout. Use prepared statements for queries that contain values from outside the application.

## Phinx

Phinx configuration is in the root `phinx.php` file. Migration files belong in `database/migrations/`; seed files belong in `database/seeds/`. Phinx tracks applied migrations in the `phinxlog` table. There are currently no domain migrations or seeds.

Check or apply migrations in the development database:

```sh
docker compose exec app vendor/bin/phinx status -e development
docker compose exec app vendor/bin/phinx migrate -e development
```

Use the dedicated test database for test migrations:

```sh
docker compose exec app vendor/bin/phinx status -e testing
docker compose exec app vendor/bin/phinx migrate -e testing
```

## Test Database Setup

After the MySQL service starts for the first time, create the dedicated test database and user:

```sh
docker compose exec db sh /usr/local/bin/setup-test-database
```

The setup script is idempotent. Run it again after changing `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, or `DB_TEST_PASSWORD` in `.env`. The script only manages the configured test database and user; it does not create application tables.

Never run tests or migrations against a production database. Use `APP_ENV=testing` for test runs.
