# Test coverage on demand

A composer script that runs PHPUnit with `--coverage-text`, and optionally `--coverage-html var/coverage`; `phpunit.xml.dist` already declares `src/` as the measured code, and `/var/` is already ignored.
It needs a coverage driver, PCOV or Xdebug, on the host and in CI, and the default test run must not come to require one.

Trigger: none recorded; deferred since the engine's first phases, to pick up when wanted.
