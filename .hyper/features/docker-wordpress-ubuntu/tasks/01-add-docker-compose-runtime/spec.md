# Task: 01-add-docker-compose-runtime

## Feature: docker-wordpress-ubuntu

## Dependencies

_None_

## Plan Section

### 1. Add Docker Compose runtime

**Depends on**: none

**Files:**
- Create: `docker-compose.yml`
- Create: `.env.example`
- Modify: `.gitignore`

**What to do**:
- Define a `wordpress` service using the official `wordpress:latest` image.
- Define a `db` service using the official `mysql:8.0` image with the required WordPress-compatible environment variables.
- Add a health check for MySQL and make WordPress depend on the database health state.
- Publish WordPress on `${WORDPRESS_PORT:-8080}:80`.
- Persist database and WordPress core/uploads with named volumes.
- Bind mount `./wp-content:/var/www/html/wp-content` so the repository theme/plugin changes are immediately available.
- Put credentials and port in `.env.example`; do not commit a real `.env`.
- Ignore `.env` and local Docker volume/config artifacts if needed.

**Must NOT do**:
- Do not hardcode production credentials.
- Do not expose MySQL to the host unless required.
- Do not modify PHP source files.

**References**:
- `README.md:3-7` — existing local-install assumptions to replace/augment with Docker instructions.
- `wp-content/` — source tree to mount into WordPress.

**Verify**:
- [ ] Run `docker compose config` with `.env.example` copied to `.env` → valid normalized configuration.
- [ ] Run `docker compose up -d` → both services become running/healthy.
- [ ] Run `docker compose ps` → WordPress and MySQL services listed as running.

## Task Type

modification

## Context

## discovery

## Discovery

**Q: Docker approach?**
A: User selected option 1: minimal Docker Compose with WordPress + MySQL, without phpMyAdmin.

**Research:**
- Repository contains WordPress source only: `wp-content/themes/pace-shoes` and `wp-content/plugins/shoe-personalization`.
- `README.md` currently assumes copying into an existing local WordPress install.
- No existing Docker Compose, Dockerfile, `wp-config.php`, or package scripts found.
- Docker setup should use official WordPress/MySQL images, persistent named volumes, and mount the repository's `wp-content` into the WordPress container.

