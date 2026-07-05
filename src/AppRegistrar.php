<?php

namespace Safqi\AppsSdk;

/**
 * Collects app directories contributed at runtime by externally-installed
 * Composer app packages. Each such package ships a tiny Laravel service
 * provider whose boot() calls AppRegistrar::addPath(<package root>) — the
 * folder that directly contains the app's manifest.php. The platform binds this
 * as a container singleton and its Discovery reads the paths at scan time, so
 * provider registration order does not matter (paths are added in boot(), which
 * runs after the platform has bound the singleton in register()).
 *
 * This is the SDK's registration contract: an external app announces itself by
 * resolving Safqi\AppsSdk\AppRegistrar from the container and calling addPath().
 */
class AppRegistrar
{
    /** @var array<int, string> */
    private array $paths = [];

    /**
     * Register a single app directory (the folder that directly contains
     * manifest.php). Idempotent — duplicate paths are ignored.
     */
    public function addPath(string $path): void
    {
        $path = rtrim($path, '/');

        if ($path !== '' && ! in_array($path, $this->paths, true)) {
            $this->paths[] = $path;
        }
    }

    /**
     * @return array<int, string>
     */
    public function paths(): array
    {
        return $this->paths;
    }
}
