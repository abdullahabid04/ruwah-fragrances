# RUWAH — Cross-Agent Continuity & Safe Handoff Protocol (v1.5)

## Purpose
The RUWAH project may be worked on by different coding agents at different times, including OpenCode and Qoder. A new agent must not assume it knows what another agent has done. This protocol is mandatory whenever an agent starts, resumes, or takes over the project.

## 1. Resource-set location
The owner extracts the handoff ZIP contents **directly into the Laravel project root**. The resource folders and prompt files therefore normally sit beside `artisan`, `composer.json`, `routes/`, `app/`, `resources/` and other Laravel root files. Do not assume there is a nested `RUWAH_Coding_Agent_Handoff_v1.5/` folder.

Locate the current project root and handoff files by searching for:
- `RUWAH_Coding_Agent_MASTER_PROMPT_v1.5.md`
- `00_START_HERE/`
- `01_PROJECT_DOCUMENTATION/`
- `02_DESIGN_SYSTEM/`
- `03_UI_MOCKUPS/`
- `04_REFERENCE_WEBSITE_SOURCE/`
- `05_AGENT_PROMPTS/`
- `06_IMPLEMENTATION_GUIDELINES/`
- `07_DELIVERY_AND_QA/`
- `08_PRODUCT_ASSETS/`
- `09_PAYMENT_SETUP/`

If the files are arranged differently, report the actual paths and adapt. Do not move or duplicate files merely to satisfy an assumed folder layout.

## 2. Mandatory first-session recovery procedure
Before editing:
1. Read `RUWAH_Coding_Agent_MASTER_PROMPT_v1.5.md` completely.
2. Read `00_START_HERE/README_FIRST.md`, `PROJECT_DECISIONS.md` and this protocol.
3. Read the latest `docs/IMPLEMENTATION_LOG.md`, `docs/CONTINUATION_STATUS.md`, agent handoff notes, task logs or progress files if they exist.
4. Search the repository for handoff/progress notes created by **OpenCode**, **Qoder**, or any other coding agent. Examples may include `HANDOFF.md`, `AGENT_NOTES.md`, `IMPLEMENTATION_LOG.md`, `PROGRESS.md`, `TASK_STATUS.md`, `docs/*`, `.opencode/`, `.qoder/` or agent-specific folders. These are examples, not guaranteed paths.
5. Inspect Git branch, status, recent commits, diffs and uncommitted changes.
6. Inspect the actual codebase, routes, models, migrations, controllers, views, assets, tests and build setup.
7. Compare agent notes against the code. Treat notes as helpful history, not proof. The current code and test results are authoritative for actual state.
8. Build a status matrix: verified complete / implemented but unverified / partial / broken / not started / blocked.
9. Identify the precise next task and dependencies.
10. Continue from the verified state. Do not repeat completed phases or overwrite another agent's work.

## 3. Preservation rules
- Never run `git reset --hard`, `git clean`, destructive checkout, bulk deletion or database reset as a shortcut.
- Never discard uncommitted changes. Inspect them and preserve valid work.
- Never replace a working implementation simply because you prefer a different pattern.
- Do not assume a different agent's code is wrong; verify it.
- Do not assume an earlier agent's notes are current; verify them.
- Do not create duplicate migrations, routes, controllers, payment systems, CSS layers or product records without checking existing equivalents.
- Keep a dated continuation log and explain any repair/rework.
- If two agent notes conflict, resolve using actual code, tests, timestamps/commits and the owner-approved requirements. Record unresolved ambiguity rather than guessing.

## 4. Current v1.5 task scope — do not expand it
The current targeted update is:
1. Replace current product media with the owner-supplied matching images in `08_PRODUCT_ASSETS/`.
2. Use matte-black background styling and very subtle neutral-grey oval bottle halos.
3. Preserve the currently approved/corrected slim floating shelf exactly.
4. Add the manual bank-transfer payment/proof-upload flow described in `09_PAYMENT_SETUP/MANUAL_BANK_TRANSFER_PAYMENT_FLOW.md`.
5. Preserve the current COD flow and all existing showroom, carousel, overlay, collection and ecommerce behaviour.

This is not authorisation for a new layout, redesign, broad backend rewrite, shelf rebuild or framework migration.

## 5. Mandatory checkpoint after audit
Create or update `docs/CONTINUATION_STATUS.md` (or an existing equivalent) with:
- Date/time and agent identity/name if known.
- Git branch and working-tree status.
- Current resource-set version.
- Summary of OpenCode/Qoder notes found and their paths (do not include secrets).
- Verified implementation status by feature.
- Existing tests/build results.
- Exact next task.
- Files expected to change.
- Risks and blockers.

Then proceed with the smallest safe implementation sequence. Update the checkpoint after each meaningful phase so another agent can resume without reconstructing everything again.

## 6. Agent-to-agent handoff on interruption
If your session is ending or context/usage is limited:
- Stop at a safe point.
- Do not leave half-written files or broken migrations.
- Update `docs/CONTINUATION_STATUS.md`.
- Record exact files changed, commands run, test outcomes, outstanding errors and the next command/task.
- If possible, commit only when repository policy and user permission allow; never force-push.
- Do not claim unverified work is complete.

## 7. User communication
Do not ask the owner to repeat decisions already documented. Ask only for a genuinely missing business decision, permission, credential, or destructive-action approval. Continue autonomously after the audit when requirements are sufficiently clear.
