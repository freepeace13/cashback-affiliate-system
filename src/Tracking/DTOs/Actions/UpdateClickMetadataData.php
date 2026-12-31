<?php

namespace Cashback\Tracking\DTOs\Actions;

final class UpdateClickMetadataData
{
    /** @param array<string, mixed> $metadata partial metadata to merge into the click */
    public function __construct(
        public readonly string $clickRef,
        public readonly array $metadata,
    ) {}
}
