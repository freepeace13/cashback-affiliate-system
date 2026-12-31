<?php

namespace Cashback\Tests\Transactions;

use Cashback\Support\Money;
use Cashback\Tests\Doubles\InMemoryTransactionRepository;
use Cashback\Tests\TestCase;
use Cashback\Transactions\DTOs\Queries\GetTransactionDetailsQuery;
use Cashback\Transactions\DTOs\Queries\ListUserTransactionsQuery;
use Cashback\Transactions\DTOs\TransactionData;
use Cashback\Transactions\Enums\TransactionStatus;
use Cashback\Transactions\Mappers\TransactionEntityMapper;
use Cashback\Transactions\Queries\GetTransactionDetailsHandler;
use Cashback\Transactions\Queries\ListUserTransactionsHandler;

final class TransactionQueriesTest extends TestCase
{
    public function test_it_returns_transaction_details(): void
    {
        $data = $this->detailsHandler()->handle(new GetTransactionDetailsQuery('2'));

        $this->assertNotNull($data);
        $this->assertSame('2', $data->id);
        $this->assertSame('pending', $data->status);
        $this->assertSame(600, $data->cashbackAmountInMinor);
        $this->assertNull($data->orderAmountInMinor, 'unknown amounts are not reported as zero');
    }

    public function test_details_are_null_for_an_unknown_transaction(): void
    {
        $this->assertNull($this->detailsHandler()->handle(new GetTransactionDetailsQuery('99')));
    }

    public function test_it_lists_only_the_users_transactions_a_page_at_a_time(): void
    {
        $handler = new ListUserTransactionsHandler($this->repository(), new TransactionEntityMapper());
        $ids = fn (int $page): array => array_map(
            fn (TransactionData $data): string => $data->id,
            $handler->handle(new ListUserTransactionsQuery(userId: '7', page: $page, perPage: 2)),
        );

        $this->assertSame(['1', '2'], $ids(1));
        $this->assertSame(['4'], $ids(2));
        $this->assertSame([], $ids(3));
    }

    private function detailsHandler(): GetTransactionDetailsHandler
    {
        return new GetTransactionDetailsHandler($this->repository(), new TransactionEntityMapper());
    }

    private function repository(): InMemoryTransactionRepository
    {
        $row = fn (int $id, int $userId): array => [
            'id' => $id,
            'user_id' => $userId,
            'status' => TransactionStatus::PENDING,
            'cashback_amount' => new Money(600, 'USD'),
        ];

        return new InMemoryTransactionRepository([$row(1, 7), $row(2, 7), $row(3, 8), $row(4, 7)]);
    }
}
