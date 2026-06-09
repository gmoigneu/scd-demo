# Bet 0001 · Loyalty points

- Status: Active
- Appetite: 2 weeks
- One-way door: no

## Hypothesis
Points awarded on every order lift repeat purchases.

## Signal (validates)
Repeat-purchase rate — **not** points issued.

## Guardrail
No retroactive backfill; points accrue from launch on order-placed only.
Liability must reconcile with revenue.

> Validation evidence for this Bet is the e2e in
> `tests-e2e/loyalty-points.spec.ts`: it asserts the Signal (points appear on
> the dashboard after an order). No video of it passing, no review.
