# Docker WordPress Ubuntu

## Discovery

### Original Request
- "viet them docker de tao chay tren ubuntu"

### Interview Summary
- User selected the minimal Docker Compose option: WordPress + MySQL, no phpMyAdmin.
- The setup should be suitable for Ubuntu and preserve data using named Docker volumes.

### Research Findings
- `README.md:3-7`: project is WordPress + WooCommerce source and currently assumes an existing local WordPress installation.
- `wp-content/themes/pace-shoes/`: custom Pace Shoes theme.
- `wp-content/plugins/shoe-personalization/`: custom personalization plugin.
- No existing `docker-compose.yml`, Dockerfile, `wp-config.php`, or runtime scripts found.

---

## Non-Goals (What we're NOT building)
- No custom WordPress Docker image.
- No phpMyAdmin service.
- No automatic WooCommerce installation/activation beyond documenting the admin step.
- No production HTTPS, reverse proxy, backups, or cloud deployment configuration.
- No changes to theme or plugin PHP behavior.

## Ghost Diffs
- Considered mounting only the custom theme/plugin directories, but mounting the complete repository `wp-content` keeps the setup aligned with the current source tree and allows future WordPress content extensions.
- Considered SQLite or MariaDB; selected official MySQL because it is the most familiar WordPress local-development path and matches the expected WordPress image configuration.

## Tasks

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
