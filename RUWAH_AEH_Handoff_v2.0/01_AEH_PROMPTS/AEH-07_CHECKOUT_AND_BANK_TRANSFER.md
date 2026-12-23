# AEH-07 — Checkout Visual Update and Secure Manual Bank Transfer

## Objective
Update checkout UI using the supplied checkout reference direction and implement the approved manual bank-transfer path as an addition. Existing Cash on Delivery remains unchanged.

## Required flow
1. Customer chooses Bank Transfer.
2. Display configured bank details, order reference and server-calculated payable amount.
3. Customer completes transfer externally.
4. Customer uploads proof/receipt.
5. Payment/order enters `awaiting_manual_verification` (or the existing equivalent status).
6. Authorised admin reviews proof and approves/rejects. Only approval marks payment paid and permits fulfilment.

## Security/data rules
- Bank details are configurable through secure admin/configuration and never hardcoded in templates, JS, committed files or prompts.
- Proof files stored on private/non-public storage. Access only through authorised admin routes with policy checks.
- Validate file type, size, ownership, order association and upload errors. Generate safe storage names.
- Calculate payable amount server-side; ignore client-supplied amount/status.
- Uploading proof never means payment succeeded. No automatic paid status.
- Do not add a card gateway or automated bank API.
- Do not expose account credentials in public pages beyond the configured details intended for customer transfer.

## Steps
1. Map current checkout stages, COD path, payment/order statuses and admin verification UI.
2. Define backward-compatible payment method/status changes only where necessary.
3. Add configuration/admin management for bank details using existing patterns.
4. Add checkout bank-transfer details and proof upload.
5. Add pending-review admin queue, secure proof viewing, approve/reject and audit trail.
6. Keep COD code path unchanged; compare before/after and regression test.
7. Add security tests for private file access and unauthorised approval.

## Acceptance criteria
- [ ] Checkout visuals match RUWAH design system and supplied layout intent.
- [ ] COD behaviour and existing order outcomes unchanged.
- [ ] Bank details are configurable, not hardcoded.
- [ ] Amount/order reference are server-derived.
- [ ] Proof upload is validated and privately stored.
- [ ] Upload creates pending manual review, never paid.
- [ ] Only authorised admin can approve/reject.
- [ ] Approval/rejection is auditable and fulfilment gating is correct.
- [ ] Customer cannot access another order's proof; public storage URL does not expose proof.
- [ ] Tests cover valid/invalid upload, pending state, admin actions and access denial.


## AEH execution contract
- Human defines WHAT; you independently determine HOW.
- Inspect existing code and data before deciding implementation.
- Preserve current working behaviour and user work.
- Plan, implement incrementally, test, debug, document and report evidence.
- Do not ask routine questions. Escalate only a blocking business ambiguity that cannot be resolved from project sources.
- Do not invent product/business facts.
- Record files changed, commands run, tests and outcomes.
