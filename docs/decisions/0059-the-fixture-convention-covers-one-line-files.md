# The fixture convention covers one-line files and names its exceptions

- **Date:** 2026-09-30
- **Area:** [conventions.md](../conventions.md)

## Decision

File content goes through `FileContent::fromString()` whatever its length — a single-quoted argument for one line, a nowdoc for several.
Block content passed to a rule stays a plain string, since the rule owns the line breaks around it, as the scenario fixtures already declared it.
An escape stays only where the escaped character is the point — an input refused for containing it, a character invisible as a literal, a substring of rendered output — with a comment at the site saying which.

## Why

The conventions line asked for file-content fixtures as nowdocs built with `FileContent::fromString()` and ended "single-line strings without a newline stay plain strings", which left the one-line file between its two halves: `"local\n"` is a single line and still ends in a line break.
Most of the escapes a tidy-up converted across thirteen test files the same date were exactly that case.
The line also named no exceptions, so a string whose escape is the point read as a violation to the next reader.

## Turned down

- Enforcing it with a test over the test tree.
  Tokenizing every test file and failing on a double-quoted string holding `\n` or `\t` without a comment above it would find the strings exactly, but the exemption needs a rule of its own.
  A comment per statement turns the renderer test's one comment above a group of assertions into one per line, and accepting a comment above a run of lines makes the check fuzzy; it would also be the repository's first test about its own tests.
  The convention stays prose, checked in review.
