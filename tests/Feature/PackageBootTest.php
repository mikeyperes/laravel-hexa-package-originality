<?php

namespace Tests\Feature;

use hexa_package_originality\Providers\OriginalityServiceProvider;
use hexa_package_originality\Services\OriginalityService;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/** The package starts inside the application with its service, pages and sign-in rules in place. */
final class PackageBootTest extends TestCase
{
    /** The provider loads, its settings are read and its service can be built. */
    public function test_the_package_starts(): void
    {
        $this->assertArrayHasKey(OriginalityServiceProvider::class, $this->app->getLoadedProviders());
        $this->assertNotEmpty(config('originality.version'));
        $this->assertInstanceOf(OriginalityService::class, app(OriginalityService::class));
        foreach (File::allFiles(dirname(__DIR__, 2).'/resources/views') as $file) {
            $name = str_replace(['/', '.blade.php'], ['.', ''], $file->getRelativePathname());
            $this->assertTrue(view()->exists('originality::'.$name), $name);
        }
    }

    /** Every page and paid action needs a signed-in, unlocked user whose role allows it. */
    public function test_every_route_is_behind_sign_in(): void
    {
        $checked = 0;
        foreach (app('router')->getRoutes() as $route) {
            if (! str_starts_with($route->getActionName(), 'hexa_package_originality\\')) {
                continue;
            }
            foreach (['auth', 'locked', 'system_lock', 'two_factor', 'role'] as $rule) {
                $this->assertContains($rule, $route->gatherMiddleware(), $route->uri());
            }
            $checked++;
        }
        $this->assertGreaterThan(0, $checked);
    }
}
