<?php

declare(strict_types=1);

namespace hexa_package_originality\Http\Controllers;

use hexa_core\Library\ServiceSettings\ServiceSettingsController;
use hexa_package_originality\Services\SettingsService;

/** Originality.ai's settings page, saving and test button: Core's shared ones, with Originality.ai's settings. */
final class SettingsController extends ServiceSettingsController
{
    /** Gives Core's page Originality.ai's settings. */
    public function __construct(SettingsService $settings)
    {
        parent::__construct($settings);
    }
}
