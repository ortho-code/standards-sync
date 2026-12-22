# Release workflow and changelog

The workflow half needs no engine work, like `Dockerfile`, and a standard already ships it: a tag-driven release workflow synced as a managed block, with the release notes extracted from the tag's changelog section (this repository's own release mechanism is the worked example).
The **changelog half does** need engine work, and the earlier form of this entry was wrong to bundle them: nothing here can seed a `CHANGELOG.md`, because the one-shot seeds are all tool-specific rules and a managed block is wrong for a file of human prose that must not carry markers.
What is missing is a generic seed-if-absent rule.

Trigger: the first consumer for which starting a changelog by hand is friction rather than a one-line chore.
