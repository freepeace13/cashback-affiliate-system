<?php

namespace Cashback\Transactions\DTOs\Actions;

use Cashback\Support\ActionData;
use Cashback\Support\Currency;
use Cashback\Support\Money;
use Cashback\Transactions\Enums\TransactionStatus;
use DateTimeImmutable;

class RecordConversionData extends ActionData
{
    public function __construct(
        public ?string $clickRef,
        public Currency $currency,
        public Money $orderAmountInMinor,
        public Money $commissionAmount,
        public Money $cashbackAmount,
        public TransactionStatus $status,
        public DateTimeImmutable $occurredAt,
    ) {}

    public function rules(): array
    {
        return [
            'clickRef' => ['nullable', 'string', 'max:255'],
            // Value objects and enums enforce their own invariants.
            'currency' => ['required'],
            'orderAmountInMinor' => ['required'],
            'commissionAmount' => ['required'],
            'cashbackAmount' => ['required'],
            'status' => ['required'],
            'occurredAt' => ['required', 'date'],
        ];
    }
}
