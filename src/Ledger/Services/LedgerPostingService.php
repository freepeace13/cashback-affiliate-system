<?php

namespace Cashback\Ledger\Services;

use Cashback\Contracts\LedgerPostingContract;
use Cashback\Ledger\Repositories\LedgerEntryRepository;
use Cashback\Support\NotImplemented;

class LedgerPostingService implements LedgerPostingContract
{
    public function __construct(
        private LedgerEntryRepository $ledgerRepository,
    ) {}

    public function reverseConfirmedCashback(
        string $userId,
        string $transactionId,
        int $amountInMinor,
        string $currency,
    ): void
    {
        throw NotImplemented::method(__METHOD__);
    }

    public function reversePendingCashback(
        string $userId,
        string $transactionId,
        int $amountInMinor,
        string $currency,
    ): void
    {
        throw NotImplemented::method(__METHOD__);
    }
}