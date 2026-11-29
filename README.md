# laravel-hexa-package-originality

Submit text to Originality.ai for AI detection and return provider results through a service and a raw test page.

## Identity

- Kind · Laravel package
- Package slug · `originality`
- Composer · `hexawebsystems/laravel-hexa-package-originality`
- PHP namespace · `hexa_package_originality`
- Version · `2.0.8`
- Requires PHP · `^8.2`
- Installed on · Publish

## Features

- Call `OriginalityService::detect()` in `src/Services/OriginalityService.php` to score text. The service records detector usage and offers a connection probe.
- Use the settings page to save the key, toggle detection or debug mode, and test the connection.

## How it is used

These routes use the application’s authenticated web and role middleware.

| Route | Name |
| --- | --- |
| `GET /originality/settings` | `originality.settings` |
| `POST /originality/settings` | `originality.settings.save` |
| `POST /originality/test` | `originality.test` |
| `GET /raw-originality` | `originality.raw` |
| `POST /originality/detect` | `originality.detect` |

## Settings

- `originality_enabled` defaults to `true`. `originality_debug_mode` defaults to `false`. Change both on the Originality settings page.
- The settings page stores the API key in Core credentials. The service can also read the legacy `originality_api_key` setting.

## What it calls

Originality.ai scan API and Hexa Core credential storage, settings, AI transaction recording, and outbound HTTP client.

## Code layout

- `src/` contains the provider and package implementation.
- `routes/` registers the package’s web routes.
- `config/` holds package defaults.
- `resources/` contains the package views and any browser assets.

## Tests

Coverage lives in `tests/Feature/OriginalityServiceTest.php`.

From the Publish application root, run `vendor/bin/phpunit packages/hexawebsystems/laravel-hexa-package-originality/tests`.
