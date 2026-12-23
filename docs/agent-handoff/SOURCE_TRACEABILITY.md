# RUWAH Fragrances — v2.0 Source Traceability Matrix (`AEH-00`)

| Requirement Area | Authoritative Source | Target Task | Provenance / Constraint |
| --- | --- | --- | --- |
| Typography: Cormorant Garamond + Manrope, type scale | `Home Page.docx` (Final Font Choice & Scale) | AEH-01 | Do not mix EB Garamond or DM Sans; keep SVG logo artwork |
| Palette: `#0B0907`, `#17130F`, `#B99655`, `#F2EEE7`, `#B7AEA2`, `#80643D` | `Home Page.docx` §4 + WCAG 2.2 AA | AEH-01 | Gold is an accent only; verify >=4.5:1 / >=3:1 contrast |
| Desktop Nav: `Home · Collections · World of RUWAH · Editorial · Connect` | `AEH_MASTER_PROMPT.md` §4 + `Home Page.docx` | AEH-02 | `Editorial` opens Scent Stories blog; no separate future Editorial page |
| Homepage Hero Copy (`THE RUWAH SHOWROOM`, `Ruwah Fragrances`, supporting line, instruction) | `Home Page.docx` | AEH-02 | Keep hero layout & shelf geometry locked |
| Homepage Below-Product Metadata (name, price, main notes, audience) | `Home Page.docx` + Live DB (`products`, `fragrance_notes`, `product_variants`) | AEH-02 | Dynamic per active bottle; never reuse generic notes |
| Footer Links & Closing (`Presence, Refined. \| © 2026 RUWAH FRAGRANCES`) | `Home Page.docx` + `config/ruwah.php` | AEH-02 | 7 links: Shipping & Delivery, Returns & Exchange, FAQs, Contact, Instagram, WhatsApp, Email |
| Homepage Popup Layout & `Read Reviews` in-place toggle | `Home Page.docx` (`image1.png`) + `AEH-03` | AEH-03 | No reload/URL change; left gallery stays visible; controlled scroll; placeholder reviews clearly labelled |
| Collections Page & Product Detail Layout | `03_VISUAL_REFERENCES/01_ALICE_SCENTS_COLLECTION_PRODUCT/01–06` + Live DB | AEH-04 | Layout inspiration only; 4-col max desktop grouped by RUWAH series; RUWAH data/assets only; no "Dark Raven" |
| World of RUWAH Page Copy & Section Order | `The World of RUWAH Content_Guide.docx` | AEH-05 | Exact section order & centered gold quote; zero invented founder claims |
| Editorial / Scent Stories Blog Page | `03_VISUAL_REFERENCES/02_SCENT_STORIES_EDITORIAL_BLOG/07–08` + `AEH-06` | AEH-06 | Wide rectangular featured image; 2–3 original draft posts; `Explore More` at bottom with single-row tags + filter |
| Checkout & Manual Bank Transfer Visuals + Security | `Home Page.docx` (`image2.png`) + `AEH-07` + `config/ruwah.php` | AEH-07 | COD unchanged; env-configured bank details; private proof storage; manual approval required |
| Size Variants (15 ml / 50 ml where present) | `AEH-08` + Live DB (`product_variants`) | AEH-08 | Show only real DB variants; never invent 15/50 ml prices; test multi-variant propagation end-to-end |
| Historical Reference | `04_REFERENCE_WEBSITE_SOURCE/HTML_PAGE_SNAPSHOTS/01–08` | AEH-00 | Confirmed present; read-only historical evidence |
