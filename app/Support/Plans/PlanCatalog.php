<?php

namespace App\Support\Plans;

use InvalidArgumentException;

class PlanCatalog
{
    /**
     * @param  array<string, array{name: string, limits: array<string, mixed>}>  $plans
     */
    public function __construct(
        protected array $plans,
    ) {
    }

    public function default(): Plan
    {
        return $this->for(config('plans.default', 'free'));
    }

    public function for(string $key): Plan
    {
        $plan = $this->plans[$key] ?? null;

        if (! $plan) {
            throw new InvalidArgumentException("Unknown plan [{$key}].");
        }

        return new Plan($key, $plan['name'], $plan['limits']);
    }

    /**
     * @return array<string, Plan>
     */
    public function all(): array
    {
        return collect($this->plans)
            ->filter(fn (mixed $plan): bool => is_array($plan) && array_key_exists('name', $plan) && array_key_exists('limits', $plan))
            ->map(fn (array $plan, string $key) => new Plan($key, $plan['name'], $plan['limits']))
            ->all();
    }
}
