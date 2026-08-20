# Task: 07-staging-deployment-migration-v-vn-hnh

## Feature: pace-production-completion

## Dependencies

- **1. Baseline hệ thống và hợp đồng production** (01-baseline-h-thng-v-hp-ng-production)
- **2. Hoàn thiện dữ liệu và cấu hình WooCommerce** (02-hon-thin-d-liu-v-cu-hnh-woocommerce)
- **3. Harden consent, tracking và dữ liệu personalization** (03-harden-consent-tracking-v-d-liu-personalization)
- **4. Hoàn thiện admin controls và observability** (04-hon-thin-admin-controls-v-observability)
- **5. Bảo mật, hiệu năng, SEO và khả năng phục hồi** (05-bo-mt-hiu-nng-seo-v-kh-nng-phc-hi)
- **6. Automated QA và accessibility regression suite** (06-automated-qa-v-accessibility-regression-suite)

## Plan Section

### 7. Staging, deployment, migration và vận hành

**Depends on**: 1, 2, 3, 4, 5, 6

**Files:**
- Create: `docs/production/deployment-runbook.md`
- Create: `docs/production/rollback-runbook.md`
- Create: `scripts/preflight-production.sh`
- Modify: `README.md`
- Modify: `.env.example`

**What to do**:
- Định nghĩa pipeline: build/validate → backup → deploy code → migrate → smoke test → promote/rollback.
- Ghi rõ thứ tự cập nhật plugin/theme, database migration, cache purge và maintenance window.
- Thiết lập staging data anonymization, access control và smoke URLs.
- Tạo preflight kiểm tra env, PHP/WP/WooCommerce versions, disk, DB connectivity, HTTPS và backup freshness.
- Ghi owner/on-call, incident severity, rollback trigger và post-deploy checklist.

**Must NOT do**:
- Không deploy trực tiếp bằng cách sửa named volume production thủ công.
- Không chạy destructive migration không có backup và rollback.

**References**:
- `docker-compose.yml:1-42` — current local deployment assumptions.
- `README.md:1-30` — developer setup/documentation entry point.

**Verify**:
- [ ] `bash scripts/preflight-production.sh` → PASS trên staging-like env.
- [ ] Deployment rehearsal hoàn tất với backup, migration, smoke và rollback log.
- [ ] `git diff --check` → không whitespace error.

## Task Type

modification
