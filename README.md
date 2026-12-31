# Supermix Material Request API

A Laravel 13 JSON API for user authentication and material purchase request management. It provides Sanctum bearer-token authentication and department-aware access to purchase requests.

## Features

- User registration, login, logout, and authenticated profile
- Email verification and password reset flows
- Sanctum personal access tokens
- Material purchase request listing, creation, detail, and updates
- Warehouse-only request creation and updates
- Department-based request visibility
- Requester lookup endpoint
- Interactive API documentation powered by Scramble
- Pest feature tests

## Requirements

- PHP 8.3 or newer
- Composer
- MySQL 8 or another Laravel-supported database
- Node.js and npm for the optional Vite assets
- Docker Compose for the containerized setup

## Local setup

```bash
git clone https://github.com/nicobbf/supermix-mr-backend.git
cd supermix-mr-backend
composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database, then update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`. The default database name is `laravel_backend_starter_kit`.

```bash
php artisan migrate
php artisan serve
```

The API is available at `http://localhost:8000/api`. Interactive API documentation is available at `http://localhost:8000/docs/api`.

To include the demo seed data:

```bash
php artisan db:seed
```

Mail uses Laravel's `log` driver by default. Verification and password-reset messages are written to `storage/logs/laravel.log`. Set `FRONTEND_URL` to the frontend origin for reset links.

## Docker setup

Copy `.env.example` to `.env` and keep `DB_HOST=mysql` for Compose. Set `DOCKER_CONTAINER_NAME`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`, then start the services:

```bash
cp .env.example .env
docker compose up --build -d
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

The API is available at `http://localhost:8001/api`, and the documentation is at `http://localhost:8001/docs/api`. Stop the services with `docker compose down`; add `-v` to remove the MySQL volume.

See [README.Docker.md](README.Docker.md) for the Docker-specific reference.

## API overview

All API routes are under `/api`.

### Authentication

| Method | Endpoint | Access |
| --- | --- | --- |
| `POST` | `/api/auth/register` | Public |
| `POST` | `/api/auth/login` | Public |
| `POST` | `/api/auth/logout` | Bearer token |
| `GET` | `/api/auth/me` | Bearer token |
| `POST` | `/api/auth/forgot-password` | Public |
| `POST` | `/api/auth/reset-password` | Public |
| `GET` | `/api/auth/email/verify/{id}/{hash}` | Signed URL |
| `POST` | `/api/auth/email/verification-notification` | Bearer token |

### Material purchase requests

| Method | Endpoint | Access |
| --- | --- | --- |
| `GET` | `/api/mr` | Bearer token |
| `POST` | `/api/mr` | Bearer token; Warehouse department |
| `GET` | `/api/mr/{mr}` | Bearer token |
| `PUT`/`PATCH` | `/api/mr/{mr}` | Bearer token; Warehouse department |
| `GET` | `/api/mr-requesters` | Public |

Protected endpoints require `Authorization: Bearer <token>`.

Warehouse users can view every request. Users in other departments see requests whose assigned requester belongs to the same department.

### Example: register

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H 'Accept: application/json' \
  -H 'Content-Type: application/json' \
  -d '{"name":"Jane Doe","email":"jane@example.com","password":"password","password_confirmation":"password"}'
```

Use the returned token as the bearer token:

```bash
curl http://localhost:8000/api/auth/me \
  -H 'Accept: application/json' \
  -H 'Authorization: Bearer YOUR_TOKEN'
```

### Example: create a material purchase request

Warehouse users can submit a JSON request:

```bash
curl -X POST http://localhost:8000/api/mr \
  -H 'Accept: application/json' \
  -H 'Authorization: Bearer YOUR_TOKEN' \
  -H 'Content-Type: application/json' \
  -d '{"number":"MR-1001","requester":1,"quantity":12,"unit":"pcs","description":"Replacement fasteners","status":"pending","remarks":"Order in sealed bags"}'
```

The request fields are `number`, `requester`, `quantity`, `unit`, `description`, optional `status`, optional `image`, and optional `remarks`. Valid statuses are `processing`, `pending`, `completed`, and `canceled`. An image may be uploaded as multipart form data and is limited to 10 MB.

## Configuration

- `FRONTEND_URL`: frontend origin used to generate password reset and email verification links.
- `TOKEN_EXPIRATION`: Sanctum token lifetime in minutes; defaults to `60`.
- `MAIL_*`: mail transport settings.
- `DB_*`: database connection settings.
- `DOCKER_CONTAINER_NAME`: container name prefix used by Docker Compose.
- `DB_HOST`: use `mysql` inside Docker Compose.

## Tests

```bash
php artisan test
```

## License

The repository declares the MIT license in `composer.json`.
