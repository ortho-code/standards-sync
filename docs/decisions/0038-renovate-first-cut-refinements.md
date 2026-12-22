# Renovate: the first cut ships json and json5, and refuses JSONC-lenient content

- **Date:** 2026-08-13
- **Area:** [rules/](../rules/README.md), the renovate family

## Decision

From review of [0037](0037-the-renovate-family-is-next.md):

- **The `.jsonc` rule is deferred.** The jsonc names exist only in the tool's code, not its documentation; the first cut ships the json and json5 rules, and a jsonc rule is a purely additive third per-format member should a real repo bring the need.
  The jsonc candidate names stay in the record regardless: the cross-format design must account for every name that can shadow or be shadowed — a created `renovate.json` outranks an existing `renovate.jsonc`, so creation must not produce dead text.
- **The json rule refuses JSONC-lenient content.** A `renovate.json` carrying comments or trailing commas refuses at plan time — fail-loud over silent tolerance, aligned with upstream's own strictness direction (the json5-in-json fallback is already deprecated) — with a message naming both exits: make the file strict JSON, or rename it to `renovate.json5` where the json5 rule takes over.
  Revisit if comment-carrying `renovate.json` files prove common.
  Mechanically the JSON writer's up-front document validation already refuses non-JSON; the design phase owes only the tool-named message.
