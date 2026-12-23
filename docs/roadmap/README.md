# Roadmap

What is ahead, one file per item with its trigger.
The completed trail — everything already built, with dates and reasoning — is [the build sequence](../history/rule-model.md#sequence), and the decisions behind it are [the decision records](../decisions/README.md).
A finished item moves to [done/](done/README.md) with its line; a new item takes the number after the highest here and in `done/`.

## Before the first v1 tag

- [0001](0001-the-bc-surface-audit.md) The BC-surface audit

## Candidate tool families

The next family is picked from this list rather than from memory; nothing here is designed, and every config surface is unverified — a design phase opens by reading the tool's own source.

- [0002](0002-dockerfile.md) `Dockerfile`, which needs no engine work
- [0003](0003-compose-yaml.md) `compose.yaml`, which forces the multi-file-merge decision open
- [0004](0004-bitbucket-pipelines.md) Bitbucket Pipelines
- [0005](0005-release-workflow-and-changelog.md) Release workflow and changelog

## Deferred, with recorded triggers

Each of these is designed as far as its entry records and waits for its trigger; the entries hold the reasoning.

- [0006](0006-a-managed-block-has-no-extension-point.md) A managed block has no extension point, and how much that hurts depends on the format
- [0007](0007-compatibility-with-output-earlier-versions-already-wrote.md) Compatibility with output earlier versions already wrote
- [0008](0008-removing-a-whole-list-or-what-a-dropped-rule-wrote.md) Removing a whole list, or what a dropped rule wrote
- [0009](0009-a-delete-branch.md) A delete branch
- [0010](0010-disabling-a-rule.md) Disabling a rule: `withoutRule()`, decided and never built
- [0011](0011-per-instance-rule-identity.md) Per-instance rule identity
- [0012](0012-composing-several-rule-sets-is-silent-about-overlapping-blocks.md) Composing several rule sets is silent about overlapping blocks
- [0013](0013-rules-that-share-a-file-but-not-its-creation-candidate.md) Rules that share a file but not its creation candidate create two files
- [0014](0014-an-exclusive-composer-script.md) An exclusive composer script
- [0015](0015-an-entry-that-must-be-absent.md) An entry that must be absent
- [0016](0016-one-placement-rule-for-every-list-contribution.md) One placement rule for every list contribution
- [0017](0017-a-declared-order-moves-no-entry-a-consumer-already-has.md) A declared order moves no entry a consumer already has
- [0018](0018-union-returns-for-same-label-blocks.md) Union returns for same-label blocks
- [0019](0019-a-generic-importrule-convenience.md) A generic `ImportRule` convenience
- [0020](0020-the-per-root-rule-factory-seam.md) The per-root rule-factory seam
- [0021](0021-managedblock-per-candidate-syntax.md) `ManagedBlock` per-candidate syntax
- [0022](0022-enclosed-comment-marker-support.md) Enclosed-comment marker support
- [0023](0023-a-configurable-distributed-directory.md) A configurable distributed directory
- [0024](0024-vendor-access-for-the-other-formats.md) Vendor access for the other formats
- [0025](0025-symfony-7-applications-cannot-install-the-engine.md) Symfony 7 applications cannot install the engine
- [0026](0026-test-coverage-on-demand.md) Test coverage on demand
- [0027](0027-catalog-generation-for-org-packages.md) Catalog generation for org packages
- [0028](0028-composer-requirement-ignores-sort-packages.md) `ComposerRequirement` ignores `sort-packages` when it adds a requirement
- [0029](0029-the-fluent-chain-writer-manages-only-a-short-array.md) The fluent-chain writer manages only a multi-line short array
- [0030](0030-a-managed-block-repeats-lines-the-file-already-has.md) A managed block repeats lines the file already has
