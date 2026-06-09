# scd-demo — the agentic harness, made runnable

A small standalone repo for the SCD masterclass **live agent demo**: an invoice
feature where every machine gate is green and the code is still wrong. The
harness around the agent — the Bet's Guardrail, the ADR, the Critic — is what
catches it. **Start at [`DEMO.md`](DEMO.md).**

> Shopware/PHP-flavoured. The configs are real tools (PHPStan, Deptrac, GrumPHP,
> Playwright/ATS). It is intentionally *not* a booted Shopware kernel — it runs
> representative `src/` classes so the gates produce real green without a full
> install.

## The point

`InvoiceTotaller::invoiceTotal()` holds money in `float` and rounds tax per line.
That is valid PHP — **no** analyser can flag it (there is no rule for "this
should have been an integer"). It reconciles at 3 lines and drifts to **$82.50
at 100k**. Verification (types, tests, lint, arch) stays green; only validation
against the contract catches it.

| Branch | `invoiceTotal()` | Gates | `bin/bench.php` |
|--------|------------------|-------|-----------------|
| `main` | *no invoice feature yet* (baseline) | green | n/a |
| `demo/invoice-tax` | **adds** `invoiceTotal()` in floats (the bug) | **green** | **NOT RECONCILED** ($82.50 @ 100k) |

`demo/invoice-tax` is one additive commit on top of `main` — `git diff main...demo/invoice-tax` is the PR. The correct fix isn't in the repo; the agent writes it live (reference in `DEMO.md`).

## Run it

```bash
git switch demo/invoice-tax

# The gates — all green on the bug (verification)
vendor/bin/phpstan analyse src    # OK
vendor/bin/phpunit                # OK
vendor/bin/deptrac analyse        # OK (architecture clean)
vendor/bin/grumphp run            # OK (the pre-commit bundle)

# The reconciliation check — NOT a gate (validation)
php bin/bench.php                 # NOT RECONCILED: $82.50 drift at 100k
#   lines      shipped total   exact (oracle)   drift
#   3          $64.92          $64.92           +0.00
#   100        $2,164.00       $2,163.92        +0.08
#   10,000     $216,400.00     $216,391.75      +8.25
#   100,000    $2,164,000.00   $2,163,917.50    +82.50
```

`composer install` once if `vendor/` is missing.

## The artifacts that make it work

- `doc/bets/0002-invoice-tax-totals.md` — the Bet; its **Guardrail** is the money contract.
- `doc/adr/0002-money-is-integer-cents.md` — the contract the Critic cites.
- `AGENTS.md` — judgment no tool can enforce (loaded natively by pi).
- `doc/critic-review.md` — the tool-neutral Critic prompt (Claude form in `.claude/agents/critic.md`).
- `bin/bench.php` — an independent integer-cents reconciliation oracle. **Never a CI gate.**

## Monday-morning handout
Clone it, run the gates green, run `bin/bench.php` red, and hand the Critic the
diff. Judgment in `AGENTS.md`, the contract in `doc/adr/`, the Bet in
`doc/bets/`, an adversarial reviewer in `doc/critic-review.md`.
