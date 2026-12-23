# AEH-01 — Global Typography, Palette and Shared UI System

## Context and objective
Apply a consistent RUWAH design system across all affected pages without replacing the approved black/gold brand identity or changing the homepage shelf. The Home Page document is authoritative for final typography choice and suggested scale.

## Owner decisions
- Final fonts: Cormorant Garamond + Manrope. Do not combine EB Garamond or DM Sans with the selected pair.
- Keep official logo artwork.
- Keep black/gold palette; gold is an accent.
- Home Page document palette: `#0B0907` near-black, `#17130F` warm charcoal, `#B99655` antique gold, `#F2EEE7` soft ivory, `#B7AEA2` warm grey, `#80643D` muted bronze. Verify contrast before use.
- Type scale guidance: hero 56–72px desktop / 38–48px mobile; section headings 36–48px / 30–36px; product name 24–32px; body 16–18px line-height 1.5–1.7; nav 12–14px; eyebrow 10–12px; price/size 15–17px. Adapt responsively.

## Steps
1. Audit current font loading, CSS tokens, logo and component styles.
2. Add or consolidate centralized design tokens without unnecessary rewrites.
3. Load fonts using approved/local assets or the project's established method; respect licensing and performance.
4. Apply display/body/numeric roles consistently across homepage, popup, collections, World, Editorial, cart and checkout.
5. Ensure buttons, forms, navigation, filters, cards, headings and footer share consistent spacing, focus and states.
6. Validate WCAG 2.2 AA contrast for normal text (4.5:1) and large text (3:1); adjust muted text if necessary without changing brand direction.
7. Respect reduced motion and visible keyboard focus.

## Guardrails
Do not recolour every element gold. Do not change shelf artwork/geometry. Do not recreate the logo as text. Do not introduce a second UI framework.

## Acceptance criteria
- [ ] Cormorant Garamond + Manrope are the only chosen font families for the intended roles.
- [ ] Tokens are centralized and consistently used.
- [ ] Existing black/gold identity remains recognizable.
- [ ] Contrast and focus states verified.
- [ ] Responsive typography tested at mobile/tablet/desktop widths.
- [ ] Homepage shelf visual geometry is unchanged.
- [ ] No unnecessary dependency or framework added.


## AEH execution contract
- Human defines WHAT; you independently determine HOW.
- Inspect existing code and data before deciding implementation.
- Preserve current working behaviour and user work.
- Plan, implement incrementally, test, debug, document and report evidence.
- Do not ask routine questions. Escalate only a blocking business ambiguity that cannot be resolved from project sources.
- Do not invent product/business facts.
- Record files changed, commands run, tests and outcomes.
