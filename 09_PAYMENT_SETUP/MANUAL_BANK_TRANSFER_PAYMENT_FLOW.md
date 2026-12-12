# Manual Bank Transfer Payment Flow — v1.5

**Owner-provided reference:** `09_PAYMENT_SETUP/REFERENCE/BANK_TRANSFER_DETAILS_OWNER_REFERENCE.webp`

## Payment methods
The checkout must offer the existing Cash on Delivery (COD) option and an additional manual bank-transfer option. Inspect the current payment implementation first and extend it with the smallest compatible change.

### A. Cash on Delivery
- Preserve the current COD checkout and order flow exactly.
- Do not show bank account instructions or payment-proof upload for COD.
- Do not make COD depend on payment screenshot submission.
- Keep current COD validation, shipping, order status, notifications and admin workflow unless the repository proves a defect that requires owner approval.

### B. Bank Transfer (manual online payment)
This is a manual bank-transfer workflow, not a card gateway or an instant bank API integration.

Recommended flow:
1. Customer completes the existing checkout details and selects **Bank Transfer** (or the current site's equivalent manual online-transfer label).
2. Customer submits checkout. Create the order in a clearly non-fulfilment status such as `awaiting_payment_proof` / `pending_payment_proof`, using the project's existing status conventions where possible.
3. Show a dedicated payment-instructions/proof page for that order. Display:
   - Order reference.
   - Exact amount due and currency.
   - Bank name: Bank Alfalah.
   - Account title: SHUJA UR REHMAN (match the owner reference exactly).
   - Account number: transcribe from the owner-supplied reference image; double-check every digit.
   - Clear instructions to transfer the exact amount and upload a payment receipt/transaction screenshot.
   - A visible note that the order will not be processed until payment proof is received and the payment is verified.
4. Require a payment-proof upload before the customer can submit the proof step. Accept only explicitly allowed formats (recommended JPEG, PNG, WebP; PDF only if the existing system can safely preview/store it). Enforce a conservative size limit (e.g. 5 MB, configurable).
5. Store proof files on a **private** storage disk/path, not in a publicly browsable directory. Use random server-generated filenames, validate MIME/content server-side, prevent executable uploads, protect the route with order ownership/authorisation, CSRF and rate limits.
6. After a valid upload, set the order/payment state to `payment_under_review` (or the closest existing status) and show the customer a submission acknowledgement. Do not mark it paid automatically.
7. An authorised admin reviews the proof against the bank receipt and order amount. Only after manual verification may the admin mark the payment as verified/paid and allow normal fulfilment to proceed.
8. Record reviewer, timestamp, decision and any rejection reason in an auditable way. If rejected, let the customer know how to resubmit without creating duplicate orders or losing the original order reference.

## Payment status semantics
Use existing enums/statuses if present; do not create a parallel order-status system unnecessarily. The following semantic states must be representable:
- Awaiting proof upload.
- Proof submitted / awaiting manual verification.
- Verified / paid.
- Rejected / proof needs resubmission.
- COD order following the existing COD path.

A screenshot upload is evidence submitted by the customer, not proof that the transfer has cleared. Never auto-confirm payment based only on image upload.

## Configuration and security
- Bank details must be configurable through the project's established secure configuration/admin settings mechanism. Do not hardcode account details into Blade templates, JavaScript, or public source files.
- Use environment/config placeholders for deployment. Do not commit private `.env` values.
- The owner reference image is the source of truth for account title/number. Verify every digit against it.
- Do not log uploaded proof contents, account details unnecessarily, or customer financial data.
- Limit access to proof images to the customer who owns the order and authorised admin/review roles.
- Define a retention/deletion policy consistent with the site's business/legal requirements; leave retention period as an owner decision if not already documented.

## UI requirements
- Keep the existing RUWAH visual design. Use the matte-black theme and existing gold/ivory typography.
- This is a dedicated checkout/payment step, not a new showroom redesign.
- Make the bank details easy to read and copy.
- Show a clear upload control, selected filename, preview where safe, validation messages, upload progress and submission state.
- Mobile upload must work with camera/gallery file selection.
- Do not ask COD customers for proof.
- Do not claim "payment successful" until verified by an authorised reviewer.

## Minimum acceptance tests
- COD checkout remains unchanged and never requires proof upload.
- Bank transfer selection displays the bank-instructions/proof page.
- Correct order reference and server-calculated amount are shown.
- Bank details are loaded from configuration/settings.
- Missing proof cannot be submitted.
- Invalid MIME, oversized and executable files are rejected.
- Valid proof is stored privately and linked to the correct order.
- Customer cannot view another customer's proof or order.
- Uploading proof changes status to awaiting review, not paid.
- Admin can approve/reject with an audit trail.
- Rejected proof can be resubmitted safely.
- Fulfilment cannot begin while bank payment is unverified.
- Existing cart, COD, order and checkout regression tests pass.
