<?php

namespace App\Support\Plans;

readonly class Plan
{
    /**
     * @param  array<string, mixed>  $limits
     */
    public function __construct(
        public string $key,
        public string $name,
        public array $limits,
    ) {
    }

    public function limit(string $key, mixed $default = null): mixed
    {
        return $this->limits[$key] ?? $default;
    }
}
