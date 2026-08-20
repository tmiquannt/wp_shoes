## Discovery

**Q: Docker approach?**
A: User selected option 1: minimal Docker Compose with WordPress + MySQL, without phpMyAdmin.

**Research:**
- Repository contains WordPress source only: `wp-content/themes/pace-shoes` and `wp-content/plugins/shoe-personalization`.
- `README.md` currently assumes copying into an existing local WordPress install.
- No existing Docker Compose, Dockerfile, `wp-config.php`, or package scripts found.
- Docker setup should use official WordPress/MySQL images, persistent named volumes, and mount the repository's `wp-content` into the WordPress container.
