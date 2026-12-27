# What this package owns

The connection to Originality.ai, the outside service that gives us AI-text checks.

- `api.originality.ai`: the service's own address; only this package sends requests to it.

## How to call it

- Call `hexa_package_originality\Services\OriginalityService`: AI-text checks from Originality.ai.
