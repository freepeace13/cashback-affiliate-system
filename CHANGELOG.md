# Changelog

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/).

## [Unreleased]

## [0.1.0] - 2027-01-01

First tagged release. Offers and Tracking are usable; Transactions, Ledger and
Payouts are partly built (see the status table in the README).

### Added

- `Transaction::markPending()`, for the documented `tracked → pending` step.
- `OfferQueryRepository::listOffers()`.
- `NotImplemented`, thrown by unfinished ledger and transaction use cases, which
  previously did nothing or failed with an unrelated error.
- PHPStan, CI on PHP 8.3 to 8.5, and a release workflow.

### Changed

- PHP 8.3 is the minimum, as the Laravel 13 components already required it.
- `ConfirmTransactionAction` takes an `EventBus`.
- `TransactionRepository::find()` takes a `TransactionID`, and `listByUserId()`
  takes a page and page size.
- A transaction must be `pending` before it can be confirmed.
- `TransactionData::$orderAmountInMinor` is null rather than 0 when unknown, and
  `ClickData::$offerId` is null rather than 0 when there is no offer.

### Fixed

- Confirming a transaction or reading its details no longer crashes on a missing
  `TransactionID` class.
- Confirming a transaction now saves it and publishes `TransactionConfirmed`.
- `ClickData`, including the copy in the `ClickCreated` event, carries the
  merchant, offer, network, URLs and click time instead of empty defaults.
- A paid or already failed payout can no longer be marked failed.
- Updating a merchant without a status no longer reactivates an inactive one, and
  a missing merchant throws `MerchantNotFound`.
- Creating a merchant with a null status uses `active` instead of crashing.
- `ListOffersHandler` returns all offers, not only active ones.
- `ListUserTransactionsHandler` applies the requested page.
- Unknown offer statuses and cashback types fail validation.
- Validation of transaction DTOs no longer crashes on a rule that does not exist.

### Security

- Updated dependencies with published security advisories.

[Unreleased]: https://github.com/freepeace13/cashback-affiliate-system/compare/v0.1.0...HEAD
[0.1.0]: https://github.com/freepeace13/cashback-affiliate-system/releases/tag/v0.1.0
