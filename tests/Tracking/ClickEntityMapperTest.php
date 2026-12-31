<?php

namespace Cashback\Tests\Tracking;

use Cashback\Tests\TestCase;
use Cashback\Tracking\Entities\Click;
use Cashback\Tracking\Mappers\ClickEntityMapper;
use DateTimeImmutable;

final class ClickEntityMapperTest extends TestCase
{
    public function test_an_anonymous_click_without_an_offer_survives_a_round_trip(): void
    {
        $click = new Click(
            id: 'c1',
            clickRef: 'ref-1',
            userId: null,
            merchantId: 13,
            offerId: null,
            affiliateNetworkId: 7,
            destinationUrl: 'https://merchant.example',
            trackingUrl: 'https://network.example/out',
            clickedAt: new DateTimeImmutable('2024-03-01T12:00:00Z'),
        );
        $mapper = new ClickEntityMapper();

        $this->assertEquals($click, $mapper->mapDataToEntity($mapper->mapEntityToData($click)));
    }
}
