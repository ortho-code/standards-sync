# Enforce over silence: the PHPStan floor creates on absence and always writes

- **Date:** 2026-08-04
- **Area:** [rules/](../rules/README.md), the PHPStan family

## Decision

Partly replaces [0017](0017-phpstan-min-level-reads-only-what-is-written.md).
Decided during the psalm family's design (the doctrine emerged there — see [0031](0031-psalm-two-rules-enforcement-without-abstention.md) — and was applied here first, deliberately: the family's existing behaviour catalog turns every consequence into a visible fixture diff, so the shared half of the psalm design is validated before its new half is built).
Two changes to the floor; the rest of 0017 stands:

- **`apply(null)` creates a self-carrying config** (`parameters:` holding just the floor) instead of abstaining, joining the import's and the pin's creation doctrine: declaring the rule means the level is enforced, and `withoutRule()` is the opt-out.
  The include-blind caution does not bind an absent file — no file means no `includes:`, so nothing else *can* own the effective level, and phpstan would run at its default level 0.
  Creation ignores `OnMissing` (that choice governs a missing line, not a missing file).
  The family fold is unchanged: the import declared first still creates, and the floor then judges real content.
- **`OnMissing` defaults to `Write`; `Skip` becomes the org's explicit vouch** that an imported ruleset owns the effective level — declared visibly, next to the org-test discipline that pins the ruleset's own level.
  A declared floor now enforces a level in every case except under that vouch, closing the hole where an import-less org's floor sat silently unenforced on configs without a level line.
- The `Write` default's accepted trade-off, with its mitigation: a consumer's own level-setting include can be overridden by the written floor — the project scalar wins the merge — but the write is a visible `level:` line in a sync diff that is reviewed before it lands (the recorded review discipline), and the consumer's fix, writing their intended level explicitly, is permanent.
  The ownership consequence is deliberate: with a written line the import no longer carries the level; orgs that want import ownership say so with the vouch.
  Discoverability of that choice deliberately rides the generated rule-catalog docs, not more prose here.
- Noted for a later look (2026-08-04): with `Write` as the doctrine default, psalm needing no `OnMissing` at all, and the Rector floor parked, the seam's shipped scope had narrowed to this one rule's vouch.
  The later look arrived the same day — the seam is removed; see below.

**Removed the same date.** Taken to its conclusion after the vouch's remaining mechanics were designed to the end (a plan-time refusal guard for the one contradictory corner — a Skip-vouched floor meeting an absent config — was drafted and shown): the constructor parameter and the `OnMissing` enum are deleted, and the floor always writes.
The weighing: the two patterns only the vouch could express — import-owned levels riding `composer update`, and a shipped default stricter than the floor — were judged not worth an org-facing knob against the unconditional guarantee, under which the rule's description ("keeps the level at or above N") holds without the vouch's asterisk.
The escape hatches survive without the seam: an org that does not want floor enforcement declines to declare the floor (the shipped ruleset plus its org test remain that mechanism), and a consumer opts out via `withoutRule()`.
Re-add path if a real org ever demands vouch semantics: an optional constructor parameter, backward-compatible — removal now, pre-release, is the cheap direction.
Requirement recorded for the package docs (README / rule catalog): the always-write behaviour must be documented clearly for consumers — what the written level line is, that raising it is always free, and that the sync reverts lowering — because the first confused question after adoption will be about exactly that line.

## Turned down

In discussion order:
- Keeping `Skip` as the default: the silent hole above.
- An includes-aware `Auto` (write when the config has no `includes:`, skip otherwise): its skip branch can still go silently unenforced when the chain carries no level.
- The same `Auto` refusing instead of skipping: loud, but the refusal lands in consumer repos for what is an org-side declaration gap, and the near-universal baseline include — `phpstan-baseline.neon` — would trigger it on most mature projects while owning no level at all.
- Keeping the vouch as an org-facing knob: see the weighing above.

## Built

2026-08-04: the floor creates a self-carrying config on `null`, and `OnMissing` first defaulted to `Write` with `Skip` as the explicit vouch; the seam was removed outright the same date, and the vouch fixtures went with it.
The removal landed together with the floor's `NeonScalarWriter` migration (the recorded 2026-07-17 intention): the writer gained a `read()` operation, and the rule's level-line matcher, floor writer and created-config rendering collapsed into read + write calls.
