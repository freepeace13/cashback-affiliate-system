<?php

namespace Cashback\Tests\Offers;

use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Validation\ValidationException;
use Cashback\Offers\Actions\CreateOfferAction;
use Cashback\Offers\DTOs\Actions\CreateOfferData;
use Cashback\Offers\Mappers\OfferEntityMapper;
use Cashback\Tests\Doubles\InMemoryOfferRepository;
use Cashback\Tests\TestCase;

final class CreateOfferTest extends TestCase
{
    public function test_it_creates_an_offer_from_dto(): void
    {
        $repository = new InMemoryOfferRepository();
        $action = new CreateOfferAction($repository, new OfferEntityMapper());

        $data = new CreateOfferData(
            title: $this->faker->sentence(3),
            description: $this->faker->sentence(),
            trackingUrl: $this->faker->url(),
            cashbackType: 'percentage',
            cashbackValue: '5',
            currency: 'USD',
            status: 'active',
            merchantId: 1,
            affiliateNetworkId: 1,
        );

        $returned = $action->create($data);

        $this->assertSame($data->title, $returned->title);

        $offers = $repository->listActiveOffers();
        $this->assertCount(1, $offers);

        $created = $offers[0];
        $this->assertSame($data->title, $created->title());
        $this->assertSame($data->description, $created->description() ?? '');
        $this->assertSame($data->trackingUrl, $created->trackingUrl());
        $this->assertSame($data->cashbackType, $created->cashbackType());
        $this->assertSame($data->cashbackValue, (string) $created->cashbackValue());
        $this->assertSame($data->currency, $created->currency());
        $this->assertSame($data->status, $created->status()->value);
        $this->assertSame($data->merchantId, $created->merchantId());
        $this->assertSame($data->affiliateNetworkId, $created->affiliateNetworkId());
    }

    public function test_it_persists_optional_availability_window(): void
    {
        $repository = new InMemoryOfferRepository();
        $action = new CreateOfferAction($repository, new OfferEntityMapper());

        $data = new CreateOfferData(
            title: 'Scheduled',
            description: null,
            trackingUrl: 'https://example.com/track',
            cashbackType: 'percentage',
            cashbackValue: '3',
            currency: 'USD',
            status: 'active',
            merchantId: 1,
            affiliateNetworkId: 1,
            startsAt: '2024-01-01',
            endsAt: '2024-12-31',
        );

        $action->create($data);

        $offers = $repository->listActiveOffers();
        $this->assertCount(1, $offers);
        $this->assertNotNull($offers[0]->startsAt());
        $this->assertNotNull($offers[0]->endsAt());
    }

    #[DataProvider('invalidChoices')]
    public function test_it_rejects_unknown_status_and_cashback_type(string $cashbackType, string $status): void
    {
        $action = new CreateOfferAction(new InMemoryOfferRepository(), new OfferEntityMapper());

        $this->expectException(ValidationException::class);

        $action->create(new CreateOfferData(
            title: 'Offer',
            description: null,
            trackingUrl: 'https://example.com/track',
            cashbackType: $cashbackType,
            cashbackValue: '3',
            currency: 'USD',
            status: $status,
            merchantId: 1,
            affiliateNetworkId: 1,
        ));
    }

    /** @return iterable<string, array{string, string}> */
    public static function invalidChoices(): iterable
    {
        yield 'status' => ['flat', 'bogus'];
        yield 'cashback type' => ['bogus', 'active'];
    }
}
