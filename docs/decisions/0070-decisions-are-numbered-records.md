# Decisions are numbered records

- **Date:** 2026-12-22
- **Area:** [docs/README.md](../README.md); [decisions/](README.md)

## Decision

Partly replaces [0045](0045-current-state-pages-and-a-dated-trail.md): the decisions leave the dated trail for `decisions/`, one numbered file per decision, numbered by the date it was made.
A record states the decision, why, and what was turned down, and a `Built` part where the build settled details.
A record is never rewritten: a later record that changes it says so under its title, and the earlier one is marked **Replaced** or **Partly replaced** with the part that no longer holds, linking forward.

`history/` keeps what is not a decision: findings (what a probe, a review or a bug showed), the overview of the rule model, the build sequence, the earlier approaches to this tool, and the prior art studied.
A finding that led to a decision links to its record.

The trail's decisions were rewritten into records once, on this date: the text moved as it stood, with only the headings and one sentence per line changed, and the trail's inline revision notes became the replaced markers.

## Why

The trail interleaved decisions with findings and build notes in one file per topic, so finding what was decided about something meant reading the topic's whole file, and a later change was a note inside an older entry rather than an entry of its own.
A record per decision gets a stable link and an index that lists every decision with its date.

## Turned down

- Starting records from this date and freezing the trail: decisions would then have two homes, and the older ones, which most of the design rests on, no index.
- Folding the findings into the records they affect: longer records, and a finding that led to no decision would have no home.
