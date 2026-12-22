# The roadmap is a folder of numbered items

- **Date:** 2026-12-22
- **Area:** [roadmap/](../roadmap/README.md)

## Decision

The single `roadmap.md` became `roadmap/`: one numbered file per item, an index grouped as before, and a `done/` folder a finished item moves to with its index line.
A new item takes the number after the highest in `roadmap/` and `roadmap/done/`.

## Why

An item gets a stable link that survives its title changing, and finishing one moves its text instead of deleting it.

## Turned down

- The single page: links pointed at the whole page because its entries had no stable anchors, and a finished entry was cut, leaving only the history entry that built it.
