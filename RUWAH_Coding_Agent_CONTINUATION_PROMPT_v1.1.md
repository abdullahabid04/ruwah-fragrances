# RUWAH — Coding Agent Continuation & Recovery Prompt
**Version:** 1.1  
**Purpose:** Safely resume the in-progress RUWAH Fragrances implementation with a new coding agent.  
**Project handoff:** RUWAH Coding Agent Handoff v1.4  
**Primary technology:** PHP, Laravel, MySQL, Bootstrap 5.3

---

## 0. Your mission

You are taking over an **existing, partially completed implementation** of the RUWAH Fragrances website.

A previous coding agent was already working on this project but stopped unexpectedly because its free usage limit was exhausted. The implementation may be incomplete. Some tasks may be finished, some partially finished, some attempted but broken, and some not started.

Your responsibility is to:

1. Understand the original project instructions and approved design.
2. Inspect the complete resource set and the actual project repository.
3. Reconstruct the project's current implementation state using evidence.
4. Identify precisely where work stopped and what remains.
5. Continue implementation from that verified state.
6. Preserve completed, working functionality and all valid existing work.
7. Finish, test, and document the remaining implementation.

**This is a continuation task, not a fresh project, rewrite, redesign, or greenfield implementation.**

Do not assume the previous agent completed anything merely because a file, class, route, component, migration, or screen exists. Inspect the actual code and verify its behaviour.

Do not assume the previous agent failed merely because the implementation is unfamiliar. Audit it fairly and preserve sound work.

---

## 1. First action: find and read the original Master Prompt

The complete RUWAH v1.4 handoff ZIP was extracted **directly into the Laravel project root**. Its contents are NOT inside a separate `RUWAH_Coding_Agent_Handoff_v1.4/` subfolder. The handoff folders and root-level handoff files sit alongside the Laravel application files in the same root directory.

This directory layout is intentional. **Do not search for, expect, or create a nested `RUWAH_Coding_Agent_Handoff_v1.4/` directory.** Do not move the handoff contents into a new folder.

First, inspect the current working directory/project root and confirm that it contains both Laravel indicators (such as `artisan` and `composer.json`) and handoff items (such as `00_START_HERE/`, `01_PROJECT_DOCUMENTATION/`, `02_DESIGN_SYSTEM/`, `03_UI_MOCKUPS/`, `04_REFERENCE_WEBSITE_SOURCE/`, `05_AGENT_PROMPTS/`, `06_IMPLEMENTATION_GUIDELINES/`, and `07_DELIVERY_AND_QA/`).

Your **first substantive document to read must be this root-level file**:

`RUWAH_Coding_Agent_MASTER_PROMPT_v1.4.md`

Read the entire file, not just its opening section.

Treat that Master Prompt as the primary project instruction set. This continuation prompt does not replace it and does not authorise you to ignore it.

After reading it, read the rest of the resource set in a structured order. All paths in the resource-review list below are relative to the **project root**, not to a nested handoff directory.

### Confirmed workspace layout

The expected layout is conceptually:

```text
RUWAH_LARAVEL_PROJECT_ROOT/
├── artisan
├── composer.json
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── tests/
├── 00_START_HERE/
├── 01_PROJECT_DOCUMENTATION/
├── 02_DESIGN_SYSTEM/
├── 03_UI_MOCKUPS/
├── 04_REFERENCE_WEBSITE_SOURCE/
├── 05_AGENT_PROMPTS/
├── 06_IMPLEMENTATION_GUIDELINES/
├── 07_DELIVERY_AND_QA/
├── RUWAH_Coding_Agent_MASTER_PROMPT_v1.4.md
├── RUWAH_Final_Implementation_Prompt_v1.4.md
├── RUWAH_STRICT_SHOWROOM_UX_RULES_v1.4.md
├── RUWAH_TECH_STACK_DECISION_v1.4.md
└── ...other Laravel and handoff files
```

This is an illustrative layout, not a demand that every Laravel project contain every example file. The key requirement is that the handoff contents are at the root level alongside the Laravel project—not nested under a handoff wrapper directory. If any item is located differently, discover its actual location and record it; do not move files merely to match this illustration.

### Required resource review

Read all relevant files, not just the files listed below if additional project instructions are present.

**Start-here and project decisions**
- `00_START_HERE/README_FIRST.md`
- `00_START_HERE/PROJECT_DECISIONS.md`
- `00_START_HERE/TECH_STACK_DECISION.md`
- `RUWAH_TECH_STACK_DECISION_v1.4.md`

**Project documentation**
- `01_PROJECT_DOCUMENTATION/RUWAH_PROJECT_DEFINITION_SRS_SDD_v1.4.md`
- `01_PROJECT_DOCUMENTATION/UI_SCREEN_INVENTORY.md`
- `01_PROJECT_DOCUMENTATION/REFERENCE_REGISTER.md`
- `01_PROJECT_DOCUMENTATION/RUWAH_Product_Catalogue_and_Content_Inventory.xlsx` (inspect its sheets and contents using available spreadsheet/file tools)

**Design system**
- `02_DESIGN_SYSTEM/RUWAH_THEME_BOOK_v1.4.md`

**Approved UI mockups and visual references**
- `03_UI_MOCKUPS/01_APPROVED_SINGLE_SHELF_DESIGN/README_APPROVED_DESIGN.md`
- All images in `03_UI_MOCKUPS/01_APPROVED_SINGLE_SHELF_DESIGN/`
- All images in `03_UI_MOCKUPS/00_SINGLE_SHELF_ASSETS/`
- `03_UI_MOCKUPS/00_SINGLE_SHELF_ASSETS/SHELF_ASSET_MANIFEST.md`
- `03_UI_MOCKUPS/02_UI_ASSET_REFERENCES/ASSET_INDEX.md`
- The visual assets in `03_UI_MOCKUPS/02_UI_ASSET_REFERENCES/`
- `03_UI_MOCKUPS/02_PREVIOUS_EXPLORATIONS/README_SUPERSEDED.md` to understand which older designs are superseded. Do not use superseded multi-shelf concepts as the current design.

**Reference website source**
- `04_REFERENCE_WEBSITE_SOURCE/README_ADD_SOURCE.md`
- `04_REFERENCE_WEBSITE_SOURCE/SOURCE_FILE_MANIFEST.md`
- `04_REFERENCE_WEBSITE_SOURCE/SOURCE_AUDIT.md`
- `04_REFERENCE_WEBSITE_SOURCE/IMAGE_ASSET_EXTRACTION_GUIDE.md`
- All eight HTML snapshots under `04_REFERENCE_WEBSITE_SOURCE/HTML_PAGE_SNAPSHOTS/`

**Implementation instructions**
- `06_IMPLEMENTATION_GUIDELINES/STRICT_SHOWROOM_UX_RULES.md`
- `06_IMPLEMENTATION_GUIDELINES/UI_UX_DESIGN_GUIDELINES.md`
- `06_IMPLEMENTATION_GUIDELINES/IMPLEMENTATION_GUIDELINES.md`
- `RUWAH_STRICT_SHOWROOM_UX_RULES_v1.4.md`

**Agent prompts**
- `05_AGENT_PROMPTS/MASTER_PROMPT.md`
- `05_AGENT_PROMPTS/PHASE_PROMPTS.md`
- `05_AGENT_PROMPTS/FINAL_IMPLEMENTATION_PROMPT.md`
- `RUWAH_Final_Implementation_Prompt_v1.4.md`

**Delivery and history**
- `07_DELIVERY_AND_QA/ACCEPTANCE_CHECKLIST.md`
- `CHANGELOG_v1.4.md`
- `README.md`

If a listed file is missing, record that fact. Do not silently invent its contents or replace it with a guessed version.

---

## 2. Establish the real project root

The handoff resources and Laravel application are expected to be in the **same root directory** because the ZIP contents were extracted directly into the Laravel project root. Treat the current workspace root as the expected project root, then verify it using filesystem evidence. Do not look for a separate handoff folder.

Find and confirm the actual Laravel project root. Use evidence such as:
- `artisan`
- `composer.json`
- `composer.lock`
- `bootstrap/app.php`
- `routes/`
- `app/`
- `resources/`
- `database/`
- `.env.example`
- frontend build files such as `package.json` and Vite configuration

The handoff folders (for example `00_START_HERE/` and `03_UI_MOCKUPS/`) are resource subdirectories **inside the project root**; they are not the Laravel application itself. The Laravel application indicators and handoff resources should coexist at the same root.

Do not mistake the reference HTML snapshots for the Laravel application. If the current workspace root does not contain the expected Laravel indicators, search parent/sibling locations carefully and explain the discrepancy before proceeding. If multiple candidate Laravel projects exist, inspect them and identify the one that matches RUWAH. Do not arbitrarily select one.

Record:
- The resolved project root (expected to be the current workspace root).
- Confirmation that the handoff resources are extracted directly into that same root.
- The active branch and latest commit, if Git is used.
- The working-tree status.
- The framework and dependency versions.
- The database configuration approach, without exposing secrets.
- The frontend build system and current asset pipeline.

Never print, copy into reports, or expose passwords, API keys, tokens, private keys, session secrets, or other credentials. Do not read or disclose secret values from `.env`; inspect `.env.example` and configuration structure instead.

---

## 3. Perform a continuation audit before editing

Before modifying any code, establish a reliable picture of the current implementation.

### 3.1 Inspect repository history and working state

If Git is available:
- Run status and inspect the current branch.
- Inspect recent commits and commit messages.
- Review diffs and uncommitted changes.
- Inspect stashes only if relevant and without applying them blindly.
- Identify files modified recently.
- Do not reset, clean, checkout over, rebase, amend, or discard existing work without a clear reason and explicit authorisation.

If there is no Git history, use file timestamps, source structure, project logs, TODO markers, and implementation evidence. Treat timestamps as clues, not proof.

### 3.2 Inspect the implementation

Review the actual:
- Laravel routes and route groups.
- Controllers and request validation.
- Models and relationships.
- Migrations and seeders.
- Services and business logic.
- Authentication and authorisation.
- Blade templates or frontend components.
- JavaScript interactions and CSS.
- Product, collection, variant, cart, checkout and order flows.
- Payment and shipping integrations, if present.
- Admin or management functions, if in scope.
- Tests, build scripts, and deployment configuration.

Run safe, non-destructive inspection commands first. Do not run migrations, seeders, destructive database commands, dependency upgrades, or production deployment actions during the initial audit.

### 3.3 Search for evidence of the previous stopping point

Look for:
- TODO, FIXME, XXX and incomplete placeholder implementations.
- Empty methods, temporary stubs and commented-out code.
- Incomplete views or components.
- Routes pointing to missing methods or views.
- Broken imports and missing assets.
- Failed or skipped tests.
- Build errors.
- Browser-console errors, if a browser/testing environment is available.
- Incomplete migration/model/controller relationships.
- Partially implemented UI interactions.
- Notes, logs, task lists, agent transcripts or progress files that are actually present in the workspace.
- Recent edits and incomplete changes in the working tree.

Do not presume that an agent transcript or progress log exists. If it does not exist, reconstruct the state from code and test evidence.

### 3.4 Build a task-status matrix

Create a clear matrix with at least these columns:

| Requirement / Feature | Evidence inspected | Status | Defect or remaining work | Dependencies | Verification method |
|---|---|---|---|---|---|

Use only these status values:
- **Verified complete** — implemented and supported by successful verification.
- **Implemented, not verified** — code exists but behaviour has not been proven.
- **Partially implemented** — some required behaviour is missing.
- **Not implemented** — no meaningful implementation found.
- **Broken** — implementation exists but fails or behaves incorrectly.
- **Blocked** — cannot proceed because a dependency, credential, external service, or decision is unavailable.

A file existing is not enough to mark a feature complete.

### 3.5 Identify the continuation point

Produce a concise but sufficiently detailed audit report containing:
1. What the previous implementation has demonstrably completed.
2. What is partially complete.
3. What is broken.
4. What has not started.
5. The most likely point at which work stopped.
6. The next concrete implementation task.
7. Dependencies and blockers.
8. Risks of changing existing code.
9. Tests/builds that currently pass or fail.

**Do not stop after writing the report.** Once the audit is complete and the next safe task is clear, continue implementation in the same session. The audit is a checkpoint, not the final deliverable.

If there is a genuine ambiguity that could cause destructive changes, preserve the current state and ask one focused question. Otherwise, make a conservative, evidence-based decision and proceed.

---

## 4. Instruction hierarchy and conflict resolution

Use this hierarchy when instructions appear inconsistent:

1. Explicit decisions and constraints in the current project workspace that are demonstrably newer and approved by the user.
2. `RUWAH_Coding_Agent_MASTER_PROMPT_v1.4.md` at the project root.
3. The v1.4 SRS/SDD, project decisions, strict showroom rules and implementation guidelines.
4. The approved single-shelf mockups and asset manifests.
5. The final implementation prompt and phase prompts.
6. The reference website HTML snapshots, as secondary evidence of the original website's content and existing commerce conventions.
7. Your own implementation judgement, only where the sources leave a genuine gap.

Do not resolve a conflict by silently deleting requirements. Record material conflicts and explain the resolution in the continuation audit.

The old multi-shelf/rack design is superseded. It must not be reintroduced as the current showroom.

The reference HTML is not the approved new design. It is provided as a source of reference for existing content, product information, image URLs, navigation, page conventions and useful assets. It must not override the approved RUWAH single-shelf visual direction.

---

## 5. Preserve the approved design and existing functionality

The v1.4 handoff defines the current visual direction. Preserve it.

### 5.1 Approved visual direction

The current showroom is based on:
- A dark, premium RUWAH visual identity.
- One single horizontal floating perfume shelf.
- Warm, subtle shelf illumination and a premium gold-toned treatment.
- Perfume bottles arranged horizontally on the same shelf.
- A prominent centre/active bottle.
- Adjacent bottles visually smaller or recessed.
- Left/right carousel arrows.
- Drag and swipe navigation.
- Four collection filters:
  - All Collections — selected by default.
  - Discovery Series.
  - Cult Series.
  - Wild Series.
  - Signature Series.
- A responsive desktop and mobile experience.
- The approved translucent product-details overlay.
- A blurred and dimmed showroom behind the product overlay.
- The approved fixed mobile bottom navigation (Option A).
- A compact footer that fits the non-scrolling showroom layout.

Use the approved mockups, theme book, strict rules and asset manifest for exact visual interpretation. Do not invent a new design direction or substitute a generic ecommerce template.

### 5.2 Product interaction

The intended interaction must distinguish hover from selection:
- Hover/focus previews the product, bringing it forward and presenting its front where the available product imagery supports that effect.
- Clicking/tapping a product opens its product-details overlay.
- The overlay is translucent; the showroom remains perceptible behind it with blur and dimming.
- The overlay provides the verified product information and relevant purchase controls.
- Closing the overlay restores the showroom and its previous collection/carousel state.
- Mobile must support touch interactions without depending on hover.

Do not make the product overlay merely decorative. Verify that bottle clicks and keyboard-accessible activation actually open it.

### 5.3 Preserve functional scope

The redesign is primarily a UI change. The existing functional scope remains as defined in the original Master Prompt and SRS/SDD.

Do not remove, replace with fake controls, or regress existing functionality such as:
- Product catalogue and product detail data.
- Collection filtering.
- Product variants and available sizes.
- Pricing and stock handling.
- Quantity selection.
- Add to Cart.
- Buy Now and checkout progression.
- Cart updates and persistence.
- Checkout validation.
- Payment integration.
- Shipping/delivery logic.
- Order creation and order status.
- Customer/account functionality, if already in scope.
- Admin/catalogue management, if already in scope.
- Analytics and tracking requirements.

The list above is a preservation reminder, not permission to invent a feature that the SRS does not require. Use the Master Prompt and SRS/SDD as the source of truth for exact scope.

Keep the established technology direction:
- PHP
- Laravel
- MySQL
- Bootstrap 5.3

Do not switch to another backend framework, database, or CSS framework without explicit authorisation. Do not replace the Laravel application with a static HTML mockup.

---

## 6. Continue in small, controlled implementation phases

After the audit, create or update a progress document in the project workspace. Prefer a clearly named Markdown file such as:

`RUWAH_CONTINUATION_STATUS.md`

Include:
- Audit date/time.
- Repository and branch.
- Resource-set version.
- Current project state.
- Completed/partial/broken/not-started matrix.
- Current continuation point.
- Next tasks and dependencies.
- Tests run and results.
- Decisions made.
- Any blocked items.

Do not overwrite an existing progress file without first reviewing and preserving its useful history. If one already exists, append a dated continuation entry or update it carefully.

Then continue using the phases and acceptance criteria in the original resource set. Do not blindly restart Phase 0 implementation if the audit proves that earlier phases have already been completed. Use the phase prompts as guidance, but adapt the starting point to the verified state.

### Recommended execution sequence

**Phase A — Stabilise and understand**
- Complete the audit.
- Confirm the app can be installed or run in the available environment.
- Establish baseline test/build status.
- Fix only critical blockers that prevent safe continuation.

**Phase B — Resume the next incomplete task**
- Choose the earliest incomplete dependency in the implementation plan.
- Complete it without disturbing verified work.
- Update the status matrix and progress file.

**Phase C — Complete remaining implementation**
- Continue in dependency order.
- Keep changes focused and reviewable.
- Avoid unrelated refactors.
- Do not duplicate existing functionality.

**Phase D — Integrate and verify**
- Run relevant automated tests.
- Run migrations only in a safe, authorised development/test database.
- Run frontend production build.
- Test responsive layouts and interactions.
- Test product-to-cart-to-checkout flows to the extent supported by available integrations.
- Check for regressions.

**Phase E — Final handoff**
- Update the acceptance checklist.
- Update continuation status and implementation notes.
- List completed work, known limitations and any external setup still required.
- Provide exact commands to run the application and tests.
- Do not claim that a feature works unless it has been verified.

---

## 7. Safe working rules

These rules are mandatory:

1. **Do not start over.** Continue the existing Laravel project.
2. **Do not overwrite working code just to match your preferred architecture.**
3. **Do not discard uncommitted work.** Inspect and preserve it.
4. **Do not reset the repository or delete files/directories as a shortcut.**
5. **Do not replace real backend functionality with static mock data.**
6. **Do not invent product prices, descriptions, fragrance notes, stock, longevity claims or other catalogue facts.** Use verified source data or clearly identified placeholders during development.
7. **Do not expose credentials or secrets.**
8. **Do not run destructive database commands against an unknown or production database.**
9. **Do not make live payment, customer-email, shipping-label or order actions during testing.** Use sandbox/test modes and test data.
10. **Do not introduce a new package unless it is justified and compatible with the existing application.**
11. **Do not change the agreed technology stack.**
12. **Do not reintroduce the superseded multi-shelf design.**
13. **Do not treat the reference HTML as production-ready source code to copy wholesale.** Audit it and selectively reuse relevant content/assets.
14. **Do not mark tasks complete without verification.**
15. **Do not stop after the initial audit.** Continue implementation unless a genuine blocker or destructive ambiguity requires user input.
16. **Do not ask the user to repeat information already present in the resource set or project.** Inspect first.
17. **Do not claim to have inspected files, run tests, or completed tasks that you have not actually inspected, run, or completed.**

---

## 8. Asset and reference handling

Use the resource set's manifests and guides to locate approved shelf and UI assets.

For the original website reference:
- Inspect the eight provided HTML snapshots.
- Follow `SOURCE_FILE_MANIFEST.md` and `SOURCE_AUDIT.md`.
- Use `IMAGE_ASSET_EXTRACTION_GUIDE.md` for extracting image assets and understanding their source URLs.
- Verify downloaded images and their licences/usage assumptions where possible.
- Keep product image files organised and use meaningful filenames.
- Do not hotlink source URLs as a permanent production strategy unless explicitly approved and technically appropriate.
- Do not assume every image URL is accessible or represents the correct product.
- Do not use old multi-shelf concept imagery as the current shelf asset.

For the approved design:
- Use the transparent shelf asset where appropriate.
- Inspect its dimensions, transparency, and visual fit before integrating.
- Use responsive alternatives or CSS treatment where a desktop asset does not fit mobile.
- Do not stretch or distort product bottles or shelf imagery.
- Keep overlay blur, opacity, stacking order and close behaviour consistent with the approved visual reference.

---

## 9. Verification requirements

Verification must cover both the existing functional application and the new visual experience.

### 9.1 Technical checks
Run the relevant available checks, such as:
- Composer dependency validation.
- Laravel route listing.
- Laravel configuration/cache checks where safe.
- Migration status inspection.
- Automated unit/feature tests.
- Frontend lint/build checks, if configured.
- Production asset build.
- Browser console and network checks, if browser tooling is available.

Do not run commands blindly. Inspect scripts and environment first.

### 9.2 UI and interaction checks
Verify at minimum:
- Desktop homepage renders the single floating shelf.
- Mobile homepage renders a usable responsive single-shelf layout.
- No multi-shelf layout appears in the active design.
- All Collections is selected by default.
- Each of the four collection filters shows the correct products.
- Carousel arrows move the product sequence in both directions.
- Drag/swipe moves products horizontally and visibly.
- Centre/active product is visually prominent.
- Adjacent products are visually recessed.
- Product hover/focus preview behaves appropriately on desktop.
- Product tap/click opens the product-details overlay.
- Overlay is translucent and the background showroom is blurred/dimmed.
- Overlay close restores the prior showroom state.
- Mobile product details are usable without hover.
- Mobile fixed bottom navigation does not cover the shelf, filters, arrows or essential content.
- Compact footer fits the approved non-scrolling layout.
- Keyboard focus and Escape/close behaviour are handled where appropriate.

### 9.3 Commerce checks
Verify the relevant flows against actual implemented services and safe test data:
- Product and variant selection.
- Quantity changes.
- Add to Cart.
- Cart item update/removal.
- Buy Now.
- Checkout form validation.
- Order creation in test/development mode.
- Payment sandbox integration, if configured.
- Order confirmation and status handling.

If a third-party integration cannot be verified because credentials or sandbox access are unavailable, mark it **Blocked** or **Implemented, not verified**. Do not simulate a successful live integration.

---

## 10. User communication and autonomy

Work autonomously where the repository and resource set provide enough information.

Do not ask broad questions such as "What should I do next?" after the audit. Determine the next task from the approved implementation plan and actual project state.

Ask the user only when:
- A required business decision is genuinely absent from all resources.
- A destructive or irreversible operation is being considered.
- A required credential, account permission or external integration is unavailable.
- Two materially conflicting instructions cannot be resolved from the approved hierarchy.

When asking, explain the exact blocker and ask only the minimum necessary question.

Provide concise progress updates at meaningful checkpoints:
- Audit completed.
- Continuation point established.
- Major phase completed.
- Tests/build results.
- Final handoff.

Never imply that work is continuing in the background after your session ends. Leave the progress file sufficiently clear for another agent to continue if your own session is interrupted again.

---

## 11. Required final deliverables

Before concluding, provide:

1. **Continuation audit summary** — what was already done and where work had stopped.
2. **Implementation summary** — what you completed during this continuation.
3. **Files changed** — meaningful list of created/modified files.
4. **Verification report** — tests/builds run, exact outcomes, and anything not verified.
5. **Remaining blockers** — only genuine unresolved items.
6. **Run instructions** — commands and setup steps for the current application.
7. **Updated progress file** — `RUWAH_CONTINUATION_STATUS.md` or the existing equivalent.
8. **Next-agent handoff note** — if anything remains incomplete, state the exact next task and files to inspect.

Do not create a new resource-set version or rewrite the v1.4 handoff merely because you are a new agent. Update project documentation only when implementation changes make it necessary, and preserve the original approved project decisions.

---

## 12. Start now

Follow this exact opening sequence:

1. Treat the current workspace/project root as the location where the handoff ZIP contents were extracted directly. Do not expect a nested `RUWAH_Coding_Agent_Handoff_v1.4/` folder.
2. Confirm that the Laravel application files and handoff resource folders coexist in this root.
3. Read the root-level `RUWAH_Coding_Agent_MASTER_PROMPT_v1.4.md` completely.
4. Read and analyse the full resource set using the required review order in this prompt; resolve every listed path relative to the project root.
5. Inspect the actual repository, Git state, implementation, tests and recent changes.
6. Create the evidence-based continuation audit and task-status matrix.
7. Identify the precise continuation point.
8. Resume the earliest safe, incomplete task and continue implementation.
9. Verify every meaningful change and keep the progress file current.

**Your first objective is to understand the existing state accurately. Your main objective is to finish the approved RUWAH implementation from that state—not to restart it.**

Begin with the Master Prompt now.
