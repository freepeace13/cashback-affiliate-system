<?php

namespace Cashback\Transactions\Repositories;

use Cashback\Transactions\Entities\Transaction;
use Cashback\Transactions\ValueObjects\TransactionID;

interface TransactionRepository
{
    public function find(TransactionID $id): ?Transaction;

    public function findByExternalTransactionId(string $externalTransactionId): ?Transaction;

    /**
     * One page of the user's transactions; $page starts at 1.
     *
     * @return list<Transaction>
     */
    public function listByUserId(string $userId, int $page, int $perPage): array;

    public function create(Transaction $transaction): Transaction;

    public function update(Transaction $transaction): void;
}
