# DevForge API

A Laravel 13 API for user authentication and managing posts.

## Requirements

- PHP 8.4 or 8.5 with `pdo_mysql` and Composer 2
- MySQL
- Node.js 22.22.1 or newer with npm
- Git

## First-time setup

### 1. Clone the project

```sh
git clone https://github.com/PhenBunrong/DevForge-Api.git
cd DevForge-Api
```

### 2. Create the database

Start MySQL and run the following in your MySQL client.

```sql
CREATE DATABASE dev_forge_db;
```

### 3. Configure the environment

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

### 4. Install the project

```sh
composer setup
```

Run this once on a fresh checkout. It installs PHP and Node dependencies, generates the application key, runs database migrations, and enables Git hooks.

## Run the API

With MySQL running, start the server from the project folder.

```sh
php artisan serve
```

Open [the health check](http://127.0.0.1:8000/up). A `200 OK` response confirms Laravel is running.

The API base URL is `http://127.0.0.1:8000/api`. Run `php artisan route:list --path=api` in a second terminal to see the available endpoints.

## Troubleshooting

| Problem                            | What to check                                                                                                                               |
| ---------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------- |
| MySQL connection refused           | Start MySQL and check `DB_HOST` and `DB_PORT`.                                                                                              |
| Unknown database or access denied  | Check the database name, username, and password in `.env`. After correcting them, run `php artisan config:clear` and `php artisan migrate`. |
| Setup stopped during migration     | After migration succeeds, finish setup with `npm install` followed by `npm run prepare`.                                                    |
| `401 Unauthenticated` on posts     | Sign in again and select **Bearer Token** on the posts request.                                                                             |
| HTML or a redirect instead of JSON | Add `Accept: application/json` to the request headers.                                                                                      |

## Developer commands

| Command                                | When to use it                                                                                                     |
| -------------------------------------- | ------------------------------------------------------------------------------------------------------------------ |
| `php artisan db:seed`                  | Create or reset the local demo account defined in [UserSeeder](database/seeders/UserSeeder.php). This is optional. |
| `php artisan route:list --path=api -v` | Check API paths and middleware.                                                                                    |
| `composer test`                        | Run the Pest tests. Enable `pdo_sqlite` for the in-memory test database.                                           |
| `php vendor/bin/pint`                  | Format PHP files across the project.                                                                               |
| `npm run lint-staged`                  | Run the pre-commit checks on staged files.                                                                         |
| `npm run prepare`                      | Enable Husky after installing npm dependencies separately.                                                         |

Before a commit, Husky runs PHP syntax checks and Laravel Pint on staged PHP files except Blade templates. Prettier formats supported staged files. Commitlint checks that messages follow Conventional Commits, such as `feat(posts): add post filtering`.
