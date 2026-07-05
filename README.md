# safqi/apps-sdk

The SDK for building **self-contained apps** for the Safqi multi-tenant commerce
platform. It is the stable contract surface an **external** app package compiles
against — without depending on the whole platform — plus the authoring docs and
the AI skill that teach an agent *what an app is and how to build one*.

## What's in here

- `Safqi\AppsSdk\App` — optional base class for an app's hooks
  (`head`, `onInstall`, `onUninstall`, `onUpgrade`, `boot`, `listeners`).
  An app needs **no** PHP class at all — a `manifest.php` + convention files is a
  complete app. Extend this only to add behavior.
- `Safqi\AppsSdk\Context` — the read-only handle passed to every hook: the
  tenant **id** it runs for and the resolved **settings**. Deliberately
  platform-agnostic (no Eloquent models).
- `docs/app-authoring.md` — the full authoring reference.
- `skills/app-feature/` — a Claude Code skill; the generator copies it into every
  new app repo so the AI knows the conventions.

## Usage

Most apps are scaffolded with the generator rather than by hand:

```bash
npx create-safqi-app reviews --with=hooks,webhooks
```

That produces a standalone repo that already `require`s this SDK. To add it
manually:

```json
{
    "require": { "safqi/apps-sdk": "^1.0" }
}
```

```php
use Safqi\AppsSdk\App;
use Safqi\AppsSdk\Context;

class ReviewsApp extends App
{
    public function head(Context $ctx): ?string
    {
        $id = $ctx->setting('widget_id');

        return $id ? '<script src="https://cdn.example.com/'.$id.'.js"></script>' : null;
    }
}
```

Point the manifest at the class with `'hooks' => ReviewsApp::class`.

## Tests

```bash
composer install
composer test   # or: vendor/bin/phpunit
```

See `docs/app-authoring.md` and the `app-feature` skill for the full contract.
