# symfony-arazzo — Specification

Symfony bundle bridge for the PHPArazzo core packages (`php-arazzo/arazzo-*`).
Implements the shared Bridge Parity Contract alongside `laravel-arazzo`, `drupal-arazzo`, and `magento2-arazzo`: core stays framework-agnostic while each bridge adapts core ports using framework-native components.

## Package Shape

- Composer package: `php-arazzo/symfony-arazzo` (`type: symfony-bundle`)
- PSR-4 namespace: `PHPArazzo\Symfony\` (`src/`) · `PHPArazzo\Symfony\Tests\` (`tests/`)
- Bundle class: `PHPArazzo\Symfony\PHPArazzoBundle` extending `Symfony\Component\HttpKernel\Bundle\AbstractBundle` (`extensionAlias = 'php_arazzo'`)

## Platform Constraints

- PHP `^8.4`
- Symfony `^6.4 || ^7.0 || ^8.0` (aligned with `PHP-Arazzo/php-arazzo#647`)
- Core dependencies: `php-arazzo/arazzo-*` `^1.0@dev` (`minimum-stability: dev`) until `1.0.0` GA

## Port Inventory (`1.0.0-alpha`)

| Core Port | Namespace | Symfony Adapter | Backend |
|---|---|---|---|
| `DefinitionStoreInterface` | `Alama\Arazzo\Runner` | `Persistence\DbalDefinitionStore` | Doctrine DBAL (`arazzo_definitions`) |
| `ExecutionStoreInterface` | `Alama\Arazzo\Runner` | `Persistence\DbalExecutionStore` | Doctrine DBAL (`arazzo_executions`, `arazzo_pending_correlations`) |
| `StateStoreInterface` | `Alama\Arazzo\Runtime\State\Interfaces` | `State\CacheHotStateStore` | `symfony/cache` (`symfony:arazzo:state:` prefix) |
| `PendingCorrelationRegistryInterface` | `Alama\Arazzo\Contracts\Interfaces` | `Persistence\DbalPendingCorrelationRegistry` | Doctrine DBAL (`arazzo_pending_correlations`) |
| `QueueDriverInterface` | `Alama\Arazzo\Contracts\Interfaces` | `Queue\MessengerQueueDriver` | `symfony/messenger` (`MessageBusInterface` + `DelayStamp`) |
| `LockManagerInterface` / `LockStrategyInterface` | `Alama\Arazzo\Contracts\Interfaces` | `Lock\SymfonyLockManager` | `symfony/lock` `LockFactory` |
| PSR-14 `EventDispatcherInterface` | `Psr\EventDispatcher` | Direct alias | `event_dispatcher` |
| PSR-17 / PSR-18 HTTP | `Psr\Http\*` | Direct binding | `symfony/http-client` `Psr18Client` or Guzzle |
| PSR-20 `ClockInterface` | `Psr\Clock` | Direct alias | `symfony/clock` |
| PSR-3 `LoggerInterface` | `Psr\Log` | Direct alias | `logger` |

## Standard Configuration (`config/packages/php_arazzo.yaml`)

- `strict_schema_validation` (bool, default `true`, env `ARAZZO_STRICT_SCHEMA_VALIDATION`)
- `idempotency.enabled` (bool, default `false`, env `ARAZZO_IDEMPOTENCY_ENABLED`)
- `idempotency.header` (string, default `Idempotency-Key`, env `ARAZZO_IDEMPOTENCY_HEADER`)
- `retry_ceiling` (int, default `10`, env `ARAZZO_RETRY_CEILING`)
- `state_ttl` (int, default `86400`, env `ARAZZO_STATE_TTL`)
- `webhook_prefix` (string, default `api/arazzo`, env `ARAZZO_WEBHOOK_PREFIX`)
- Table names: `definitions_table`, `executions_table`, `events_table`, `pending_correlations_table`

## CLI Parity (`1.0.0-alpha`)

Five thin Symfony Console commands tagged `console.command`, delegating via `ArrayInput` to `Alama\Arazzo\Cli\Console\Command\*`:
- `bin/console arazzo:run`
- `bin/console arazzo:validate`
- `bin/console arazzo:list-workflows`
- `bin/console arazzo:explain`
- `bin/console arazzo:render`

## `1.0.0-beta` Framework & PaaS Parity (`PHP-Arazzo/php-arazzo` M#6 `#642`–`#700`)

- Webhook resume controller + Symfony `security.yaml` firewall / `access_control` (`#654`)
- ACID DBAL transactions, optimistic concurrency (`stateVersion` CAS), configurable lock TTL, immutable versioned `DefinitionStoreInterface` (`#652`, `#656`)
- Compact `ExecuteStepJob` Messenger messages, `AsyncRunner::cancel()`, tenant metadata propagation, expired correlation sweeper (`#653`, `#654`, `#655`)
- `ExecutionHistory`, `ExecutionSnapshot`, `MetricsRecorderInterface`, `SecretRedactor` wiring (`#658`, `#666`, `#667`)
- Distributed `RateLimiterInterface`, `Sources::withCache()`, `x-handler` / `StepHandlerResolverInterface`, DI-filtered `PluginDiscovery`, HTTP test hooks (`#650`, `#651`, `#657`, `#696`, `#697`)

## Non-Goals

- Visual workflow builder UI and OpenAI `/generate` endpoints are out of scope for the four-bridge parity contract.
- Definition storage uses immutable versioned documents (`PHP-Arazzo/php-arazzo#656`), not a 13-table normalized AST schema.
