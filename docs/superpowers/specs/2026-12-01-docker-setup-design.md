# Docker Setup for My-Portfolio-Laravel Design Document

## 1. Intent & Purpose
Provide a fully containerized local development and production-ready environment for the Laravel 10 Portfolio web application using Docker and Docker Compose. This allows running the application (PHP 8.2, Nginx, MySQL 8.0, phpMyAdmin) without requiring PHP or MySQL to be installed directly on the host machine.

## 2. Goals & Non-Goals
### Goals
- Containerize PHP 8.2 FPM with all required Laravel extensions (`pdo_mysql`, `mbstring`, `exif`, `pcntl`, `bcmath`, `gd`, `zip`).
- Configure Composer inside the PHP container so dependencies and artisan commands can be executed via Docker.
- Serve the application via Nginx on port `8080` (mapping to container port `80`).
- Provide MySQL 8.0 on port `3306` with persistent volume storage for database tables (`projects`, `skills`, `personal_information`, `education`, `messages`).
- Provide phpMyAdmin on port `8081` for visual database inspection and query execution.
- Support file uploads up to 25MB (for resumes and profile images).
- Automate configuration with standard `.env` values matching the Docker container services.

### Non-Goals
- Multi-node Kubernetes clustering (unnecessary for personal portfolio).
- Production SSL certificate generation (local dev uses standard HTTP).

## 3. Architecture & Service Breakdown
- **`app` Service:** Custom `docker/php/Dockerfile` based on `php:8.2-fpm` with Composer, custom `php.ini` upload limits, mounted application code.
- **`web` Service:** `nginx:alpine` with `docker/nginx/default.conf` acting as fastcgi reverse proxy to `app:9000`.
- **`db` Service:** `mysql:8.0` with volume `dbdata` mounted to `/var/lib/mysql`.
- **`phpmyadmin` Service:** `phpmyadmin/phpmyadmin` connected to `db:3306`.
- **Network:** Bridge network `portfolio-network`.

## 4. Key Configurations
- Web URL: `http://localhost:8080`
- phpMyAdmin URL: `http://localhost:8081`
- Database credentials:
  - Database: `portfolio`
  - User: `portfolio_user`
  - Password: `portfolio_secret`
  - Root Password: `root_secret`
