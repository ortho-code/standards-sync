# A project's additions to a workflow are never guarded

- **Date:** 2026-09-30
- **Area:** [rules/](../rules/README.md), the GitHub family

## Decision

Reverses decisions 2 and 3 of [0062](0062-a-workflow-is-held-to-containment.md), before they were built.
A standard gets its declared workflow held; a project may add at will.

**What is given up.** Switching the declared checks off by an addition stays in sync — `continue-on-error: true` on the checks' step, `if: false` on the job — and GitHub reports a skipped job as "Success" even as a required check.
So does the accidental case: `tags` added to a `push` that only filtered `branches`, which stops branch pushes from triggering it.

**What still holds.** Every declared key, job and step, the declared values and the minimum versions; a declared filter list still holds its declared patterns, though a `!` pattern no longer makes its order checked.

*Trigger to reconsider*: the first project found with a standard's declared checks switched off by an addition.

## Why

Decisions 2 and 3 would have removed the additions that can switch a declared job or step off — `if`, `continue-on-error`, an added `needs`, extra runner labels — and filter keys added to a declared trigger.
Reviewed before they were built, they fought legitimate additions: a condition skipping a job on forks, a `needs` ordering it after the project's own build, an extra runner label, and a standard shipping a workflow for projects to complete with filters of their own, which would have needed an opt-out of its own.
They were also a list of GitHub's keys, growing with GitHub's releases.
And the engine guards no other file against a project working around it on purpose: a composer script keeps any command the project adds, and a PHPStan floor does not police the project's `ignoreErrors`.
