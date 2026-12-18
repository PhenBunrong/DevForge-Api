# DevForge API

DevForge is a Laravel 13 JSON API for user authentication and managing posts. It uses Laravel Sanctum for bearer tokens and Prettus repositories for post data access.

## Local setup

You need PHP 8.4 or later in the 8.x series, Composer 2, MySQL, Git, and Node.js 22.22.1 or later with npm. Enable `pdo_mysql` for the application and `pdo_sqlite` for the test suite.

1. Clone the repository and enter the project directory.

    ```sh
    git clone https://github.com/PhenBunrong/DevForge-Api.git
    cd DevForge-Api
    ```

2. Copy [`.env.example`](.env.example) to `.env` and create an empty local MySQL database. The example uses `dev_forge_db` on `127.0.0.1:3306`. Set `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` to match your local database.

3. Set `APP_URL` to the address you use for the API. For the local server below, use `http://127.0.0.1:8000`. For Laravel Herd, keep `http://devforge-api.test` if that is your site address. The example file defines `SESSION_DOMAIN` twice. Keep just `SESSION_DOMAIN=null` for the bearer-token examples below.

4. Run the setup script once on a fresh checkout.

    ```sh
    composer setup
    ```

    This installs PHP and Node dependencies, generates a new application key, runs migrations, and enables Husky. Check your database settings first because the script runs `migrate --force`.

5. Start the development server, or use your existing Herd site.

    ```sh
    php artisan serve
    ```

    Open [`/up`](http://127.0.0.1:8000/up) to check that the application is running.

To create a local demo user, run `php artisan db:seed`. [UserSeeder](database/seeders/UserSeeder.php) contains the credentials. Running it again resets that account's password. You can skip seeding if you register your own user below.

## Create your first post

Run these commands in Bash or Git Bash. Adjust `BASE_URL` if you use Herd. Send `Accept: application/json` on every request so the posts controller returns JSON.

### 1. Register a local user

```sh
BASE_URL=http://127.0.0.1:8000

curl -i "$BASE_URL/api/register" \
    -H 'Accept: application/json' \
    -H 'Content-Type: application/json' \
    -d '{"name":"Alex","email":"alex@example.com","password":"local-demo-2026","password_confirmation":"local-demo-2026"}'
```

Registration returns `204 No Content`. If this email is already registered, continue with login.

### 2. Get a bearer token

```sh
curl "$BASE_URL/api/login" \
    -H 'Accept: application/json' \
    -H 'Content-Type: application/json' \
    -d '{"email":"alex@example.com","password":"local-demo-2026"}'
```

The response contains `token`, `token_type`, and `user`. Copy the value of `token` into the next command in place of `<token>`.

### 3. Create and list posts

```sh
TOKEN='<token>'

curl "$BASE_URL/api/posts" \
    -H 'Accept: application/json' \
    -H "Authorization: Bearer $TOKEN" \
    -H 'Content-Type: application/json' \
    -d '{"title":"First post","slug":"first-post","content":"Hello from DevForge."}'

curl "$BASE_URL/api/posts" \
    -H 'Accept: application/json' \
    -H "Authorization: Bearer $TOKEN"
```

The create response includes the new post under `data`. Use `data.id` for `{post}` in the routes below. The [posts table](database/migrations/2026_11_28_154111_create_posts_table.php) requires `title`, a unique `slug`, and `content`. The `status` defaults to `draft` and also accepts `published`. Both `thumbnail` and `published_at` are optional.

## API routes

| Method     | Path                                   | Access                 | Action                                |
| ---------- | -------------------------------------- | ---------------------- | ------------------------------------- |
| POST       | `/api/register`                        | Guest                  | Create an account                     |
| POST       | `/api/login`                           | Guest                  | Issue a bearer token                  |
| POST       | `/api/forgot-password`                 | Guest                  | Request a password reset link         |
| POST       | `/api/reset-password`                  | Guest                  | Set a new password with a reset token |
| GET        | `/api/user`                            | Sanctum                | Get the current user                  |
| GET        | `/api/posts`                           | Sanctum                | List posts                            |
| POST       | `/api/posts`                           | Sanctum                | Create a post                         |
| GET        | `/api/posts/{post}`                    | Sanctum                | Get a post by ID                      |
| PUT, PATCH | `/api/posts/{post}`                    | Sanctum                | Update a post                         |
| DELETE     | `/api/posts/{post}`                    | Sanctum                | Delete a post                         |
| POST       | `/api/logout`                          | Session                | Revoke all of the user's API tokens   |
| POST       | `/api/email/verification-notification` | Session                | Request a verification email          |
| GET        | `/api/verify-email/{id}/{hash}`        | Session and signed URL | Verify an email address               |

[User and post routes](routes/api.php) use `auth:sanctum`. Logout and email verification in [the authentication routes](routes/auth.php) use the default `auth` middleware. With the default `web` guard, a bearer token alone returns `401` on logout.

For a browser client, set `FRONTEND_URL` to the exact frontend origin allowed by [CORS](config/cors.php). For cookie authentication, list frontend hosts with ports in `SANCTUM_STATEFUL_DOMAINS` without the URL scheme. The example mailer logs outgoing messages, so check `storage/logs` for local password reset links.

## Development

| Command                                | Purpose                                                                  |
| -------------------------------------- | ------------------------------------------------------------------------ |
| `php artisan route:list --path=api -v` | Inspect API routes and middleware                                        |
| `composer test`                        | Clear cached configuration and run the Pest suite using in-memory SQLite |
| `php vendor/bin/pint`                  | Format PHP across the project with the [Laravel preset](pint.json)       |
| `npm run lint-staged`                  | Run the pre-commit checks manually on staged files                       |
| `npm run prepare`                      | Enable Husky after a standalone `npm ci` or `npm install`                |

The [pre-commit hook](.husky/pre-commit) runs PHP syntax checks and Laravel Pint on staged PHP files, excluding Blade templates. Prettier formats supported staged files using [EditorConfig](.editorconfig). lint-staged adds formatting fixes to the commit and preserves unstaged edits.

The [commit message hook](.husky/commit-msg) uses Commitlint with Conventional Commits. For example, `feat(posts): add post filtering` and `fix(auth): handle expired tokens` are valid messages.

## License

[MIT](https://opensource.org/licenses/MIT)
