# The engine runs on Symfony 7.4 and 8

- **Date:** 2026-12-23
- **Area:** `composer.json`, the runtime requirements

## Decision

The engine requires symfony/console, symfony/filesystem and symfony/yaml at `^7.4 || ^8.1`, where it required `^8.1`.
Engine code uses only what those three packages offer on both 7.4 and 8.1, and the shared standard's lowest-versions job, which runs the tests on the lowest versions composer will install, is what holds that.

## Why

A consumer installs the engine as a development dependency, but composer resolves `require-dev` in one graph with the project's own packages, so a project on Symfony 7, or with another tool that keeps symfony/console on 7, could not install the engine at all.
7.4 is the Symfony 7 LTS release, with bug fixes until November 2028 and security fixes until November 2029, so it is the 7.x line such projects are on or moving to.

Measured on PHP 8.5 before the change:
- lowest versions: symfony/console 7.4.0, symfony/filesystem and symfony/yaml 7.4.23, since composer 2.9 and later, with its default advisory blocking, never resolves their earlier 7.4 releases; the whole test suite passed;
- all three at 7.4.0, with advisory blocking switched off, as composer before 2.9 would resolve them: the whole test suite passed;
- all three at 7.4.27: the test suite, phpstan and psalm passed with no errors;
- highest versions (Symfony 8.2): every check passed.

## Turned down

- **Symfony 8 only**: keeps the floor where the engine was written, and leaves every Symfony 7 project unable to adopt a standard.
- **Also `^6.4`**, the previous LTS: no consumer needs it, and it would hold engine code to an older console and yaml API with no case to show it is worth it.
- **A floor at `^7.4.23`**, the lowest yaml and filesystem release composer 2.9 resolves: the engine passes its tests on 7.4.0 of all three, so the plain `^7.4` claims nothing untested, and keeping projects off releases with security advisories is composer's job rather than the engine's.
