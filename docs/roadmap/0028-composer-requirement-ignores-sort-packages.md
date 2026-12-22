# `ComposerRequirement` appends a new requirement at the end of its section, whatever `config.sort-packages` says

Composer itself puts a new requirement in sorted position when the manifest sets `sort-packages: true`, so a synced manifest differs from what `composer require` would write.
The consumer then re-sorts it, most simply by running `composer require` with the declared constraint, which also refreshes the lock the sync left stale.
Composer has no command that only sorts; with Composer 2.10.2, `composer update`, `composer update --lock` and `composer update <package>` all left an unsorted section as it was, `composer require` re-sorted the whole section, and `composer require --no-update` re-sorted it without touching the lock, which `composer validate` then reported as out of date although the lock had been written from the same requirements just before.

Direction, agreed 2026-11-04: the sync keeps appending, as [the composer family's decision](../decisions/0034-the-composer-json-family.md) not to replicate composer's sort records, and after every requirement change, sorted manifest or not, the report gains a note naming the command to run, `composer require` with every requirement the sync changed and its declared constraint, which refreshes the lock the change left stale and installs, and sorts the section where `config.sort-packages` asks for it.
Inserting in composer's sorted position was the earlier direction, rejected because it would replicate composer's sort and have to follow every change to it.

Trigger: met on 2026-10-02, when an org standard added requirements to several sorted manifests at once.
