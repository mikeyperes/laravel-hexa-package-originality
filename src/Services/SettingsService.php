<?php

declare(strict_types=1);

namespace hexa_package_originality\Services;

use hexa_core\Library\ServiceSettings\ServiceSettings;

/** Originality.ai's settings: how to get its key, its two switches and its connection test, kept by Core's shared settings. */
final class SettingsService extends ServiceSettings
{
    /** Names the service, what it needs and its test. */
    public function __construct(OriginalityService $originality)
    {
        parent::__construct(
            slug: 'originality',
            title: 'Originality.ai',
            intro: 'Says how likely it is that a person or AI wrote a text. While it is on, it is included in pipeline AI detection scans.',
            test: $originality->testConnection(...),
            credential: ['key' => 'api_key', 'label' => 'Originality.ai API Key', 'help' => 'Uses X-OAI-API-KEY header. Get your key from the API Token Dashboard.'],
            extraView: 'originality::settings.links',
            steps: [
                'Create an account at [app.originality.ai](https://app.originality.ai/signup) and subscribe to Enterprise plan.',
                'Go to the [API Token Dashboard](https://app.originality.ai/home/api-token-dashboard) and generate your API key. Docs: [API v2 docs](https://docs.originality.ai/api-v2-0-new).',
                'Rate limit: 500 req/min. Disable auto top-up in [account settings](https://app.originality.ai/home/account#topup).',
            ],
            switches: ['debug_mode' => ['label' => 'Debug Mode', 'help' => 'Sends only first 3 sentences to save credits.']],
        );
    }
}
