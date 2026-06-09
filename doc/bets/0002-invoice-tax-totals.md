# Bet 0002 · Tax-accurate invoice totals

- Status: Active
- Appetite: 2 weeks
- One-way door: no
- Feature: `App\Service\InvoiceTotaller::invoiceTotal()`

## Hypothesis
Itemized invoices that show tax per order cut billing-dispute tickets —
customers trust a total they can check line by line.

## Signal (validates)
Billing-dispute tickets per 1,000 orders — **not** "invoices rendered."
Target: −30% within one billing cycle.

## Guardrail
The ledger must reconcile to the cent. Money is held in **integer minor units**,
tax is applied **once, on the subtotal**, and never computed in floats
(see `doc/adr/0002-money-is-integer-cents.md`). If finance cannot reconcile
invoices against revenue, the Bet is off — ship nothing.

> A requirement would say "build an invoice total." This Bet says what we
> believe (disputes fall), how we'll know (the Signal), and the line we won't
> cross (the Guardrail). The Guardrail is what the Critic and `bin/bench.php`
> check against.
