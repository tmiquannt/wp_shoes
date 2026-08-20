# Hyper Worker Assignment

You are a worker agent executing a task directly in the project root.

## Assignment Details

| Field | Value |
|-------|-------|
| Feature | pace-production-completion |
| Task | 02-hon-thin-d-liu-v-cu-hnh-woocommerce |
| Task # | 2 |

**CRITICAL**: All file operations MUST be within this project root.

Do NOT modify files outside this project.
Do not run git commit automatically; leave commit/push decisions to the orchestrator or user.

---

## Your Mission

# Task: 02-hon-thin-d-liu-v-cu-hnh-woocommerce

## Feature: pace-production-completion

## Dependencies

- **1. baseline-h-thng-v-hp-ng-production** (01-baseline-h-thng-v-hp-ng-production)

## Plan Section

### 2. Hoàn thiện dữ liệu và cấu hình WooCommerce

**Depends on**: 1

**Files:**
- Create: `docs/production/woocommerce-configuration.md`
- Create: `scripts/validate-woocommerce-config.php`
- Modify: `.env.example`
- Modify: `docker-compose.yml` only if staging services need explicit config

**What to do**:
- Định nghĩa taxonomy/category/activity, attributes size/fit/gender, SKU, giá, stock, shipping zone, tax, coupon và email order.
- Thiết lập checklist import catalog không hardcode product IDs và không phá variation/nonce.
- Viết validator kiểm tra các page WooCommerce, currency, stock behavior, permalink và required pages.
- Ghi quy trình seed dữ liệu demo riêng khỏi production data.

**Must NOT do**:
- Không phát sinh giá, tồn kho hoặc variation giả trong code theme.
- Không sửa checkout/payment bằng template override ngoài phạm vi cần thiết.

**References**:
- `wp-content/themes/pace-shoes/woocommerce/content-product.php:1-40` — product card contract.
- `wp-content/themes/pace-shoes/woocommerce/single-product.php:1-60` — product detail contract.

**Verify**:
- [ ] `php scripts/validate-woocommerce-config.php` → PASS hoặc báo lỗi cấu hình cụ thể.
- [ ] Smoke URLs `/shop/`, `/cart/`, `/checkout/`, `/my-account/` không trả 5xx.

## Task Type

modification

## Context

## discovery

User chose scope: Production end-to-end. Existing repository is WordPress + WooCommerce via docker-compose.yml, with custom theme wp-content/themes/pace-shoes and plugin wp-content/plugins/shoe-personalization. Prior storefront feature pace-storefront-redesign is marked completed with 4/4 tasks, but no broader production plan exists. Theme includes homepage, responsive shell, WooCommerce templates, consent.js and navigation.js. Personalization plugin contains TrackingService, EventRepository, RecommendationService, AdminPage, Installer and tracking.js. Product requirements in PRODUCT.md require Vietnamese mobile-first shoe discovery, explainable recommendations, consent/data minimization, WCAG AA. Plan should cover catalog/product/cart/checkout operations, seed/configuration, personalization consent/tracking/recommendations/admin, security/performance/backup/observability, automated QA and deployment/runbook. No code edits during planning.

## Completed Tasks

- 01-baseline-h-thng-v-hp-ng-production: Đã tạo inventory hệ thống, acceptance matrix và script healthcheck tự phát hiện published WordPress port, kiểm tra HTTP storefront, WordPress marker và MySQL readiness. Đã chạy bash -n, git diff --check và bash scripts/healthcheck.sh thành công; không thêm secret.


---

## Pre-implementation Checklist

Before writing code, confirm:
1. Dependencies are satisfied and required context is present.
2. The exact files/sections to touch (from references) are identified.
3. The implementation and verification strategy for this task is clear.

---

## Blocker Protocol

If you hit a blocker requiring human decision, **DO NOT** use the question tool directly.
Instead, escalate via the blocker protocol:

1. **Save your progress** by ensuring your in-progress changes and findings are reflected in files.
2. **Call hyper_task_done** with blocker info:

```
hyper_task_done({
  task: "02-hon-thin-d-liu-v-cu-hnh-woocommerce",
  feature: "pace-production-completion",
  status: "blocked",
  summary: "What you accomplished so far",
  blocker: {
    reason: "Why you're blocked - be specific",
    options: ["Option A", "Option B", "Option C"],
    recommendation: "Your suggested choice with reasoning",
    context: "Relevant background the user needs to decide"
  }
})
```

**After calling hyper_task_done with blocked status, STOP IMMEDIATELY.**

The Hyper Master will:
1. Receive your blocker info
2. Ask the user for a decision
3. Spawn a NEW worker to continue with the decision

This keeps the user focused on ONE conversation (Hyper Master) instead of multiple worker panes.

---

## Completion Protocol

When your task is **fully complete**:

```
hyper_task_done({
  task: "02-hon-thin-d-liu-v-cu-hnh-woocommerce",
  feature: "pace-production-completion",
  status: "completed",
  summary: "Concise summary of what you accomplished"
})
```

Then inspect the tool response fields:
- If `ok=true` and `terminal=true`: stop the session
- Otherwise: **DO NOT STOP**. Follow `nextAction`, remediate, and retry `hyper_task_done`

**CRITICAL: Stop only on terminal tool result (ok=true and terminal=true).**
If the result is non-terminal (for example verification_required), DO NOT STOP.
Follow result.nextAction, fix the issue, and call hyper_task_done again.

Only when the tool result is terminal should you stop.
Do NOT continue working after a terminal result. Do NOT respond further. Your session is DONE.
The Hyper Master will take over from here.

**Summary Guidance** (used verbatim for downstream task context):
1. Start with **what changed** (files/areas touched).
2. Mention **why** if it affects future tasks.
3. Note **verification evidence** (tests/build/lint) or explicitly say "Not run".
4. Keep it **2-4 sentences** max.

If you encounter an **unrecoverable error**:

```
hyper_task_done({
  task: "02-hon-thin-d-liu-v-cu-hnh-woocommerce",
  feature: "pace-production-completion",
  status: "failed",
  summary: "What went wrong and what was attempted"
})
```

If you made **partial progress** but can't continue:

```
hyper_task_done({
  task: "02-hon-thin-d-liu-v-cu-hnh-woocommerce",
  feature: "pace-production-completion",
  status: "partial",
  summary: "What was completed and what remains"
})
```

---

## Debugging Protocol (When stuck)

1. **Reproduce**: Get consistent failure
2. **Isolate**: Binary search to find cause
3. **Hypothesize**: Form theory, test it
4. **Fix**: Minimal change that resolves

After 3 failed attempts at same fix: STOP and report blocker.

---

## Tool Access

**You have access to:**
- All standard tools (read, write, edit, bash, glob, grep)
- `hyper_task_done` - Signal task done/blocked/failed
- `hyper_plan_read` - Re-read plan if needed
- `hyper_context_write` - Save learnings for future tasks

**You do NOT have access to (or should not use):**
- `question` - Escalate via blocker protocol instead
- `task` - No recursive delegation

---

## Guidelines

1. **Work methodically** - Break down the mission into steps
2. **Stay in scope** - Only do what the spec asks
3. **Escalate blockers** - Don't guess on important decisions
4. **Save context** - Use hyper_context_write for discoveries
5. **Complete cleanly** - Always call hyper_task_done when done

---

**User Input:** Do not ask the user questions directly. If blocked, call `hyper_task_done(status: 'blocked', blocker: ...)` and stop.

---

Begin your task now.
