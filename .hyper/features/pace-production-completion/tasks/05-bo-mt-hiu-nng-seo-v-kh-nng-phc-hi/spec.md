# Task: 05-bo-mt-hiu-nng-seo-v-kh-nng-phc-hi

## Feature: pace-production-completion

## Dependencies

- **2. Hoàn thiện dữ liệu và cấu hình WooCommerce** (02-hon-thin-d-liu-v-cu-hnh-woocommerce)
- **3. Harden consent, tracking và dữ liệu personalization** (03-harden-consent-tracking-v-d-liu-personalization)
- **4. Hoàn thiện admin controls và observability** (04-hon-thin-admin-controls-v-observability)

## Plan Section

### 5. Bảo mật, hiệu năng, SEO và khả năng phục hồi

**Depends on**: 2, 3, 4

**Files:**
- Modify: `docker-compose.yml`
- Modify: `.env.example`
- Modify: `wp-content/themes/pace-shoes/functions.php`
- Modify: `wp-content/themes/pace-shoes/style.css`
- Create: `scripts/backup-wordpress.sh`
- Create: `scripts/restore-wordpress.sh`
- Create: `docs/production/security-performance.md`

**What to do**:
- Tắt debug/đổi secret production, kiểm tra file permissions, HTTPS/proxy headers, least privilege DB và admin hardening.
- Tối ưu image loading, enqueue asset, cache headers và tránh query N+1 trong recommendation/catalog.
- Xác định sitemap/robots/canonical/structured data và noindex cho account/cart/checkout phù hợp.
- Tạo backup database + wp-content, checksum, restore rehearsal và rollback procedure.
- Thiết lập healthcheck, log rotation và cảnh báo lỗi 5xx/DB/plugin.

**Must NOT do**:
- Không xóa dữ liệu để “tối ưu” nếu chưa backup.
- Không bật cache phá nonce/cart/session.
- Không dùng backup script với credential hardcode.

**References**:
- `docker-compose.yml:10-42` — persistence and service health.
- `wp-content/themes/pace-shoes/functions.php:1-14` — asset loading.

**Verify**:
- [ ] `bash scripts/backup-wordpress.sh` → tạo archive có checksum.
- [ ] `bash scripts/restore-wordpress.sh <archive>` → restore vào môi trường disposable thành công.
- [ ] Lighthouse/HTTP smoke không có blocker P0/P1; không có secret trong tracked files.

## Task Type

modification
