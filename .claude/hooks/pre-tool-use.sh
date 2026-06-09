#!/usr/bin/env bash
# Denial gate: shift enforcement from "instructions in the prompt" (ignorable)
# to "code in the environment" (cannot be). Agents try to `git push` to skip
# review — they can't here. The enforced gate is grumphp.yml; this is the
# minimal illustration of the principle.
set -euo pipefail

if [[ "${TOOL:-}" == "Bash" && "${COMMAND:-}" =~ git[[:space:]]+push ]]; then
  echo "Blocked: use 'submit-pr', which runs verification (grumphp + deptrac) first." >&2
  exit 1
fi

exit 0
