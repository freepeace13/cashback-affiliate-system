<?php

namespace Cashback\Tests\Offers;

use Cashback\Offers\DTOs\OfferData;
use Cashback\Offers\DTOs\Queries\ListActiveOffersQuery;
use Cashback\Offers\DTOs\Queries\ListOffersQuery;
use Cashback\Offers\Mappers\OfferEntityMapper;
use Cashback\Offers\Queries\ListActiveOffersHandler;
use Cashback\Offers\Queries\ListOffersHandler;
use Cashback\Offers\Services\OfferListProjector;
use Cashback\Tests\Doubles\InMemoryOfferRepository;
use Cashback\Tests\TestCase;

final class ListOffersHandlerTest extends TestCase
{
    public function test_list_offers_includes_inactive_offers_and_list_active_does_not(): void
    {
        $row = fn (int $id, string $status): array => [
            'id' => $id,
            'merchant_id' => 1,
            'affiliate_network_id' => 1,
            'title' => 'Offer '.$id,
            'description' => null,
            'tracking_url' => 'https://track.example/'.$id,
            'cashback_type' => 'percentage',
            'cashback_value' => 1.0,
            'currency' => 'USD',
            'status' => $status,
            'starts_at' => null,
            'ends_at' => null,
        ];
        $repository = new InMemoryOfferRepository([$row(1, 'active'), $row(2, 'inactive')]);
        $projector = new OfferListProjector(new OfferEntityMapper());
        $id = fn (OfferData $data): int => $data->id;

        $all = (new ListOffersHandler($repository, $projector))->handle(new ListOffersQuery());
        $active = (new ListActiveOffersHandler($repository, $projector))->handle(new ListActiveOffersQuery());

        $this->assertSame([1, 2], array_map($id, $all));
        $this->assertSame([1], array_map($id, $active));
    }
}
