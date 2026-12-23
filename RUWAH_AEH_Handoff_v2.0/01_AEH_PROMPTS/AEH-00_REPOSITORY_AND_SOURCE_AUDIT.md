# AEH-00 — Repository, Existing Work and Source Audit

## Context
This is a new additive RUWAH handoff. A previous v1.5 handoff and implementation history exist. The repository may contain partially completed work from multiple coding agents.

## Objective
Establish a reliable baseline and an implementation plan without changing application behaviour.

## Required discovery
1. Locate repo root, branch, framework/runtime versions, package manager and build commands.
2. Inspect git status, diff, recent commits and untracked files. Preserve everything.
3. Read previous handoff documents, agent continuity notes, implementation logs, TODOs and current project docs.
4. Map routes, controllers, models, migrations, views, frontend assets, JS components, tests, admin screens and deployment structure.
5. Map product/variant/price/stock/review/cart/order/payment/shipping data and workflows. Confirm whether review storage already exists.
6. Read the two owner docs and inspect the eight visual references. Create a source-to-requirement matrix.
7. Locate the eight earlier HTML snapshots if present; inspect as read-only reference material. Do not execute embedded scripts or copy third-party source code.
8. Identify baseline test coverage and run safe existing tests/build checks.

## Plan / implementation steps
- Produce repository map and current-state diagram.
- Produce task dependency graph for AEH-01 through AEH-09.
- Record conflicts between existing implementation and new requirements.
- Identify risky migrations, duplicated components, payment security gaps and unverified content.
- Establish a rollback-safe implementation sequence.
- Do not implement features in this task.

## Deliverables
`BASELINE_AUDIT.md`, `TASK_DEPENDENCY_MAP.md`, `SOURCE_TRACEABILITY.md`, and a test baseline record in the project's existing documentation convention.

## Acceptance criteria
- [ ] Actual stack, versions, commands and repository root documented.
- [ ] Git working tree and pre-existing changes inventoried and preserved.
- [ ] Existing page/component/data/workflow map complete enough to plan safely.
- [ ] Review schema/workflow confirmed; no duplicate table proposed without evidence.
- [ ] Both owner docs and all eight screenshots inspected.
- [ ] Eight HTML snapshots presence/absence explicitly recorded.
- [ ] Dependencies, risks, blockers and test baseline documented.
- [ ] No feature code changed.


## AEH execution contract
- Human defines WHAT; you independently determine HOW.
- Inspect existing code and data before deciding implementation.
- Preserve current working behaviour and user work.
- Plan, implement incrementally, test, debug, document and report evidence.
- Do not ask routine questions. Escalate only a blocking business ambiguity that cannot be resolved from project sources.
- Do not invent product/business facts.
- Record files changed, commands run, tests and outcomes.
