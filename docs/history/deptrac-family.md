# The deptrac family: findings

What was found about the deptrac family that is not a decision; its decisions are [0026](../decisions/0026-the-deptrac-family-shares-layers-via-yaml-imports.md), [0036](../decisions/0036-deptrac-imports-entry-over-the-first-yaml-writer.md) and [0058](../decisions/0058-one-list-writer-for-yaml-and-neon.md).

## Verified 2026-08-28 — a layerless depfile analyses clean

Probed against deptrac 4.7.1: a depfile holding `paths:` and no `layers:` or `ruleset:` at all analyses successfully — exit 0, zero violations, zero uncovered — and still exits 0 under `--fail-on-uncovered`. Uncovered counts classes a declared layer failed to claim, so with no layers declared there is nothing to be uncovered by.

The consequence for an org standard: requiring the tool and running it in a check script imposes no shared layer model on consumers. An org with no architecture worth sharing can still make deptrac a required, running part of the standard and leave every repo's layers to that repo, and the import rule stays available for the day shared layers exist. A repo with no depfile at all still fails loudly, which is the intended nudge rather than a silent pass.
