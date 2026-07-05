<?php

namespace Safqi\AppsSdk;

/**
 * The runtime handle passed to every app hook (head, onInstall, boot, …).
 * Gives an app typed, read-only access to the tenant it runs for (by id) and
 * its resolved settings — without the app ever touching platform tables.
 *
 * Deliberately platform-agnostic: it exposes the tenant id, not the tenant
 * model, so an external app never has to depend on the platform's Eloquent
 * models. Read settings with setting()/settings().
 */
class Context
{
    /**
     * @param  array<string, mixed>  $settings
     */
    public function __construct(
        public readonly int $tenantId,
        public readonly array $settings = [],
    ) {}

    public function tenantId(): int
    {
        return $this->tenantId;
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        return $this->settings[$key] ?? $default;
    }

    /**
     * @return array<string, mixed>
     */
    public function settings(): array
    {
        return $this->settings;
    }
}
