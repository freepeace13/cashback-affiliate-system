<?php

namespace Cashback\Tests\Transactions;

use Cashback\Support\Money;
use Cashback\Tests\TestCase;
use Cashback\Transactions\Entities\Transaction;
use Cashback\Transactions\Enums\TransactionStatus;
use Cashback\Transactions\Events\TransactionConfirmed;
use Cashback\Transactions\Exceptions\TransactionCannotBeConfirmed;
use Cashback\Transactions\Exceptions\TransactionCannotBeReversed;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;

final class TransactionTest extends TestCase
{
    public function test_confirming_a_pending_transaction_records_one_event(): void
    {
        $at = new DateTimeImmutable('2024-03-01T00:00:00Z');
        $transaction = $this->transaction(TransactionStatus::PENDING);

        $transaction->confirm($at);

        $this->assertSame(TransactionStatus::CONFIRMED, $transaction->status());
        $this->assertEquals($at, $transaction->confirmedAt());

        $events = $transaction->releaseEvents();
        $this->assertCount(1, $events);
        $this->assertInstanceOf(TransactionConfirmed::class, $events[0]);
        $this->assertSame('1', $events[0]->transactionId->value());
        $this->assertSame([], $transaction->releaseEvents());
    }

    public function test_a_tracked_transaction_becomes_pending_before_it_can_be_confirmed(): void
    {
        $transaction = $this->transaction(TransactionStatus::TRACKED);

        $transaction->markPending();
        $this->assertSame(TransactionStatus::PENDING, $transaction->status());

        $transaction->confirm(new DateTimeImmutable());
        $this->assertSame(TransactionStatus::CONFIRMED, $transaction->status());
    }

    #[DataProvider('unconfirmableStatuses')]
    public function test_it_cannot_be_confirmed_from_other_statuses(TransactionStatus $status): void
    {
        $this->expectException(TransactionCannotBeConfirmed::class);

        $this->transaction($status)->confirm(new DateTimeImmutable());
    }

    /** @return iterable<string, array{TransactionStatus}> */
    public static function unconfirmableStatuses(): iterable
    {
        yield 'tracked' => [TransactionStatus::TRACKED];
        yield 'confirmed' => [TransactionStatus::CONFIRMED];
        yield 'reversed' => [TransactionStatus::REVERSED];
        yield 'paid' => [TransactionStatus::PAID];
    }

    public function test_a_paid_transaction_cannot_be_reversed(): void
    {
        $this->expectException(TransactionCannotBeReversed::class);

        $this->transaction(TransactionStatus::PAID)->reverse(new DateTimeImmutable());
    }

    private function transaction(TransactionStatus $status): Transaction
    {
        return new Transaction(1, 7, $status, new Money(600, 'USD'));
    }
}
