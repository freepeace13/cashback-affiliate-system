<?php

namespace Cashback\Transactions\Actions;

use Cashback\Contracts\EventBus;
use Cashback\Transactions\Repositories\TransactionRepository;
use Cashback\Transactions\Contracts\Actions\ConfirmsTransactionAction as ConfirmsTransactionActionContract;
use Cashback\Transactions\DTOs\Actions\ConfirmTransactionData;
use Cashback\Transactions\DTOs\TransactionData;
use Cashback\Transactions\Exceptions\TransactionNotFound;
use Cashback\Transactions\Mappers\TransactionEntityMapper;
use Cashback\Transactions\ValueObjects\TransactionID;

class ConfirmTransactionAction implements ConfirmsTransactionActionContract
{
    public function __construct(
        private TransactionRepository $transactions,
        private TransactionEntityMapper $transactionEntityMapper,
        private EventBus $eventBus,
    ) {}

    public function confirm(ConfirmTransactionData $data): TransactionData
    {
        $transaction = $this->transactions->find(new TransactionID($data->transactionId));

        if (! $transaction) {
            throw TransactionNotFound::withId($data->transactionId);
        }

        $transaction->confirm($data->confirmedAt);

        $this->transactions->update($transaction);

        foreach ($transaction->releaseEvents() as $event) {
            $this->eventBus->publish($event);
        }

        return $this->transactionEntityMapper->mapEntityToData($transaction);
    }
}
