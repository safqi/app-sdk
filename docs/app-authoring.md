# App authoring reference (safqi/apps-sdk)

The authoritative, always-open recipe is the **`app-feature` skill**
(`skills/app-feature/SKILL.md`). This file is the human-readable companion.

## What the SDK gives you

An external app compiles against a tiny, stable surface — never the whole
platform:

- **`Safqi\AppsSdk\App`** — optional base class for hooks. Methods (all no-op
  defaults): `head(Context): ?string`, `onInstall(Context)`, `onUninstall(Context)`,
  `onUpgrade(Context, $from, $to)`, `boot(Context)`, `listeners(): array`.
- **`Safqi\AppsSdk\Context`** — the read-only handle every hook receives:
  `tenantId(): int`, `setting(string $key, $default = null)`, `settings(): array`.
  It exposes the tenant **id**, not the tenant model — apps stay decoupled from
  platform Eloquent.
- **`Safqi\AppsSdk\AppRegistrar`** — the registration contract. An app package's
  service provider resolves it from the container and calls
  `addPath(<dir with manifest.php>)` in `boot()`. The platform's Discovery scans
  the registered paths, so a `composer require` is the only install step.

## Anatomy of an app package

```
{vendor}/{slug}/
├── composer.json          # requires safqi/apps-sdk; PSR-4 Safqi\Apps\{Name}\;
│                          # extra.laravel.providers → the auto-register provider
├── manifest.php           # identity + settings + pricing + permissions + hooks FQCN
├── src/
│   ├── {Name}Provider.php # boot(): $this->app->make(AppRegistrar::class)->addPath(dirname(__DIR__))
│   ├── {Name}App.php      # optional hooks (extends Safqi\AppsSdk\App)
│   ├── Controllers/ …     # optional api controllers
│   └── Webhooks/ …        # optional inbound webhook handlers
├── routes/{api,web,webhooks}.php         # auto-loaded by presence
├── resources/
│   └── views/head.blade.php              # optional <head> injection ($settings available)
├── database/migrations/                  # run by the platform's migrate
├── tests/                                # required
└── .claude/skills/app-feature/           # the AI skill, embedded
```

## Manifest, settings, injection kinds, tiers, events, capability providers

All covered in the `app-feature` skill — read it. Key facts:

- **Category** is a plain string (`marketing|analytics|sales|shipping|payment|
  productivity|other`) — external apps need no platform enum.
- **`hooks`** in the manifest is the FQCN of the hooks class; the platform
  resolves it across namespaces (validated as a subclass of `Safqi\AppsSdk\App`).
- **Settings field types**: `text, textarea, number, boolean, select, color,
  secret, url, email, image`.
- **Three injection kinds**: head (raw HTML), UI slot (widget component),
  capability provider (backend interface — shipping/payment).
- **Tiers**: 1 head+settings (no class) · 2 events/webhooks · 3 provider/custom JSX.

## Discovery & install

- **Local:** add the package as a Composer *path* repository in a platform
  checkout, `composer require {vendor}/{slug}:"*@dev"`, then `php artisan apps:list`.
- **Deploy:** push to git, then in the platform:
  `php artisan apps:add-external {vendor}/{slug} {git-url}`.

## Scaffolding

`npx create-safqi-app {name} --with=hooks,api,web,webhooks,migration`
generates the whole package (this SDK as a dependency, provider, manifest,
convention files, tests, and this doc + the skill).

**No build:** external apps are Tier-1/2 and install with a plain
`composer require` — no `npm run build`, ever. Config UI is the platform's
runtime-generated settings form (from your manifest `settings`); head injection
is Blade. Custom admin **React** pages would need the platform SPA build, so
they're **first-party only** (`php artisan make:app` in-repo), not for external
packages.
