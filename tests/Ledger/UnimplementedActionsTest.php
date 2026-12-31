<?php

namespace Cashback\Tests\Ledger;

use Cashback\Ledger\Actions\MovePendingToAvailable;
use Cashback\Ledger\Actions\PostPendingCashback;
use Cashback\Ledger\Actions\ReservePayoutFunds;
use Cashback\Ledger\Entities\LedgerEntry;
use Cashback\Ledger\Repositories\LedgerEntryRepository;
use Cashback\Ledger\Services\LedgerPostingService;
use Cashback\Ledger\ValueObjects\LedgerEntryID;
use Cashback\Support\NotImplemented;
use Cashback\Tests\TestCase;
use Closure;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Unfinished money movements must fail loudly instead of silently posting
 * nothing. Replace each case with real tests as the action is built.
 */
final class UnimplementedActionsTest extends TestCase
{
    /** @param Closure(LedgerEntryRepository): void $call */
    #[DataProvider('calls')]
    public function test_it_throws_instead_of_doing_nothing(Closure $call): void
    {
        $repository = new class implements LedgerEntryRepository {
            public function find(LedgerEntryID $id): ?LedgerEntry
            {
                return null;
            }

            public function listByUserId(string $userId): array
            {
                return [];
            }

            public function save(LedgerEntry $entry): void {}
        };

        $this->expectException(NotImplemented::class);

        $call($repository);
    }

    /** @return iterable<string, array{Closure(LedgerEntryRepository): void}> */
    public static function calls(): iterable
    {
        yield 'move pending to available' => [fn ($r) => (new MovePendingToAvailable($r))->move('7')];
        yield 'post pending cashback' => [fn ($r) => (new PostPendingCashback($r))->post('7', '1', 600, 'USD')];
        yield 'reserve payout funds' => [fn ($r) => (new ReservePayoutFunds($r))->reserve('7', '1', 600, 'USD')];
        yield 'reverse confirmed' => [fn ($r) => (new LedgerPostingService($r))->reverseConfirmedCashback('7', '1', 600, 'USD')];
        yield 'reverse pending' => [fn ($r) => (new LedgerPostingService($r))->reversePendingCashback('7', '1', 600, 'USD')];
    }
}
