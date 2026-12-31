<?php

namespace Cashback\Offers\DTOs\Actions;

use Cashback\Offers\Enums\OfferStatus;
use Cashback\Support\ActionData;
use Illuminate\Validation\Rule;

class CreateOfferData extends ActionData
{
    public function __construct(
        public string $title,
        public ?string $description,
        public string $trackingUrl,
        public string $cashbackType,
        public string $cashbackValue,
        public string $currency,
        public string $status,
        public int $merchantId,
        public int $affiliateNetworkId,
        public ?string $startsAt = null,
        public ?string $endsAt = null,
    ) {}

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'trackingUrl' => ['required', 'url'],
            'cashbackType' => ['required', Rule::in(['percentage', 'flat'])],
            'cashbackValue' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::enum(OfferStatus::class)],
            'merchantId' => ['required', 'integer', 'min:1'],
            'affiliateNetworkId' => ['required', 'integer', 'min:1'],
            'startsAt' => ['nullable', 'string', 'date'],
            'endsAt' => ['nullable', 'string', 'date'],
        ];
    }
}
