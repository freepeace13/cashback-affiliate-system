<?php

namespace Cashback\Tests\Payouts;

use Cashback\Payouts\Entities\PayoutRequest;
use Cashback\Payouts\ValueObjects\PayoutStatus;
use Cashback\Tests\TestCase;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;

final class PayoutRequestTest extends TestCase
{
    public function test_it_moves_from_requested_to_paid(): void
    {
        $at = new DateTimeImmutable();
        $payout = $this->payout(PayoutStatus::REQUESTED);

        $payout->approve($at);
        $payout->markProcessing($at);
        $payout->complete($at);

        $this->assertSame(PayoutStatus::PAID, $payout->status()->value());
    }

    #[DataProvider('openStatuses')]
    public function test_an_open_payout_can_fail(string $status): void
    {
        $payout = $this->payout($status);

        $payout->fail(new DateTimeImmutable(), 'Rejected by provider');

        $this->assertSame(PayoutStatus::FAILED, $payout->status()->value());
        $this->assertSame('Rejected by provider', $payout->failureReason());
    }

    /** @return iterable<string, array{string}> */
    public static function openStatuses(): iterable
    {
        yield 'requested' => [PayoutStatus::REQUESTED];
        yield 'approved' => [PayoutStatus::APPROVED];
        yield 'processing' => [PayoutStatus::PROCESSING];
    }

    #[DataProvider('finalStatuses')]
    public function test_a_finished_payout_cannot_fail(string $status): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("Payout cannot be failed from status [{$status}]");

        $this->payout($status)->fail(new DateTimeImmutable(), 'Too late');
    }

    /** @return iterable<string, array{string}> */
    public static function finalStatuses(): iterable
    {
        yield 'paid' => [PayoutStatus::PAID];
        yield 'failed' => [PayoutStatus::FAILED];
    }

    private function payout(string $status): PayoutRequest
    {
        return new PayoutRequest(
            id: 1,
            uuid: 'uuid-1',
            userId: 7,
            status: new PayoutStatus($status),
            amount: 600,
            currency: 'USD',
            method: 'bank',
            destinationDetails: null,
            requestedAt: new DateTimeImmutable(),
        );
    }
}
