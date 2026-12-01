# Docker Setup Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Create a multi-container Docker environment (PHP 8.2 FPM, Nginx, MySQL 8.0, phpMyAdmin) to run the Laravel portfolio application seamlessly.

**Architecture:** A Docker Compose stack defining four interconnected services (`app`, `web`, `db`, `phpmyadmin`) communicating over a dedicated bridge network, with code mounted to `/var/www/html` and persistent database volume.

**Tech Stack:** Docker, Docker Compose, PHP 8.2 FPM, Nginx Alpine, MySQL 8.0, phpMyAdmin, Laravel 10.

**Spec:** `docs/superpowers/specs/2026-12-01-docker-setup-design.md`

## Global Constraints
- PHP Version: 8.2 FPM with extensions `pdo_mysql`, `mbstring`, `exif`, `pcntl`, `bcmath`, `gd`, `zip`.
- HTTP Port: 8080 (to avoid conflict with local port 80).
- phpMyAdmin Port: 8081.
- Upload limits: 25MB max body size in Nginx and PHP.
- Do not overwrite existing code files; only add Docker configuration and environment setup.

## Review Focus
1. PHP-FPM fastcgi routing passes static files and redirects index requests to `index.php`.
2. File permissions for `storage/` and `bootstrap/cache` inside container.
3. Database connection from Laravel matches the Docker service hostname `db`.
4. Upload limits in `php.ini` allow PDF/image uploads up to 10MB+.
5. Compose volumes persist MySQL data across container restarts.

---

### Task 1: Create Dockerfile, PHP configuration, and .dockerignore

**Files:**
- Create: `docker/php/Dockerfile`
- Create: `docker/php/local.ini`
- Create: `.dockerignore`

- [ ] **Step 1: Create `.dockerignore` to exclude node_modules, vendor, and git**
- [ ] **Step 2: Create `docker/php/local.ini` with custom upload limits**
- [ ] **Step 3: Create `docker/php/Dockerfile` based on `php:8.2-fpm` with all necessary extensions and Composer**

---

### Task 2: Create Nginx Configuration

**Files:**
- Create: `docker/nginx/default.conf`

- [ ] **Step 1: Write `docker/nginx/default.conf` configured for Laravel `public/` directory and fastcgi pass to `app:9000`**

---

### Task 3: Create docker-compose.yml and .env

**Files:**
- Create: `docker-compose.yml`
- Create: `.env` (derived from `.env.example`)

- [ ] **Step 1: Create `docker-compose.yml` defining `app`, `web`, `db`, and `phpmyadmin` services with network and volumes**
- [ ] **Step 2: Create `.env` file configured with `DB_HOST=db`, `DB_PORT=3306`, `DB_DATABASE=portfolio`, `DB_USERNAME=portfolio_user`, `DB_PASSWORD=portfolio_secret`, and `APP_URL=http://localhost:8080`**

---

### Task 4: Provide startup and validation documentation & instructions

**Files:**
- Create: `DOCKER_GUIDE.md`

- [ ] **Step 1: Create `DOCKER_GUIDE.md` with step-by-step commands for starting containers, running migrations, generating app key, and troubleshooting Docker Desktop on Windows**
