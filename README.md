# php-arazzo/symfony-arazzo

> [!NOTE]
> **Status: Skeleton (`1.0.0-alpha` planned).** This repository holds the Symfony Bundle scaffold, architectural specification (`SPEC.md`), and milestone roadmap (`PLAN.md`). Adapter implementations are tracked in the [`1.0.0-alpha` milestone](https://github.com/PHP-Arazzo/symfony-arazzo/milestones).

Symfony bundle bridge for [`PHP-Arazzo/php-arazzo`](https://github.com/PHP-Arazzo/php-arazzo). Wires the framework-agnostic Arazzo 1.0–1.2 workflow engine into Symfony applications using Doctrine DBAL, Symfony Cache, Symfony Lock, Symfony Messenger, and Symfony Console.

## Platform Requirements

- PHP `^8.4`
- Symfony `^6.4 || ^7.0 || ^8.0`
- `php-arazzo/arazzo-*` `^1.0@dev` (lockstep `1.0.0-alpha` → `1.0.0-beta` → `1.0.0`)

## Planned Port Mapping

| Core Port / Capability | Symfony Backend |
|---|---|
| DI Wiring | `PHPArazzo\Symfony\PHPArazzoBundle` (`AbstractBundle`) |
| Definitions & Lifecycle Persistence | Doctrine DBAL + Doctrine Migrations |
| Hot State (`StateStoreInterface`) | `symfony/cache` (prefix `symfony:arazzo:state:`) |
| Locks (`LockManagerInterface`) | `symfony/lock` `LockFactory` |
| Durable Queues (`QueueDriverInterface`) | `symfony/messenger` (`MessageBusInterface` + `DelayStamp`) |
| Events / HTTP / Clock / Log | `symfony/event-dispatcher`, `symfony/http-client` or Guzzle PSR-18, `symfony/clock`, `psr/log` |
| Native CLI | `bin/console arazzo:{run,validate,list-workflows,explain,render}` |
| Webhook Resume (`1.0.0-beta`) | Controller + `security.yaml` firewall / `access_control` |

## Development Verification

```bash
vendor/bin/phpstan analyse --no-progress
vendor/bin/phpunit
```

## Documentation & Roadmap

- [SPEC.md](./SPEC.md) — Architectural specification and port inventory
- [PLAN.md](./PLAN.md) — Lockstep `1.0.0-alpha` / `1.0.0-beta` / `1.0.0` roadmap
- [Bridge Parity & Milestones](https://php-arazzo.github.io/integrations/overview)

## License

MIT — see [LICENSE](./LICENSE).
