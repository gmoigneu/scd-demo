# AGENTS.md

> A pilot's checklist, not a style guide. Under 60 lines on purpose.
> Every line below was earned by a specific thing that went wrong.
> ( `ln -s AGENTS.md CLAUDE.md` — one source of truth for every tool. )

## Judgment Boundaries
The only thing this file should own: judgement no tool can enforce.

**NEVER (hard limits):**
- Never weaken or delete a test or gate to make the build pass.
- Never add a Composer/npm dependency without discussion.
- Never guess on an ambiguous spec — stop and ask.

**ASK (human-in-the-loop triggers):**
- Ask before running a database migration.
- Ask before deleting files.

**ALWAYS (proactive judgement):**
- Explain your plan before writing code.
- Say what you didn't verify — never report unverified work as done.
- Money is integer minor units, never a float; apply tax/discount once on the
  subtotal. No analyser can enforce this — see `doc/adr/0002-money-is-integer-cents.md`.

## The decision rule (before adding any line here)
```
Can a linter/formatter enforce it?  → tool config (ecs.php), not this file
Can a CI gate enforce it?           → the pipeline (.github/workflows), not this file
Can a hook enforce it?              → the hook (grumphp.yml), not this file
None of the above?                  → this file is the right home
```
Why it matters: LLM-generated context files *reduce* task success while raising
inference cost 20%+ (Gloaguen et al., 2026). Point at the authority; don't
restate what a tool already enforces.

## Toolchain (point, don't describe)
| Action | Command | Authority |
|--------|---------|-----------|
| Lint   | `vendor/bin/grumphp run` | see `grumphp.yml` |
| Types  | `vendor/bin/phpstan analyse src` | see `phpstan.neon` |
| Arch   | `vendor/bin/deptrac analyse` | see `deptrac.yaml` |
| Test   | `vendor/bin/phpunit` | unit tests in `tests/` |
| E2E    | `npx playwright test` | `@shopware-ag/acceptance-test-suite` |

## Architecture (enforced, not requested)
- Controllers may not touch repositories directly — go through a Service.
  Enforced by `deptrac.yaml`. See `doc/adr/0001-no-db-in-templates.md`.
- No `EntityRepository` calls inside loops (N+1). Enforced by PHPStan
  (`shopware/phpstan-shopware` → `NoEntityRepositoryInLoopRule`).
