# Hyper Worker Assignment

You are a worker agent executing a task directly in the project root.

## Assignment Details

| Field | Value |
|-------|-------|
| Feature | pace-production-completion |
| Task | 01-baseline-h-thng-v-hp-ng-production |
| Task # | 1 |

**CRITICAL**: All file operations MUST be within this project root.

Do NOT modify files outside this project.
Do not run git commit automatically; leave commit/push decisions to the orchestrator or user.

## Continuation from Blocked State

Previous worker was blocked and exited. Here's the context:

**Previous Progress**: Không thể bắt đầu worker vì provider model không khả dụng trong môi trường hiện tại; chưa có file nào được chỉnh sửa.

**User Decision**: User cho phép orchestrator thực hiện trực tiếp task 1 trong session này vì worker provider không khả dụng.

Continue from where the previous worker left off, incorporating the user's decision.

---

## Your Mission

# Task: 01-baseline-h-thng-v-hp-ng-production

## Feature: pace-production-completion

## Dependencies

_None_

## Plan Section

### 1. Baseline hệ thống và hợp đồng production

**Depends on**: none

**Files:**
- Read: `README.md`, `PRODUCT.md`, `docker-compose.yml`
- Create: `docs/production/system-inventory.md`
- Create: `docs/production/acceptance-matrix.md`
- Test: `scripts/healthcheck.sh`

**What to do**:
- Ghi inventory plugin/theme, URL WooCommerce, environment variables, cron, filesystem và dữ liệu persistent.
- Xác định acceptance matrix cho homepage, shop, search, product, cart, checkout, account, consent và recommendation.
- Chuẩn hóa healthcheck kiểm tra database, WordPress HTTP response và plugin/theme load.
- Tách rõ local, staging, production config; đặt placeholder cho mọi secret.

**Must NOT do**:
- Không thay đổi behavior ứng dụng trong task baseline.
- Không commit `.env` hoặc dữ liệu production.

**References**:
- `docker-compose.yml:1-42` — local services.
- `PRODUCT.md:8-32` — product and accessibility constraints.

**Verify**:
- [ ] `bash scripts/healthcheck.sh` → exit 0 khi stack chạy.
- [ ] `git status --short` → không có secret mới.

## Context

## discovery

User chose scope: Production end-to-end. Existing repository is WordPress + WooCommerce via docker-compose.yml, with custom theme wp-content/themes/pace-shoes and plugin wp-content/plugins/shoe-personalization. Prior storefront feature pace-storefront-redesign is marked completed with 4/4 tasks, but no broader production plan exists. Theme includes homepage, responsive shell, WooCommerce templates, consent.js and navigation.js. Personalization plugin contains TrackingService, EventRepository, RecommendationService, AdminPage, Installer and tracking.js. Product requirements in PRODUCT.md require Vietnamese mobile-first shoe discovery, explainable recommendations, consent/data minimization, WCAG AA. Plan should cover catalog/product/cart/checkout operations, seed/configuration, personalization consent/tracking/recommendations/admin, security/performance/backup/observability, automated QA and deployment/runbook. No code edits during planning.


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
  task: "01-baseline-h-thng-v-hp-ng-production",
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
  task: "01-baseline-h-thng-v-hp-ng-production",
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
  task: "01-baseline-h-thng-v-hp-ng-production",
  feature: "pace-production-completion",
  status: "failed",
  summary: "What went wrong and what was attempted"
})
```

If you made **partial progress** but can't continue:

```
hyper_task_done({
  task: "01-baseline-h-thng-v-hp-ng-production",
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
