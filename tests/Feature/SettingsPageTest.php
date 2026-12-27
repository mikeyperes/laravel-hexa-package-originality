<?php

namespace Tests\Feature;

use hexa_core\Models\ActivityLog;
use hexa_core\Models\Setting;
use hexa_core\Models\User;
use hexa_core\Services\CredentialService;
use hexa_package_originality\Services\OriginalityService;
use Tests\TestCase;

/** The settings page that Core's shared part gives Originality.ai, and that the check reads what is saved there. */
final class SettingsPageTest extends TestCase
{
    /** An administrator sees how to get the key, the two switches and the link to the test page; nobody else gets in. */
    public function test_the_page_is_originalitys_and_never_shows_the_key(): void
    {
        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
        $this->get('/originality/settings')->assertRedirect();
        $this->actingAs($this->user('user'))->get('/originality/settings')->assertForbidden();

        app(CredentialService::class)->store('originality', 'api_key', 'example-key-123456');
        $this->actingAs($this->user('admin'))->get('/originality/settings')->assertOk()->assertDontSee('example-key-123456')
            ->assertSeeInOrder(['Originality.ai Settings', 'How to set up Originality.ai API Key', 'href="https://app.originality.ai/home/api-token-dashboard"', '3456', 'Change', 'Enable Originality.ai', 'Debug Mode', route('originality.raw')], false);
    }

    /** What is switched on the page is what the check reads, and the log says which switch changed. */
    public function test_the_switches_are_what_the_check_reads(): void
    {
        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
        $this->actingAs($this->user('admin'));
        $check = app(OriginalityService::class);
        $this->assertSame([true, false], [$check->isEnabled(), $check->isDebugMode()]);

        $this->postJson('/originality/settings', ['enabled' => '1', 'debug_mode' => '1'])->assertOk();
        $this->assertSame([true, true, '1'], [$check->isEnabled(), $check->isDebugMode(), Setting::getValue('originality_debug_mode')]);
        $this->postJson('/originality/settings', ['enabled' => '0', 'debug_mode' => '1'])->assertOk();
        $this->assertSame([false, true], [$check->isEnabled(), $check->isDebugMode()]);
        $this->assertSame(['Debug Mode', 'the main switch'], ActivityLog::query()->where('category', 'originality')->orderBy('id')->pluck('description')->map(fn (string $line): string => rtrim(explode('Changed: ', $line)[1], '.'))->all());
    }

    /** The test button gives the check's own answer; without a key nothing is sent. */
    public function test_the_test_button_gives_the_checks_answer(): void
    {
        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
        $this->actingAs($this->user('admin'))->postJson('/originality/settings/test')->assertOk()->assertExactJson(['success' => false, 'message' => 'Originality.ai API key not configured.']);
    }

    /** A made-up person with this role. */
    private function user(string $role): User
    {
        return User::create(['name' => 'Example '.$role, 'email' => $role.'@example.com', 'password' => bcrypt('example-password'), 'role' => $role]);
    }
}
