# symfony-arazzo — Implementation Plan

Lockstep roadmap aligned with `PHP-Arazzo/php-arazzo` milestones. Spec: `SPEC.md`.

## Phase 0 — Skeleton (Completed)

- [x] `composer.json` (`php-arazzo/symfony-arazzo`, `type: symfony-bundle`, PHP `^8.4`, Symfony `^6.4 || ^7.0 || ^8.0`)
- [x] Minimal `PHPArazzoBundle` (`AbstractBundle`) + `config/services.php` + `tests/BundleTest.php`
- [x] PHPStan level 8 + PHPUnit + GitHub Actions CI + `.github/ISSUE_TEMPLATE/`
- [x] `SPEC.md`, `PLAN.md`, `README.md`, `UPGRADING.md`, `LICENSE`

## Milestone `1.0.0-alpha` — V1 Core Bridge Parity

- [ ] Bundle configuration tree (`php_arazzo.*`), `ArazzoFactory` registration, and DI port aliases
- [ ] Doctrine DBAL persistence adapters (`DbalDefinitionStore`, `DbalExecutionStore`, `DbalPendingCorrelationRegistry`, `DbalEventLedger`) + schema/migrations
- [ ] Symfony runtime adapters (`CacheHotStateStore`, `SymfonyLockManager`, `MessengerQueueDriver` + message handlers)
- [ ] Symfony Console CLI parity (`arazzo:run`, `validate`, `list-workflows`, `explain`, `render`)
- [ ] Contract conformance tests + SQLite DBAL integration test suite

## Milestone `1.0.0-beta` — Framework & PaaS Parity (`PHP-Arazzo/php-arazzo` M#6)

- [ ] Webhook resume controller + Symfony `security.yaml` auth guide (`#654`)
- [ ] ACID transitions, `stateVersion` CAS, configurable lock TTL, immutable versioned `DefinitionStore` (`#652`, `#656`)
- [ ] Compact `ExecuteStepJob`, `AsyncRunner::cancel()`, tenant metadata, correlation sweeper (`#653`, `#654`, `#655`)
- [ ] `ExecutionHistory`, `ExecutionSnapshot`, `MetricsRecorderInterface`, `SecretRedactor` (`#658`, `#666`, `#667`)
- [ ] Distributed `RateLimiterInterface`, `Sources::withCache()`, `x-handler` `StepHandlerResolver`, DI `PluginDiscovery`, test hooks (`#650`, `#651`, `#657`, `#696`, `#697`)

## Milestone `1.0.0` — Production GA

- [ ] Pin stable `php-arazzo/arazzo-*: ^1.0` (drop `@dev` and pre-Packagist CI checkout)
- [ ] Symfony `6.4` / `7.x` / `8.x` CI test matrix + security hardening checklist
