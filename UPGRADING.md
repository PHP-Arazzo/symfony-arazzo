# Upgrading `php-arazzo/symfony-arazzo`

This package follows lockstep Semantic Versioning with `PHP-Arazzo/php-arazzo` (`1.0.0-alpha` → `1.0.0-beta` → `1.0.0`).

## Pre-Release Policy (`1.0.0-alpha` / `1.0.0-beta`)

During `1.0.0-alpha` and `1.0.0-beta`, bundle configuration keys, Doctrine DBAL table schemas, and Messenger message payloads may evolve to match upstream `php-arazzo/arazzo-contracts` milestones. Breaking changes between pre-releases will be documented here alongside migration notes.

## `1.0.0` Policy

Starting at `1.0.0`, schema changes ship with forward-compatible Doctrine migrations and public bundle configuration follows strict SemVer.
