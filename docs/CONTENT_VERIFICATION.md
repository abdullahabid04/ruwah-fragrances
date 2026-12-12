# RUWAH — Content Verification

Status legend: **Verified-source** = directly observed in owner-supplied snapshots or current public product pages; **Pending owner confirmation** = sourced but must be confirmed before production; **Not provided** = deliberately absent; **Not implemented** = observed but excluded.

## Products

| Field | AURA | FORGE | IGNITE | PRIME | VOGUE | Discovery Set | Curated Set |
|---|---|---|---|---|---|---|---|
| Name | Verified-source | Verified-source | Verified-source | Verified-source | Verified-source | Verified-source | Verified-source |
| Collection | Wild Series | Vintage Series | Signature Series | Vintage Series | Wild Series | Discovery Set | Cult Series |
| Price (PKR) | 3,800 (pending) | 3,800 (pending) | 4,800 (pending) | 4,800 (pending) | 4,800 (pending) | 1,600 (pending) | 6,000 (pending) |
| Tagline | Verified-source ("Refined, elegant, and timeless.") | Verified-source ("Bold, grounded, and dependable.") | Verified-source ("Confident, magnetic, and unforgettable.") | Verified-source ("Driven, disciplined, and ambitious.") | Verified-source ("Modern, expressive, and distinctive.") | Not provided | Not provided |
| Description | Verified-source (live product page) | Verified-source (live product page) | Verified-source (live product page) | Verified-source (live product page) | Verified-source (live product page) | Verified-source (live product page) | Verified-source (live product page) |
| Key notes | Verified-source: Pear Blossom, Gardenia, Jasmine, Frangipani, Brown Sugar, Patchouli | Verified-source: Bergamot, Pepper, Lavender, Vetiver, Ambroxan, Cedar | Verified-source: Tobacco Leaf, Vanilla, Tonka Bean, Cacao, Dried Fruits | Verified-source: Bergamot, Pineapple, Blackcurrant, Birch, Oakmoss, Musk | Verified-source: Lavender, Orange Blossom, Jasmine Sambac, Vanilla, Cedarwood, Musk | Not applicable (set) | Not applicable (set) |
| Longevity | Verified-source: 6–8 Hours | Verified-source: 8–10 Hours | Verified-source: 08–10 Hours | Verified-source: 8–10 Hours | Verified-source: 8–10 Hours | Not provided | Not provided |
| Best for | Verified-source: Daytime, Brunch, Spring & Summer, Special Occasions | Verified-source: Daily Wear, Office, Casual Outings, Evening | Verified-source: Evening Wear, Winter, Formal Occasions, Date Nights | Verified-source: Office, Daily Wear, Business Meetings, All Seasons | Verified-source: Office, Evening, Parties, All Seasons | Verified-source: Finding Your Signature, Exploring the Collection, Travel, Gifting | Verified-source: Personal Collection, Gifting, Couples, Exploring the House |
| Designed for | Women | Men | Unisex | Men | Women | Men, Women, Unisex | Everyone |
| Variant / size | Not provided → single "Standard" variant | same | same | same | same | same | same |
| SKU | Not provided → generated dev SKU `RUW-AURA-STD` etc. | same | same | same | same | same | same |
| Stock | Listing class `instock`; quantity unknown → untracked `in_stock` | same | same | same | same | same | same |
| Images | Verified-source packshot + box shot | same | same | same | same | Testers image | Ambiguous `FOR-HIM` image |
| DNA comparison line | Observed live; **not implemented** | Observed; not implemented | Observed; not implemented | Observed; not implemented | Observed; not implemented | — | — |

## Editorial / brand copy

| Copy | Status | Use |
|---|---|---|
| "Presence Redefined" | Verified-source (title/slogan) | Header/hero |
| "The Fragrance you wear Speaks before you do." | Verified-source (home) | Showroom intro |
| "Curated by you. Defined by Presence." | Verified-source (home) | Showroom supporting line |
| "The Collection — Five Identities. One World." | Verified-source (home) | Cabinet caption |
| AURA/FORGE/IGNITE/PRIME/VOGUE identity lines | Verified-source (home) | Product taglines |
| "Your fragrance is your message, your scented slogan." — Maurice Roucel | Verified-source (home) | Omitted to avoid quoting clutter; may be added |
| "Lasting Performance / Nationwide Delivery / 07-Day Assurance" | Verified-source (home) | **Not implemented** in footer; shipping/returns policy unconfirmed |
| The World of Ruwah story copy | Verified-source (page) | `/the-world-of-ruwah` |
| Connect contact details | Verified-source (page) | `/connect`, footer |

## Operational facts

| Fact | Value | Status |
|---|---|---|
| General email | info@ruwahfragrances.com | Verified-source |
| Sales email | sales@ruwahfragrances.com | Verified-source |
| WhatsApp | +92 309 5021205 | Verified-source |
| Response window | 24–48 hours | Verified-source |
| Hours Mon–Fri | 10:00–20:00 PKT | Verified-source |
| Hours Saturday | 14:00–22:00 PKT | Verified-source (Connect); home footer differs → pending |
| Instagram / TikTok / Facebook | Links exist in snapshot | Verified-source, exact URLs not extracted for production |
| Payment methods | Cash on Delivery + manual Bank Transfer | Verified — COD from v1.4 scope; Bank Alfalah details from the owner reference (v1.5) |
| Shipping rates/zones | Unknown | Not provided |
| Taxes | Unknown | Not provided |
| Return/exchange policy | Unknown | Not provided |
| Privacy/terms | Unknown | Not provided |

## Explicitly not implemented

- "Choose Any 2 Fragrances for PKR 6,000" bundle rule — no eligibility/stock rules supplied.
- "Choose Any 3 Fragrances for PKR 1,600" — contradicts Discovery Set listing; owner confirmation required.
- "Get Rs. 500 Off on Prepaid Orders" — no prepaid integration or discount rules.
- 30/50/100 ml size variants from mockups — illustrative, not real catalogue data.
- Fragrance-note images (lime, lavender, amber) from mockups — generated/illustrative, not used.
- Customer reviews/ratings — snapshot star ratings exist, but no review records or moderation data were supplied. Not displayed.
- "Journal" and policy pages — no content supplied.
- "Free shipping" or delivery promises — not provided.

## Seed provenance fields

Every seeded product stores `source_url`, `source_reference` (WooCommerce product ID where observed) and `data_confidence = 'source_observed_pending_owner_verification'`. Variants store `data_confidence` implicitly through the product; stock quantity is `null` (untracked).

## v1.4 implementation note (2026-11-30)

The normal seeder still creates exactly one “Standard” variant per product with `volume_ml = null`; no real size/volume catalogue was supplied. Multi-variant selection is implemented for future verified data. Browser QA used a second AURA variant and modified stock states only in the isolated SQLite QA database. Those fixtures are test-only and must not be published or copied into the production catalogue. Discovery Set and Curated Set taglines remain `null` because no product-specific set copy was verified.

## v1.5 owner-media verification (2026-12-10)

The v1.5 upload added media for seven named products plus three unnamed attar bottles. Media was mapped by product name/slug only; **no catalogue fact was inferred from a filename or from packaging artwork**.

| Item | Status | Evidence |
|---|---|---|
| AURA media pair | Verified — mapped to the existing AURA record | `08_PRODUCT_ASSETS/PRODUCT_ASSET_MAPPING.md` + owner upload |
| IGNITE media pair | Verified — mapped to the existing IGNITE record | same |
| VOGUE media pair | Verified — mapped to the existing VOGUE record | same |
| PRIME media pair | Verified — mapped to the existing PRIME record | same |
| GHOST media pair | Media verified, **catalogue data not provided** | staged only; not seeded |
| BLIND media pair | Media verified, **catalogue data not provided** | staged only; not seeded |
| SHADE media pair | Media verified, **catalogue data not provided** | staged only; not seeded |
| 3 attar images | **Names unverified** | not derived, not seeded |
| FORGE media | No v1.5 media supplied | existing v1.4 source media retained |
| Discovery Set / Curated Set media | No v1.5 media supplied | existing v1.4 source media retained |

Consequences deliberately not applied:

- GHOST, BLIND and SHADE are **not** new products. Adding them would require price, notes, collection assignment, SKU, volume and stock — none of which were supplied.
- No price, volume, stock, note, collection or claim was edited to match the new imagery.
- PRIME's collection remains the source-observed `Vintage Series` even though `Vintage` is not one of the five mandated top-level filters; the filter list was not changed. PRIME therefore surfaces under "All Collections" only. This remains an owner decision.

## Bank transfer payment details (v1.5)

| Fact | Value | Status |
|---|---|---|
| Bank | Bank Alfalah | Verified — owner reference screenshot |
| Account title | SHUJA UR REHMAN | Verified — owner reference screenshot |
| Account number | 09561006807744 | Verified — owner reference screenshot |
| Account type / branch / IBAN | Not provided | Deliberately absent |
| Proof retention period | Not provided | Configurable; unset means "retain until owner sets a policy" |
| Reviewer identity / roles | Not provided | Recorded as a free-text `reviewer` value on the CLI |

Bank values live in `config/ruwah.php` (`payments.bank_transfer`) with env overrides documented in `.env.example`. They are never hardcoded in Blade views, JavaScript or public assets. No card gateway, bank API, or automated reconciliation is implemented — verification is manual by design.
