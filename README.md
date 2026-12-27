# laravel-hexa-package-originality

Sends a text to Originality.ai and returns how likely it is that a person or AI wrote it. It asks only for the AI check, never for the plagiarism check, and does not change the text.

## Identity

- Kind: Laravel package
- Package slug: `originality`
- Composer name: `hexawebsystems/laravel-hexa-package-originality`
- PHP namespace: `hexa_package_originality`
- Version: `2.1.0`
- Installed on: Publish

## Required packages and tools

- PHP `^8.2`: the language, declared in `composer.json`.
- Laravel: routes, views and logging. Not declared in `composer.json`.
- Alpine.js: the buttons and forms on the pages, loaded by the host's layout.
- Hexa Core `^11.20.0`: the settings page, credential and settings storage, page layout, sign-in and role checks, package card, activity log, the record of AI requests and the protected web client.

## Features

- **AI-text check.** `OriginalityService::detect($text)` returns `success`, `message` and, on success, `data` with `original_score`, `ai_score`, `classification`, `credits_used` and the full answer in `raw`. `sentences` is always empty. It uses the `turbo` model. Main file: `src/Services/OriginalityService.php`.
- **On and off.** `isEnabled()` reads the setting. When off, `detect()` refuses and sends nothing.
- **Debug mode.** Only the first three sentences are sent.
- **Connection test.** `testConnection()` sends one short sentence with the saved key to the `lite` model and reports the credits it used when the answer states them. It also runs when the check is off.
- **Usage record.** Every request is recorded through Hexa Core with its characters, words, credits and outcome.

## How it is used

Every route needs a signed-in user whose role allows that route name (`web`, `auth`, `locked`, `system_lock`, `two_factor`, `role`).

| Route | Name | What it does |
| --- | --- | --- |
| `GET /originality/settings` | `originality.settings` | Settings page |
| `POST /originality/settings` | `originality.settings.save` | Saves the settings |
| `POST /originality/settings/test` | `originality.settings.test` | Connection test |
| `GET /raw-originality` | `originality.raw` | Test page for a text |
| `POST /originality/detect` | `originality.detect` | Checks `text`, at least 10 characters |

The package has no commands.

## Settings

- The Originality.ai key: Hexa Core credential `originality` / `api_key`, no default. Set it at `/originality/settings`. While that is empty, the older setting `originality_api_key` is still read; a saved key goes before it.
- `originality_enabled`: whether checks run. Default on, changed at `/originality/settings`.
- `originality_debug_mode`: sends only three sentences. Default off, changed at `/originality/settings`.
- `originality_status`: the answer of the last connection test, without the key.
- `originality.enabled` and `originality.api_url` in `config/originality.php`: the starting value of the switch, and the address checks are sent to.
- `originality.version`: the package version.

## Extension points

- `originality.api_url`: the host can send checks to another address.
- The package offers no events and no contracts.

## What it calls

- Hexa Core: `CredentialService`, `Setting`, `SafeOutboundHttpClient`, `AiTransactionRecorder`, `PackageRegistryService` and the shared settings page in `Library\ServiceSettings`, which `SettingsService` fills in.
- Originality.ai, at `api.originality.ai`: its scan, version 3. No redirects, at most 4 MB and 30 seconds (15 for the connection test).

## Code layout

- `src/Services/`: the connection to Originality.ai.
- `src/Http/Controllers/`: the pages and their actions.
- `src/Providers/`: the service provider.
- `config/` and `routes/`: defaults and routes.
- `resources/views/`: the settings page, its card on the application's settings page, and the test page.
- `tests/`: the tests.

## Tests

Covered: the request and its limits, the result fields and credits, failures without showing the key, the settings page, its switches and who may open it, and that the package starts with every route behind sign-in.

Run from the application root: `php scripts/test-packages.php --package=laravel-hexa-package-originality`
