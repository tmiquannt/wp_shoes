# Hyper Worker Assignment

You are a worker agent executing a task directly in the project root.

## Assignment Details

| Field | Value |
|-------|-------|
| Feature | pace-core-ecommerce-sepay |
| Task | 02-ci-t-v-cu-hnh-sepay-test-mode |
| Task # | 2 |

**CRITICAL**: All file operations MUST be within this project root.

Do NOT modify files outside this project.
Do not run git commit automatically; leave commit/push decisions to the orchestrator or user.

---

## Your Mission

# Task: 02-ci-t-v-cu-hnh-sepay-test-mode

## Feature: pace-core-ecommerce-sepay

## Dependencies

- **1. chun-ha-core-woocommerce-accountcartcheckout** (01-chun-ha-core-woocommerce-accountcartcheckout)

## Plan Section

### 2. Cài đặt và cấu hình SePay Test Mode

**Depends on**: 1

**Files:**
- Create: `docs/production/sepay-sandbox-setup.md`
- Modify: `.env.example` chỉ thêm tên biến placeholder không có secret
- Modify: `README.md`
- Modify: `.gitignore` nếu cần bảo vệ artifact test

**What to do**:
- Ghi từng bước cài plugin SePay Gateway chính thức, bật WooCommerce payment method và kết nối tài khoản sandbox.
- Ghi cấu hình bank account test, payment prefix 2–5 ký tự, QR display, trạng thái sau thanh toán và webhook URL.
- Tách rõ Test Mode credentials/webhooks khỏi Live; document không commit API key/webhook secret.
- Thiết lập tiền tệ/format, email sender, order status và hướng dẫn tạo test transaction nhỏ.
- Ghi rollback: disable gateway, giữ đơn pending/on-hold, không xóa order history.

**Must NOT do**:
- Không tải/commit plugin binary hoặc credentials nếu chưa có cơ chế artifact hợp lệ.
- Không dùng URL webhook localhost khi test SePay thật; dùng tunnel/staging HTTPS được bảo vệ.

**References**:
- SePay WooCommerce docs: `https://docs.sepay.vn/woocommerce.html`.
- SePay Test Mode docs: `https://docs.sepay.vn/gia-lap-giao-dich.html`.

**Verify**:
- [ ] `git diff --check` → pass.
- [ ] Scan tracked files không có API key/secret patterns.
- [ ] WordPress admin checklist xác nhận gateway hiển thị tại checkout trong Test Mode.

## Task Type

modification

## Context

## discovery

User asked to implement essential e-commerce functions first. Payment choice: SePay, using https://docs.sepay.vn/ documentation and sandbox/Test Mode. Research: official SePay WooCommerce plugin supports QR bank transfer, webhook auto-confirmation and order status transition; SePay Test Mode supports simulated transactions and separates test credentials/webhooks from Live. Webhook docs require HTTP 200/201 with {success:true}, API key/HMAC/OAuth auth, idempotency by transaction id, and retries. Existing repo is WordPress + WooCommerce; custom theme delegates account/cart/checkout/order behavior to WooCommerce and has cart/product templates. WooCommerce plugin is gitignored/runtime-provided; no payment gateway config is committed. Existing Docker stack runs WordPress/MySQL. Need implement/verify auth, cart, checkout, order lifecycle, SePay sandbox setup/documentation, emails, account order history and admin workflow without inventing credentials or secrets.

## Completed Tasks

- 01-chun-ha-core-woocommerce-accountcartcheckout: Đã chuẩn hóa và ghi tài liệu native WooCommerce account/cart/checkout contract, thêm validator kiểm tra theme support, cart nonce/actions và endpoint shop/cart/checkout/account. Đã chạy PHP lint cho validator và custom templates, validator với local runtime, cùng git diff --check; tất cả đạt.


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
  task: "02-ci-t-v-cu-hnh-sepay-test-mode",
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
  task: "02-ci-t-v-cu-hnh-sepay-test-mode",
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
  task: "02-ci-t-v-cu-hnh-sepay-test-mode",
  feature: "pace-core-ecommerce-sepay",
  status: "failed",
  summary: "What went wrong and what was attempted"
})
```

If you made **partial progress** but can't continue:

```
hyper_task_done({
  task: "02-ci-t-v-cu-hnh-sepay-test-mode",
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
