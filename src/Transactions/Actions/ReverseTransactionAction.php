<?php

namespace Cashback\Transactions\Actions;

use Cashback\Transactions\Repositories\TransactionRepository;
use Cashback\Transactions\Contracts\Actions\ReversesTransactionAction as ReversesTransactionActionContract;
use Cashback\Transactions\DTOs\Actions\ReverseTransactionData;
use Cashback\Transactions\DTOs\TransactionData;
use Cashback\Contracts\LedgerPostingContract;
use Cashback\Support\NotImplemented;

class ReverseTransactionAction implements ReversesTransactionActionContract
{
    public function __construct(
        private TransactionRepository $transactions,
        private LedgerPostingContract $ledgerPosting,
    ) {}

    public function reverse(ReverseTransactionData $data): TransactionData
    {
        // Intended flow: a reversal policy decides whether the transaction can be
        // reversed, which ledger bucket to debit and by how much. Then mark the
        // transaction reversed, post the debit through LedgerPostingContract, and
        // persist everything in one database transaction.
        throw NotImplemented::method(__METHOD__);
    }
}
