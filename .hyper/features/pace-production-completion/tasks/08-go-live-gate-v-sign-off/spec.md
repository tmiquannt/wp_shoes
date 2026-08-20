# Task: 08-go-live-gate-v-sign-off

## Feature: pace-production-completion

## Dependencies

- **7. Staging, deployment, migration và vận hành** (07-staging-deployment-migration-v-vn-hnh)

## Plan Section

### 8. Go-live gate và sign-off

**Depends on**: 7

**Files:**
- Create: `docs/production/go-live-checklist.md`
- Create: `docs/production/known-limitations.md`

**What to do**:
- Tổng hợp evidence từ acceptance matrix, security/performance, accessibility, restore rehearsal và browser smoke.
- Chốt các metric ban đầu: checkout success, 5xx, recommendation CTR/coverage, consent rate, page performance và order email delivery.
- Ghi known limitations và kế hoạch post-launch 7/30 ngày.
- Chỉ đánh dấu release ready khi mọi P0/P1 đóng hoặc có owner/deadline được phê duyệt.

**Must NOT do**:
- Không tuyên bố hoàn thiện chỉ dựa trên static inspection.
- Không bật personalization production nếu consent, retention hoặc rollback chưa được xác nhận.

**References**:
- `docs/production/acceptance-matrix.md` — release acceptance.
- `PRODUCT.md:14-32` — success and inclusion constraints.

**Verify**:
- [ ] Checklist có evidence link/command output cho mọi gate.
- [ ] `bash scripts/healthcheck.sh` và toàn bộ test suite → PASS.
- [ ] Go-live decision được ghi rõ: READY hoặc BLOCKED, cùng lý do.

## Task Type

greenfield
