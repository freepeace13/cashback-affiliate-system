<?php

namespace Cashback\Tests\Integration;

use Cashback\Support\Money;
use Cashback\Tests\Doubles\EventBus;
use Cashback\Tests\Doubles\InMemoryTransactionRepository;
use Cashback\Tests\TestCase;
use Cashback\Transactions\Actions\ConfirmTransactionAction;
use Cashback\Transactions\DTOs\Actions\ConfirmTransactionData;
use Cashback\Transactions\Enums\TransactionStatus;
use Cashback\Transactions\Events\TransactionConfirmed;
use Cashback\Transactions\Exceptions\TransactionNotFound;
use Cashback\Transactions\Mappers\TransactionEntityMapper;
use Cashback\Transactions\ValueObjects\TransactionID;
use DateTimeImmutable;

final class ConfirmTransactionFlowTest extends TestCase
{
    public function test_confirming_persists_the_transaction_then_publishes_the_event(): void
    {
        $repository = new InMemoryTransactionRepository([[
            'id' => 1,
            'user_id' => 7,
            'status' => TransactionStatus::PENDING,
            'cashback_amount' => new Money(600, 'USD'),
        ]]);
        $eventBus = new EventBus();
        $statusWhenPublished = [];
        $eventBus->subscribe(
            TransactionConfirmed::class,
            function (TransactionConfirmed $event) use ($repository, &$statusWhenPublished): void {
                $statusWhenPublished[] = $repository->find($event->transactionId)?->status();
            },
        );
        $at = new DateTimeImmutable('2024-03-01T00:00:00Z');

        $result = (new ConfirmTransactionAction($repository, new TransactionEntityMapper(), $eventBus))
            ->confirm(new ConfirmTransactionData('1', $at));

        $this->assertSame('confirmed', $result->status);
        $this->assertSame([TransactionStatus::CONFIRMED], $statusWhenPublished);
        $this->assertEquals($at, $repository->find(new TransactionID('1'))?->confirmedAt());
    }

    public function test_it_throws_when_the_transaction_does_not_exist(): void
    {
        $action = new ConfirmTransactionAction(
            new InMemoryTransactionRepository(),
            new TransactionEntityMapper(),
            new EventBus(),
        );

        $this->expectException(TransactionNotFound::class);

        $action->confirm(new ConfirmTransactionData('99', new DateTimeImmutable()));
    }
}
