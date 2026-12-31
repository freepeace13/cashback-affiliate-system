# Cashback Affiliate System

[![tests](https://github.com/freepeace13/cashback-affiliate-system/actions/workflows/tests.yml/badge.svg)](https://github.com/freepeace13/cashback-affiliate-system/actions/workflows/tests.yml)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

A backend architecture demo for a cashback platform like Rakuten or TopCashback:
how clicks are attributed, conversions become transactions, and cashback moves
through a ledger to a payout.

It is a modular monolith in PHP using ports and adapters. The repository holds
the domain and use cases only. There is no HTTP layer, database or queue; those
belong to the application that hosts it.

## Status

This is a work in progress, built one module at a time.

| Module | Working | Not built yet |
| --- | --- | --- |
| **Offers** | Create, update, schedule and list offers and merchants; generate click URLs | |
| **Tracking** | Record clicks with offer attribution, list clicks by offer, attach users and metadata | |
| **Transactions** | Lifecycle rules, confirmation with events, queries | Recording conversions, the reversal use case |
| **Ledger** | Entry model, entry listing | All posting: pending, available, reserved and reversed cashback; balances |
| **Payouts** | Payout request lifecycle rules | Use cases, eligibility, events |

Unfinished ledger and transaction use cases throw `NotImplemented`, so a missing
money movement never looks like a successful one. Unfinished payout classes are
empty placeholder files.

## Getting started

Requires PHP 8.3+ and Composer.

```bash
git clone https://github.com/freepeace13/cashback-affiliate-system.git
cd cashback-affiliate-system
composer install
composer check   # static analysis and tests
```

## Core ideas

**Attribution.** A click records the user, offer, merchant and network before the
redirect, so a later conversion can be matched to it.

```text
User → Click → Merchant → Conversion → Transaction
```

**Transaction lifecycle.** Status changes are enforced by the entity, which
records domain events for the use case to publish.

```text
tracked → pending → confirmed → paid
   └─────────┴──────────┴─────→ reversed
```

```php
use Cashback\Support\Money;
use Cashback\Transactions\Entities\Transaction;
use Cashback\Transactions\Enums\TransactionStatus;

$transaction = new Transaction(
    id: 1,
    userId: 7,
    status: TransactionStatus::PENDING,
    cashbackAmount: new Money(600, 'USD'), // minor units: $6.00
);

$transaction->confirm(new DateTimeImmutable());
$transaction->releaseEvents(); // [TransactionConfirmed]

$transaction->confirm(new DateTimeImmutable()); // throws TransactionCannotBeConfirmed
```

**Ledger-based wallet.** Balances are designed to be derived from immutable
ledger entries, never stored in a mutable column.

## Structure

```text
src/
├── Offers/        merchants, offers, availability, cashback rules
├── Tracking/      clicks and attribution
├── Transactions/  conversions and their lifecycle
├── Ledger/        ledger entries and balances
├── Payouts/       payout requests
├── Contracts/     ports shared between modules, such as the event bus
└── Support/       shared value objects and base classes
```

Inside a module, code is grouped by kind (`Actions/`, `Queries/`, `Entities/`,
`Repositories/`) rather than by layer. Repositories are interfaces; the tests use
the in-memory versions in [`tests/Doubles`](tests/Doubles).

Input DTOs validate through Laravel's `Validator` facade. Outside a Laravel app,
set up the facade as [`tests/TestCase.php`](tests/TestCase.php) does.

## Documentation

- [Architecture](docs/architecture.md): end-to-end flows and components
- [Directory structure](docs/directory-structure.md): module layout and naming
- [Database design](docs/database-design.md): conceptual schema
- [Offer click URL and tracking](docs/features/offer-click-url-and-tracking-flow.md): the first complete feature, including security notes
- [Contributing](CONTRIBUTING.md) and [changelog](CHANGELOG.md)

## License

[MIT](LICENSE)
