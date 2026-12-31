<?php

namespace Cashback\Tracking\Mappers;

use Cashback\Tracking\Entities\Click;
use Cashback\Tracking\DTOs\ClickData;

class ClickEntityMapper
{
    public function mapEntityToData(Click $entity): ClickData
    {
        return new ClickData(
            id: $entity->id(),
            userId: $entity->userId() ?? '',
            clickRef: $entity->clickRef(),
            merchantId: $entity->merchantId(),
            offerId: $entity->offerId(),
            affiliateNetworkId: $entity->affiliateNetworkId(),
            destinationUrl: $entity->destinationUrl(),
            trackingUrl: $entity->trackingUrl(),
            clickedAt: $entity->clickedAt(),
        );
    }

    public function mapDataToEntity(ClickData $data): Click
    {
        return new Click(
            id: $data->id,
            userId: $data->userId !== '' ? $data->userId : null,
            merchantId: $data->merchantId,
            offerId: $data->offerId,
            affiliateNetworkId: $data->affiliateNetworkId,
            destinationUrl: $data->destinationUrl,
            trackingUrl: $data->trackingUrl,
            clickedAt: $data->clickedAt,
            clickRef: $data->clickRef,
        );
    }
}
