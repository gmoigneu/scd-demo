# DEMO.md — the live agent demo (≈3–4 min)

The harness around the agent catches a bug **every machine gate misses**.
Verification (machine) is green; Validation (judgment, via the Critic + the
reconciliation check) is what catches it.

> Agent tool is yours (pi + your model). Everything here is tool-neutral —
> wherever you see `「agent: …」`, run that prompt in your agent. pi reads
> `AGENTS.md` natively, so the context loads on its own.

## The two states

| Branch | invoice feature | Gates | `bin/bench.php` |
|--------|-----------------|-------|-----------------|
| `main` | *not present* (baseline) | green | n/a |
| `demo/invoice-tax` | **adds** `invoiceTotal()` in floats (the bug) | **green** | **NOT RECONCILED** ($82.50 @ 100k) |

`demo/invoice-tax` is "the PR yesterday's agent shipped" — **one additive commit** on top of `main`. `git diff main...demo/invoice-tax` is the whole PR (and the bug). The correct fix lives nowhere in git; the agent writes it live (answer key at the bottom of this file).

## Before you go on stage
- PHP 8.4 present; `vendor/` present (run `composer install` once, never live).
- Big terminal font; window wide enough that the bench table doesn't wrap.
- Record this whole run once as the Wi-Fi/laptop fallback (see hand-off below).
- Start parked here: `git switch demo/invoice-tax`

## The run

**Beat 0 — "this PR passes everything. Ship it?"**
```bash
git switch demo/invoice-tax
vendor/bin/phpstan analyse src    # OK
vendor/bin/phpunit                # OK
vendor/bin/grumphp run            # green (lint/types/arch bundle)
```

**Beat 1 — the Critic catches it _(live agent)_**
```
「agent: review the diff on this branch using doc/critic-review.md」
```
Expect **NOT READY TO MERGE**, citing `doc/adr/0002` + the `doc/bets/0002`
Guardrail, impact "$82.50 off at 100k", with a remediation. Say it out loud:
*every gate was green — verification passed. The Critic, validating against the
written contract, is what caught it.*

**Beat 2 — the fix _(live agent)_**
```
「agent: apply the Critic's remediation. Rewrite src/Service/InvoiceTotaller.php
so invoiceTotal() sums in integer minor units (cents) and applies tax once on
the subtotal, returning dollars only at the display edge. Keep the public
signature. Then run `php bin/bench.php` and confirm it reports "Reconciled".」
```

**Beat 3 — proof**
```bash
php bin/bench.php                 # drift $82.50 → $0.00, "Reconciled."
vendor/bin/phpunit                # still green
```
Punchline: *same green gates throughout. The books only balance once a human's
contract — not the machine — was enforced.*

## Reset between rehearsals
The agent edited files on the branch. To restore the buggy starting state:
```bash
git switch demo/invoice-tax && git reset --hard origin/demo/invoice-tax && git clean -fd src
```

## Recorded-fallback hand-off
If the live agent stalls, cut to the recording **at Beat 1** (the Critic
verdict) — Beats 0 and 3 are plain commands you can always run live. The
recording should show: green gates → Critic NOT READY TO MERGE → fix → bench
Reconciled.

## What proves what
- **Verification (machine):** `phpstan`, `phpunit`, `grumphp` — green on the bug.
- **Validation (judgment):** `doc/critic-review.md` reading `doc/adr/0002` +
  `doc/bets/0002`; and `bin/bench.php`, a manual reconciliation oracle that is
  **never a CI gate** (if it were, the machine would have caught it).

## Answer key — the fix the agent should land
Not committed anywhere (the agent derives it live). Keep this for rehearsals and
the recorded fallback. After applying, `php bin/bench.php` reports "Reconciled."

```php
public function invoiceTotal(array $lines): float
{
    $subtotalCents = 0;
    foreach ($lines as $line) {
        $subtotalCents += $line['unit_price_cents'] * $line['qty'];
    }
    $totalCents = $subtotalCents + (int) round($subtotalCents * self::TAX_RATE);

    return $totalCents / 100; // integer minor units; float only at the display edge
}
```
