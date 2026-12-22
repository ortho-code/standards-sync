# Rules fold in declaration order

- **Date:** 2026-07-15 (R0, open choice 2)
- **Area:** [architecture.md](../architecture.md), the fold

## Decision

Rules can share a file.
The fold runs in declaration order (rule-set composition order, matching the block engine's later-wins precedence).
Idempotent rules on disjoint concerns make order irrelevant; where rules genuinely overlap, declaration order is the deterministic tiebreak.

## Why

A global integer priority is the known pain point of the prior art.

## Turned down

- A priority integer.
- A dependency graph.
