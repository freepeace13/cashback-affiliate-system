<?php

namespace Cashback\Tests\Transactions;

use Cashback\Support\Currency;
use Cashback\Support\Money;
use Cashback\Tests\TestCase;
use Cashback\Transactions\DTOs\Actions\ConfirmTransactionData;
use Cashback\Transactions\DTOs\Actions\RecordConversionData;
use Cashback\Transactions\Enums\TransactionStatus;
use DateTimeImmutable;

final class TransactionActionDataTest extends TestCase
{
    public function test_confirm_transaction_data_validates(): void
    {
        $at = new DateTimeImmutable();

        $this->assertSame(
            ['transactionId' => '1', 'confirmedAt' => $at],
            (new ConfirmTransactionData('1', $at))->validate(),
        );
    }

    public function test_record_conversion_data_validates(): void
    {
        $data = new RecordConversionData(
            clickRef: 'ref-1',
            currency: new Currency('USD'),
            orderAmountInMinor: new Money(10000, 'USD'),
            commissionAmount: new Money(1000, 'USD'),
            cashbackAmount: new Money(600, 'USD'),
            status: TransactionStatus::PENDING,
            occurredAt: new DateTimeImmutable(),
        );

        $this->assertSame($data->getData(), $data->validate());
    }
}
