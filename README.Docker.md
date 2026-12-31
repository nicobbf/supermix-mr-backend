# Docker setup

The Compose configuration runs the Laravel API with Apache and MySQL 8.

| Service | Image/build | Host port |
| --- | --- | --- |
| `app` | Repository `Dockerfile`, PHP 8.4 with Apache | `8001` |
| `mysql` | `mysql:8.0` | Not published |

## Start locally

Create the environment file and set the Docker variables:

```bash
cp .env.example .env
```

Use these database settings in `.env`:

```dotenv
DOCKER_CONTAINER_NAME=laravel-api-app
DB_HOST=mysql
DB_DATABASE=laravel_backend_starter_kit
DB_USERNAME=root
DB_PASSWORD=secret
```

Build and start the containers:

```bash
docker compose up --build -d
```

Generate the application key and run migrations:

```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

The API is available at `http://localhost:8001/api`, and Scramble's interactive documentation is at `http://localhost:8001/docs/api`.

## Common commands

```bash
# View service status
docker compose ps

# Follow application logs
docker compose logs -f app

# Run Artisan commands
docker compose exec app php artisan route:list

# Run the test suite
docker compose exec app php artisan test

# Open a shell in the application container
docker compose exec app bash
```

## Seed data

To load the configured database seeders:

```bash
docker compose exec app php artisan db:seed
```

## Stop and reset

```bash
# Stop containers while keeping the MySQL volume
docker compose down

# Stop containers and delete the MySQL volume
docker compose down -v
```

## Persistence and volumes

- The repository is mounted at `/var/www/html`, so source changes are reflected immediately.
- `.env` is mounted into the application container.
- MySQL data is stored in the `mysql_data` named volume.

## Production notes

The Compose file is designed for local development. Before deploying, provide production environment secrets, persistent database and uploaded-file storage, an appropriate `APP_URL`, `APP_ENV=production`, and `APP_DEBUG=false`. A production image should also use a supported web-server or PHP-FPM setup and avoid mounting source code directly into the container.
