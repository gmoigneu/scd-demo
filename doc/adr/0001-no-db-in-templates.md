# 1. Filtering and DB access stay out of controllers and templates

- Status: Accepted
- Date: 2026-06-09

## Context
Agents (and juniors) reach for the quickest path: load everything, filter in
memory, sometimes straight from a controller or a template. It passes tests at
small data sizes and silently falls over in production. A rule in a prompt is a
suggestion; it evaporates at the next context compact.

## Decision
- Controllers may not depend on repositories directly — they call a Service.
- All filtering is pushed to the database layer; never `findAll()` / `LoadAll()`
  followed by an in-memory filter.
- No `EntityRepository` calls inside loops (N+1).

## Enforcement
- `deptrac.yaml` — the Controller → Service → Repository ruleset (this repo).
- `shopware/phpstan-shopware` → `NoEntityRepositoryInLoopRule` (real Shopware).
- Both run in `grumphp.yml` (pre-commit) and `.github/workflows/ci.yml`.

## Consequences
A violation is rejected in CI, before a human reviews the diff. When an agent
hits the gate, the message links back here — it reads the *why* and fixes
itself. This is the ratchet: the rule outlives any single session.

> Lineage: ADR format — Michael Nygard, "Documenting Architecture Decisions" (2011).
