<?php

namespace Safqi\AppsSdk;

/**
 * Optional base class for an app's hooks. An app needs NO PHP class at all —
 * a manifest.php plus convention files (routes/, database/migrations/,
 * resources/views/head.blade.php, resources/js/Admin/) is a complete app.
 *
 * Extend this only to add behavior: dynamic <head> output, install/uninstall
 * side effects, event listeners, or a per-request boot hook. Every method has
 * a safe no-op default, so override just what you need.
 *
 * This is the canonical base an EXTERNAL app package extends. The Safqi
 * platform ships a thin App\Core\Apps\App subclass so its in-repo apps keep
 * their historical parent; both are recognized by the app engine.
 */
abstract class App
{
    /**
     * HTML injected into <head> for this app. Return null to fall back to the
     * app's resources/views/head.blade.php (rendered with `settings`), if any.
     */
    public function head(Context $ctx): ?string
    {
        return null;
    }

    /** Called once when a tenant installs the app (after the row + perms exist). */
    public function onInstall(Context $ctx): void {}

    /** Called when a tenant uninstalls the app (before the row is deleted). */
    public function onUninstall(Context $ctx): void {}

    /** Called when an installed app's version advances past the stored one. */
    public function onUpgrade(Context $ctx, string $from, string $to): void {}

    /** Called once per request for each installed app, after auth resolves. */
    public function boot(Context $ctx): void {}

    /**
     * Data for one storefront section this app contributes.
     *
     * An app declares its sections in `manifest.storefront.sections[]` and the
     * merchant adds them from the theme builder like any other block. At render
     * time the theme fetches `GET /api/apps/{slug}/sections/{key}` and this
     * method answers with a NORMALISED payload the theme renders using its own
     * components:
     *
     *     [
     *       'title'  => 'وصفات مختارة',            // optional
     *       'layout' => 'swipe'|'grid'|'list',      // optional; falls back to
     *                                               // the manifest declaration
     *       'items'  => [[
     *         'image'    => 'https://…',            // optional
     *         'title'    => 'V60',
     *         'subtitle' => '١٥ غرام · ٢٥٠ مل',     // optional
     *         'badge'    => 'جديد',                 // optional
     *         'link'     => '/brew-guide?r=v60',    // optional
     *       ]],
     *     ]
     *
     * Returning data rather than markup is what lets ONE implementation render
     * inside every theme, in-repo and marketplace alike, on-brand and with no
     * JavaScript shipped by the app. Return [] to render nothing.
     *
     * @param  string  $key  the section key from the manifest
     * @param  array<string, mixed>  $config  the merchant's config for this section instance
     * @return array<string, mixed>
     */
    public function section(Context $ctx, string $key, array $config): array
    {
        return [];
    }

    /**
     * Event subscriptions: [EventClass::class => ListenerClass::class, ...].
     * Listeners only fire for tenants where this app is installed.
     *
     * @return array<class-string, class-string>
     */
    public function listeners(): array
    {
        return [];
    }
}
