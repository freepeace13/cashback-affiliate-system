<?php

namespace Cashback\Offers\Actions;

use Cashback\Offers\Contracts\Actions\UpdatesMerchantAction as UpdatesMerchantActionContract;
use Cashback\Offers\DTOs\Actions\UpdateMerchantData;
use Cashback\Offers\DTOs\MerchantData;
use Cashback\Offers\Entities\Merchant;
use Cashback\Offers\Exceptions\MerchantNotFound;
use Cashback\Offers\Mappers\MerchantEntityMapper;
use Cashback\Offers\Repositories\MerchantRepository;

class UpdateMerchantAction implements UpdatesMerchantActionContract
{
    public function __construct(
        private MerchantRepository $merchants,
        private MerchantEntityMapper $merchantEntityMapper,
    ) {}

    public function update(UpdateMerchantData $data): MerchantData
    {
        $validated = $data->validate();

        $existing = $this->merchants->find($validated['id']);
        if ($existing === null) {
            throw new MerchantNotFound('Merchant not found for update');
        }

        $updated = new Merchant(
            id: $existing->id(),
            name: $validated['name'],
            slug: $validated['slug'],
            status: $validated['status'] ?? $existing->status(),
            websiteUrl: $validated['website_url'] ?? '',
            logoUrl: $validated['logo_url'] ?? '',
        );

        $this->merchants->update($updated);

        return $this->merchantEntityMapper->mapEntityToData($updated);
    }
}
