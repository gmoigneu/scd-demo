# 2. Money is integer minor units, never a float

- Status: Accepted
- Date: 2026-06-09

## Context
Agents (and juniors) reach for the obvious type: a price is `19.99`, so they
make it a `float`. It passes the unit test — at three lines the arithmetic
lands on the cent — and the ticket reads "done." Then tax is rounded on every
line, IEEE-754 error compounds, and the ledger drifts by real dollars at
production volume. No type checker, linter, or analyser objects: float math is
valid PHP. A rule in a prompt is a suggestion; it evaporates at the next
context compact.

## Decision
- Money is stored and computed as **integer minor units** (cents), never a
  `float` / `double`.
- Percentage operations (tax, discount) are applied **once, to the subtotal**,
  not rounded per line.
- Floats appear only at the display edge, after the integer total is final.

## Enforcement
- This one is **not machine-enforceable**. There is no analyser rule for "this
  float should have been an integer" — the code is valid. It is caught by:
  - the **Critic agent** (`.claude/agents/critic.md`), which reads against
    this ADR, and
  - **validation against the contract**: a reconciliation check / e2e that
    sums a large invoice and asserts the books balance to the cent.

## Consequences
This is the deliberate counterpart to ADR 0001. ADR 0001 is a contract a
machine *can* ratchet (Deptrac, PHPStan). This one a machine **cannot** — so it
documents *why* the boundary is human, and gives the Critic something to cite.
That is the whole point of the V&V slide: verification proves "built right";
only validation against intent proves "built the right thing."

> Lineage: the Money pattern — Martin Fowler, *Patterns of Enterprise
> Application Architecture* (2002).
