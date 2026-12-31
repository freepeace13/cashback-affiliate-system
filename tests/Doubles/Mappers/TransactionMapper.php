<?php

namespace Cashback\Tests\Doubles\Mappers;

use Cashback\Transactions\Entities\Transaction;

class TransactionMapper
{
    public static function toDomain(array $row): Transaction
    {
        return new Transaction(
            id: $row['id'],
            userId: $row['user_id'],
            status: $row['status'],
            cashbackAmount: $row['cashback_amount'],
            confirmedAt: $row['confirmed_at'] ?? null,
            reversedAt: $row['reversed_at'] ?? null,
            paidAt: $row['paid_at'] ?? null,
        );
    }

    public static function toPersistence(Transaction $transaction): array
    {
        return [
            'id' => $transaction->id(),
            'user_id' => $transaction->userId(),
            'status' => $transaction->status(),
            'cashback_amount' => $transaction->cashbackAmount(),
            'confirmed_at' => $transaction->confirmedAt(),
            'reversed_at' => $transaction->reversedAt(),
            'paid_at' => $transaction->paidAt(),
        ];
    }
}
