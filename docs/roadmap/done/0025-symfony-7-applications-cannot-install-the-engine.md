# Symfony 7 applications cannot install the engine

It requires `symfony/console`, `symfony/filesystem` and `symfony/yaml` at `^8.1`, and composer resolves `require-dev` in one graph with an application's own packages, so being a development dependency does not help.
`^7.4 || ^8.1` on all three would admit Symfony 7.4 LTS applications, if the engine's code and tests run on 7.4, which is unverified; the lowest-versions job would then have to cover 7.4.

Trigger: the first Symfony 7 application to adopt a standard.
