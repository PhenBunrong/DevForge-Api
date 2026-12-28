# DevForge API

A Laravel 13 API for user authentication and managing posts.

## Clone the project

```sh
git clone https://github.com/PhenBunrong/DevForge-Api.git
cd DevForge-Api
```

Choose [Docker Compose](#run-with-docker-compose) or [local installation](#install-without-docker) for development.

## Run with Docker Compose

Start Docker Desktop or Docker Engine with the Compose plugin. Run the following command from the project folder.

```sh
docker compose up -d --build --wait
```

Open [the API root](http://localhost:8000/) to see the Laravel version. The [health check](http://localhost:8000/up) should return `200 OK`. Use `http://localhost:8000/api` as the API base URL.

The [Compose configuration](compose.yaml) starts MySQL 8.4, the PHP 8.4 app, and a Laravel queue worker. The app creates `.env` from [`.env.example`](.env.example) if needed, generates a key when `APP_KEY` is blank, installs dependencies from `composer.lock`, and runs pending migrations. The worker starts once the app is healthy.

### Docker commands

| Command                                                     | Purpose                                                                 |
| ----------------------------------------------------------- | ----------------------------------------------------------------------- |
| `docker compose ps`                                         | Check service status.                                                   |
| `docker compose logs -f app queue`                          | Follow startup and worker logs.                                         |
| `docker compose exec app php artisan route:list --path=api` | List API endpoints.                                                     |
| `docker compose exec app composer test`                     | Run Pest with in-memory SQLite.                                         |
| `docker compose exec app composer install`                  | Sync dependencies after pulling changes to `composer.lock`.             |
| `docker compose restart queue`                              | Reload worker code after editing jobs.                                  |
| `docker compose down`                                       | Stop and remove containers while keeping the database and dependencies. |

### Ports and database access

If port 8000 is busy, set `APP_PORT=8080` in `.env` and rerun the startup command. The API will then be available at `http://localhost:8080/api`.

Keep `DB_CONNECTION=mysql` and `DB_DATABASE=dev_forge_db` in `.env` for the default setup. Compose supplies the database host and credentials inside the containers. MySQL is only accessible on the Compose network. Use the following command to open a MySQL prompt.

```sh
docker compose exec mysql mysql -u devforge -p dev_forge_db
```

The default development password is `devforge`. To customize it, set `DOCKER_DB_PASSWORD` before the first startup. Changing this value later does not update the password stored in an existing MySQL volume.

**Avoid `docker compose down -v` unless you want to reset all project data.** It deletes the local MySQL database, installed PHP dependencies, and bootstrap cache.

## Install without Docker

You need Git, PHP 8.4 or 8.5 with `pdo_mysql`, Composer 2, MySQL, Node.js 22.22.1 or newer, and npm.

### 1. Create the database

Start MySQL and run the following in your MySQL client.

```sql
CREATE DATABASE dev_forge_db;
```

### 2. Configure the environment

Copy [`.env.example`](.env.example) to `.env` in the project folder.

- **PowerShell** — `Copy-Item .env.example .env`
- **macOS, Linux, or Git Bash** — `cp .env.example .env`

Update these values in `.env` using your local MySQL credentials. Keep only one `SESSION_DOMAIN` entry.

```dotenv
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dev_forge_db
DB_USERNAME=your_mysql_username
DB_PASSWORD=your_mysql_password
SESSION_DOMAIN=null
```

### 3. Install the project

```sh
composer setup
```

Run this once on a fresh checkout. It installs PHP and Node dependencies, generates the application key, runs database migrations, and enables Git hooks.

### 4. Run the API

With MySQL running, start the server from the project folder.

```sh
php artisan serve
```

Open [the health check](http://127.0.0.1:8000/up). A `200 OK` response confirms Laravel is running.

The API base URL is `http://127.0.0.1:8000/api`. Run `php artisan route:list --path=api` in a second terminal to see the available endpoints.

## Local installation troubleshooting

| Problem                            | What to check                                                                                                                               |
| ---------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------- |
| MySQL connection refused           | Start MySQL and check `DB_HOST` and `DB_PORT`.                                                                                              |
| Unknown database or access denied  | Check the database name, username, and password in `.env`. After correcting them, run `php artisan config:clear` and `php artisan migrate`. |
| Setup stopped during migration     | After migration succeeds, finish setup with `npm install` followed by `npm run prepare`.                                                    |
| `401 Unauthenticated` on posts     | Sign in again and select **Bearer Token** on the posts request.                                                                             |
| HTML or a redirect instead of JSON | Add `Accept: application/json` to the request headers.                                                                                      |

## Local developer commands

With Docker, prefix PHP and Composer commands with `docker compose exec app`. Docker keeps `vendor` in a separate volume. To use the Git hooks on the host, install PHP, Composer, Node.js, and npm locally, then run `composer install`, `npm install`, and `npm run prepare` on the host.

| Command                                | When to use it                                                                                                     |
| -------------------------------------- | ------------------------------------------------------------------------------------------------------------------ |
| `php artisan db:seed`                  | Create or reset the local demo account defined in [UserSeeder](database/seeders/UserSeeder.php). This is optional. |
| `php artisan route:list --path=api -v` | Check API paths and middleware.                                                                                    |
| `composer test`                        | Run the Pest tests. Enable `pdo_sqlite` for the in-memory test database.                                           |
| `php vendor/bin/pint`                  | Format PHP files across the project.                                                                               |
| `npm run lint-staged`                  | Run the pre-commit checks on staged files.                                                                         |
| `npm run prepare`                      | Enable Husky after installing npm dependencies separately.                                                         |

Before a commit, Husky runs PHP syntax checks and Laravel Pint on staged PHP files except Blade templates. Prettier formats supported staged files. Commitlint checks that messages follow Conventional Commits, such as `feat(posts): add post filtering`.
