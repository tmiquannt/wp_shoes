# Hyper Worker Assignment

You are a worker agent executing a task directly in the project root.

## Assignment Details

| Field | Value |
|-------|-------|
| Feature | docker-wordpress-ubuntu |
| Task | 02-document-ubuntu-setup-and-lifecycle |
| Task # | 2 |

**CRITICAL**: All file operations MUST be within this project root.

Do NOT modify files outside this project.
Do not run git commit automatically; leave commit/push decisions to the orchestrator or user.

---

## Your Mission

# Task: 02-document-ubuntu-setup-and-lifecycle

## Feature: docker-wordpress-ubuntu

## Dependencies

- **1. add-docker-compose-runtime** (01-add-docker-compose-runtime)

## Plan Section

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

## Task Type

modification

## Context

## discovery

## Discovery

**Q: Docker approach?**
A: User selected option 1: minimal Docker Compose with WordPress + MySQL, without phpMyAdmin.

**Research:**
- Repository contains WordPress source only: `wp-content/themes/pace-shoes` and `wp-content/plugins/shoe-personalization`.
- `README.md` currently assumes copying into an existing local WordPress install.
- No existing Docker Compose, Dockerfile, `wp-config.php`, or package scripts found.
- Docker setup should use official WordPress/MySQL images, persistent named volumes, and mount the repository's `wp-content` into the WordPress container.


## Completed Tasks

- 01-add-docker-compose-runtime: Đã thêm docker-compose.yml với WordPress + MySQL, healthcheck, named volumes và bind mount wp-content; thêm .env.example và ignore .env. Đã chạy docker compose --env-file .env.example config thành công. Chưa chạy docker compose up -d vì cần tải image và môi trường Docker thực tế.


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
  task: "02-document-ubuntu-setup-and-lifecycle",
  feature: "docker-wordpress-ubuntu",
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
  task: "02-document-ubuntu-setup-and-lifecycle",
  feature: "docker-wordpress-ubuntu",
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
  task: "02-document-ubuntu-setup-and-lifecycle",
  feature: "docker-wordpress-ubuntu",
  status: "failed",
  summary: "What went wrong and what was attempted"
})
```

If you made **partial progress** but can't continue:

```
hyper_task_done({
  task: "02-document-ubuntu-setup-and-lifecycle",
  feature: "docker-wordpress-ubuntu",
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
