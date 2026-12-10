<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** One English source: the public site offers ten languages translated in the browser, the admin edits English only. */
class LanguageSwitcherTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::create(['email' => 'hi@example.com', 'phone_number' => '62800000000', 'address' => 'Jakarta', 'bank' => 'b', 'account_name' => 'n', 'account_number' => '1', 'description_summary' => 'Holomoc']);
    }

    private function admin(): User
    {
        return User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => bcrypt('Passw0rd!'), 'role' => 0, 'status' => 1]);
    }

    public function test_the_switcher_lists_ten_languages_with_flags_and_english_first(): void
    {
        $this->assertTrue(config('holomoc.auto_translate'));
        $html = $this->get('/')->assertOk()->assertSee('<html lang="en"', false)->getContent();

        $langs = config('holomoc.languages');
        $this->assertCount(10, $langs);
        $this->assertSame('en', $langs[0]['code']);

        foreach ($langs as $l) {
            $this->assertStringContainsString('data-lang="' . $l['code'] . '"', $html);
            $this->assertFileExists(public_path('revamp/flags/' . $l['flag']), "Flag file missing for {$l['code']}");
        }
        $this->assertStringContainsString('data-langsel', $html);
        $this->assertStringContainsString('id="google_translate_element"', $html);
    }

    public function test_the_server_always_renders_english_whatever_the_old_cookie_says(): void
    {
        $this->withCookie('locale', 'id')->get('/inquiry')->assertOk()->assertSee('<html lang="en"', false)->assertDontSee('Kirim permintaan');
        $this->get('/lang/id');
        $this->get('/')->assertSee('Request a quote')->assertDontSee('Minta penawaran');
    }

    public function test_the_admin_has_no_second_language_to_edit(): void
    {
        $this->actingAs($this->admin());

        $this->get('/admin/cms')->assertOk()->assertDontSee('Edit in Indonesian')->assertDontSee('Indonesian version');
        $this->get('/admin/cms/home?lang=id')->assertOk()->assertDontSee('Bahasa Indonesia')->assertDontSee('No Bahasa Indonesia version');
        $this->get('/admin/dashboard')->assertOk()->assertDontSee('title="Translations"', false);
    }
}
