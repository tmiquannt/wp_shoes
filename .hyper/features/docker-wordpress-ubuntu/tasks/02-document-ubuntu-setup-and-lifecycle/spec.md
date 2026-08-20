# Task: 02-document-ubuntu-setup-and-lifecycle

## Feature: docker-wordpress-ubuntu

## Dependencies

- **1. add-docker-compose-runtime** (01-add-docker-compose-runtime)

## Plan Section

### 2. Document Ubuntu setup and lifecycle

**Depends on**: 1

**Files:**
- Modify: `README.md:1-7`

**What to do**:
- Add Ubuntu prerequisites for Docker Engine and Docker Compose plugin.
- Document copying `.env.example` to `.env`, editing credentials/port, and starting with `docker compose up -d`.
- Document opening `http://localhost:8080` (or the configured port), completing the WordPress installer, then activating WooCommerce, Pace Shoes, and Shoe Personalization.
- Document useful commands: logs, status, stop, restart, and full cleanup with volumes warning.
- Explain that the plugin creates tracking/recommendation tables when activated.

**Must NOT do**:
- Do not claim WooCommerce is automatically installed.
- Do not instruct users to delete volumes without an explicit data-loss warning.

**References**:
- `README.md:5-7` — activation order and plugin behavior.

**Verify**:
- [ ] README contains copy-pasteable commands for first startup and shutdown.
- [ ] Commands reference the actual compose filename and default port.
- [ ] Run `docker compose config` → no YAML/configuration errors.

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


## Completed Tasks

- 01-add-docker-compose-runtime: Đã thêm docker-compose.yml với WordPress + MySQL, healthcheck, named volumes và bind mount wp-content; thêm .env.example và ignore .env. Đã chạy docker compose --env-file .env.example config thành công. Chưa chạy docker compose up -d vì cần tải image và môi trường Docker thực tế.
