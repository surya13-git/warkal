<?php

namespace App\Support;

use App\Enums\StoreState;

final readonly class StoreStatus
{
    public function __construct(
        public StoreState $state,
        public string $label,
        public ?string $closesAt = null,
        public ?string $opensAt = null,
    ) {}

    public function isOpen(): bool
    {
        return $this->state === StoreState::Open;
    }

    public function isTemporarilyClosed(): bool
    {
        return $this->state === StoreState::TemporarilyClosed;
    }
}
