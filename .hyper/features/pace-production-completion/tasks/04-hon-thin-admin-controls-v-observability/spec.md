# Task: 04-hon-thin-admin-controls-v-observability

## Feature: pace-production-completion

## Dependencies

- **3. Harden consent, tracking và dữ liệu personalization** (03-harden-consent-tracking-v-d-liu-personalization)

## Plan Section

### 4. Hoàn thiện admin controls và observability

**Depends on**: 3

**Files:**
- Modify: `wp-content/plugins/shoe-personalization/src/AdminPage.php`
- Modify: `wp-content/plugins/shoe-personalization/src/RecommendationService.php`
- Modify: `wp-content/plugins/shoe-personalization/shoe-personalization.php`
- Create: `wp-content/plugins/shoe-personalization/src/Settings.php`
- Create: `docs/production/admin-runbook.md`

**What to do**:
- Thêm capability check, nonce, sanitization/escaping cho admin settings.
- Cho phép bật/tắt recommendation, chỉnh giới hạn/strategy và xem event aggregate tối thiểu; không hiển thị raw PII.
- Thêm structured logs cho lỗi tracking/recommendation với rate limit và context an toàn.
- Cung cấp thông tin plugin version/schema version và migration status.

**Must NOT do**:
- Không cho admin nhập PHP/query tùy ý.
- Không expose endpoint/event data cho unauthenticated users.

**References**:
- `wp-content/plugins/shoe-personalization/src/AdminPage.php:1-40` — current admin surface.
- `wp-content/plugins/shoe-personalization/src/Installer.php:1-40` — installation/migration.

**Verify**:
- [ ] `phpunit --filter Admin` → PASS.
- [ ] Người dùng không có capability → HTTP 403/không thấy menu; admin hợp lệ → settings lưu được.

## Task Type

modification
