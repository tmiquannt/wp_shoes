# Hyper Worker Assignment

You are a worker agent executing a task directly in the project root.

## Assignment Details

| Field | Value |
|-------|-------|
| Feature | pace-core-ecommerce-sepay |
| Task | 03-kim-th-lung-t-hng-v-sepay-webhook |
| Task # | 3 |

**CRITICAL**: All file operations MUST be within this project root.

Do NOT modify files outside this project.
Do not run git commit automatically; leave commit/push decisions to the orchestrator or user.

---

## Your Mission

# Task: 03-kim-th-lung-t-hng-v-sepay-webhook

## Feature: pace-core-ecommerce-sepay

## Dependencies

- **2. ci-t-v-cu-hnh-sepay-test-mode** (02-ci-t-v-cu-hnh-sepay-test-mode)

## Plan Section

### 3. Kiểm thử luồng đặt hàng và SePay webhook

**Depends on**: 2

**Files:**
- Create: `tests/e2e/commerce-smoke.sh`
- Create: `docs/production/sepay-test-cases.md`
- Modify: `scripts/validate-core-commerce.php`

**What to do**:
- Test guest/customer: xem sản phẩm → chọn variation → add cart → checkout → tạo order On-hold.
- Test SePay: QR hiển thị, mô phỏng giao dịch Test Mode đúng amount/content, webhook xác thực và chuyển order sang Processing/Completed.
- Test sai amount, sai prefix, duplicate transaction ID, giao dịch outgoing và webhook unauthorized; không đánh dấu paid.
- Test payment refresh/retry không tạo duplicate order hoặc duplicate purchase event.
- Kiểm tra customer nhận order confirmation/payment email và xem order trong My Account; admin xem notes/status trong WooCommerce.

**Must NOT do**:
- Không giả lập thành công bằng cách sửa trực tiếp database/order status.
- Không đánh dấu paid chỉ vì client redirect về thank-you page.

**References**:
- SePay webhook docs: `https://docs.sepay.vn/tich-hop-webhooks.html`.
- `TrackingService.php:16,71-83` — existing thank-you/purchase hook.

**Verify**:
- [ ] `bash tests/e2e/commerce-smoke.sh` → PASS cho local reachable endpoints.
- [ ] SePay Test Mode simulation produces exactly one paid transition.
- [ ] Duplicate/invalid webhook tests leave order unpaid.

## Task Type

modification

## Context

## discovery

User asked to implement essential e-commerce functions first. Payment choice: SePay, using https://docs.sepay.vn/ documentation and sandbox/Test Mode. Research: official SePay WooCommerce plugin supports QR bank transfer, webhook auto-confirmation and order status transition; SePay Test Mode supports simulated transactions and separates test credentials/webhooks from Live. Webhook docs require HTTP 200/201 with {success:true}, API key/HMAC/OAuth auth, idempotency by transaction id, and retries. Existing repo is WordPress + WooCommerce; custom theme delegates account/cart/checkout/order behavior to WooCommerce and has cart/product templates. WooCommerce plugin is gitignored/runtime-provided; no payment gateway config is committed. Existing Docker stack runs WordPress/MySQL. Need implement/verify auth, cart, checkout, order lifecycle, SePay sandbox setup/documentation, emails, account order history and admin workflow without inventing credentials or secrets.

## Completed Tasks

- 01-chun-ha-core-woocommerce-accountcartcheckout: Đã chuẩn hóa và ghi tài liệu native WooCommerce account/cart/checkout contract, thêm validator kiểm tra theme support, cart nonce/actions và endpoint shop/cart/checkout/account. Đã chạy PHP lint cho validator và custom templates, validator với local runtime, cùng git diff --check; tất cả đạt.
- 02-ci-t-v-cu-hnh-sepay-test-mode: Đã thêm hướng dẫn cấu hình SePay WooCommerce Test Mode, sandbox payment prefix, QR, webhook HTTPS/auth, idempotency, test cases và rollback; thêm metadata placeholders an toàn vào .env.example và README. Không đưa plugin binary hay credentials vào repo. git diff --check và secret scan đạt; bước kết nối merchant sandbox vẫn cần thực hiện trong WordPress/SePay Admin.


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
  task: "03-kim-th-lung-t-hng-v-sepay-webhook",
  feature: "pace-core-ecommerce-sepay",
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
  task: "03-kim-th-lung-t-hng-v-sepay-webhook",
  feature: "pace-core-ecommerce-sepay",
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
  task: "03-kim-th-lung-t-hng-v-sepay-webhook",
  feature: "pace-core-ecommerce-sepay",
  status: "failed",
  summary: "What went wrong and what was attempted"
})
```

If you made **partial progress** but can't continue:

```
hyper_task_done({
  task: "03-kim-th-lung-t-hng-v-sepay-webhook",
  feature: "pace-core-ecommerce-sepay",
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
