<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Section;
use App\Models\Setting;
use App\Models\User;
use App\Support\Cms;
use App\Support\Microsite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['holomoc.auto_translate' => false]);
        Setting::create(['email' => 'hi@example.com', 'phone_number' => '62800000000', 'address' => 'Jakarta', 'bank' => 'b', 'account_name' => 'n', 'account_number' => '1', 'description_summary' => 'Summary', 'status' => 1]);
    }

    private function admin(): User
    {
        return User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => bcrypt('Passw0rd!'), 'role' => 0, 'status' => 1]);
    }

    private function product(array $over = []): Product
    {
        $s = Section::create(['name' => 'Display', 'slug' => 'display', 'order' => 1, 'status' => 1]);
        $c = Category::create(['section_id' => $s->id, 'name' => 'Signage', 'slug' => 'signage', 'order' => 1, 'status' => 1]);
        return Product::create($over + ['category_id' => $c->id, 'name' => 'Kiosk', 'slug' => 'kiosk', 'summary' => 'A self service kiosk', 'description' => '<p>Real copy.</p>', 'status' => 1, 'publish_status' => 'published']);
    }

    public function test_english_is_the_default_language(): void
    {
        $this->get('/')->assertOk()->assertSee('<html lang="en"', false)->assertSee('Request a quote')->assertDontSee('Minta penawaran');
    }

    public function test_visitor_can_switch_to_indonesian_and_back(): void
    {
        $this->get('/lang/id')->assertRedirect()->assertCookie('locale', 'id');
        $this->get('/')->assertOk()->assertSee('<html lang="id"', false)->assertSee('Minta penawaran')->assertSee('Integrator');

        $this->get('/lang/en')->assertRedirect();
        $this->get('/')->assertSee('<html lang="en"', false)->assertSee('Request a quote');
    }

    public function test_unknown_languages_are_rejected_and_the_visitor_returns_to_the_same_page(): void
    {
        $this->get('/lang/fr')->assertNotFound();
        $this->from('/articles')->get('/lang/id')->assertRedirect('/articles');
        $this->from('https://evil.example/x')->get('/lang/id')->assertRedirect(url('/'));
    }

    public function test_cookie_alone_restores_the_language(): void
    {
        $this->withCookie('locale', 'id')->get('/inquiry')->assertSee('Kirim permintaan');
    }

    public function test_records_use_the_indonesian_text_when_it_exists_and_fall_back_to_english(): void
    {
        $p = $this->product();
        $p->setTranslations('id', ['summary' => 'Kiosk swalayan', 'name' => '']);
        $p->save();

        $this->get('/display/signage/kiosk')->assertOk()->assertSee('A self service kiosk')->assertDontSee('Kiosk swalayan');

        $this->get('/lang/id');
        $this->get('/display/signage/kiosk')->assertOk()->assertSee('Kiosk swalayan')->assertSee('Kiosk');
        $this->assertSame('Kiosk', $p->fresh()->translation('id', 'name') ?? 'Kiosk');
    }

    public function test_the_admin_always_works_on_the_english_values(): void
    {
        $p = $this->product();
        $p->setTranslations('id', ['name' => 'Kios Pintar']);
        $p->save();

        $this->actingAs($this->admin())->withSession(['locale' => 'id']);
        $this->get('/admin/translations?tab=products')->assertOk()->assertSee('Kiosk')->assertSee('Kios Pintar');
        $this->assertSame('Kiosk', Product::first()->name);
    }

    public function test_translations_can_be_saved_by_admins_only_and_html_is_cleaned(): void
    {
        $p = $this->product();

        $this->patchJson("/admin/translations/products/{$p->id}", ['fields' => ['summary' => 'x']])->assertStatus(401);

        $this->actingAs($this->admin());
        $this->patchJson("/admin/translations/products/{$p->id}", ['fields' => [
            'summary' => '  Kiosk swalayan  ',
            'description' => '<p onclick="x()">Isi <script>alert(1)</script><strong>tebal</strong></p>',
            'bogus' => 'ignored',
        ]])->assertOk()->assertJsonPath('done', true);

        $t = $p->fresh()->translationsFor('id');
        $this->assertSame('Kiosk swalayan', $t['summary']);
        $this->assertStringNotContainsString('script', $t['description']);
        $this->assertStringNotContainsString('onclick', $t['description']);
        $this->assertStringContainsString('<strong>tebal</strong>', $t['description']);
        $this->assertArrayNotHasKey('bogus', $t);

        $this->patchJson("/admin/translations/products/{$p->id}", ['fields' => ['summary' => '']])->assertOk()->assertJsonPath('done', false);
        $this->assertSame([], $p->fresh()->translationsFor('id'));
        $this->patchJson("/admin/translations/nonsense/{$p->id}", ['fields' => []])->assertNotFound();
    }

    public function test_each_language_has_its_own_homepage_document(): void
    {
        $this->actingAs($this->admin());

        $en = Cms::editable('home', 'en');
        $en['hero']['title'] = 'English {headline}';
        $this->postJson('/admin/cms/home/save?lang=en', ['data' => $en])->assertOk();
        $this->postJson('/admin/cms/home/publish?lang=en')->assertOk();

        auth()->logout();
        // Indonesian has nothing saved, so visitors keep seeing the English edit instead of losing it.
        $this->get('/lang/id');
        $this->get('/')->assertSee('English <span class="grad">headline</span>', false);

        $this->actingAs($this->admin());
        $id = Cms::editable('home', 'id');
        $id['hero']['title'] = 'Judul {Indonesia}';
        $this->postJson('/admin/cms/home/save?lang=id', ['data' => $id])->assertOk()->assertJsonPath('state.fallback', false);
        $this->postJson('/admin/cms/home/publish?lang=id')->assertOk();

        auth()->logout();
        $this->get('/')->assertSee('Judul <span class="grad">Indonesia</span>', false)->assertDontSee('English <span', false);
        $this->get('/lang/en');
        $this->get('/')->assertSee('English <span class="grad">headline</span>', false)->assertDontSee('Judul <span', false);
    }

    public function test_microsite_sections_are_stored_per_language(): void
    {
        $p = $this->product();
        $this->actingAs($this->admin());

        $id = Microsite::forProduct($p, true, 'id')['blocks'];
        $this->assertSame('Konsep & Alur Kerja', $id[1]['nav_label']);
        $id[1]['title'] = 'Cara kerja versi Indonesia';
        $this->postJson("/admin/product/{$p->id}/microsite/save?lang=id", ['data' => ['blocks' => $id]])->assertOk();
        $this->postJson("/admin/product/{$p->id}/microsite/publish?lang=id")->assertOk();

        auth()->logout();
        $this->get('/display/signage/kiosk')->assertOk()->assertDontSee('Cara kerja versi Indonesia')->assertSee('Concept &amp; Workflow', false);
        $this->get('/lang/id');
        $this->get('/display/signage/kiosk')->assertOk()->assertSee('Cara kerja versi Indonesia');
    }

    public function test_the_default_microsite_template_is_translated(): void
    {
        $p = $this->product();
        $this->get('/lang/id');
        $this->get('/display/signage/kiosk')->assertOk()
            ->assertSee('Konsep &amp; Alur Kerja', false)->assertSee('Harga &amp; Kerja Sama', false)->assertSee('Kebutuhan Proyek');
    }

    public function test_admin_screens_render_in_both_languages(): void
    {
        $p = $this->product();
        $this->actingAs($this->admin());
        foreach (['en', 'id'] as $l) {
            $this->get("/admin/cms/home?lang={$l}")->assertOk();
            $this->get("/admin/cms/nav?lang={$l}")->assertOk();
            $this->get("/admin/product/{$p->id}/microsite?lang={$l}")->assertOk();
        }
        $this->get('/admin/cms/home?lang=id')->assertSee('No Bahasa Indonesia version has been saved yet');
        $this->get('/admin/cms')->assertOk()->assertSee('Edit in Indonesian');
        foreach (['sections', 'categories', 'products', 'articles'] as $tab) {
            $this->get("/admin/translations?tab={$tab}")->assertOk();
        }
    }

    public function test_indonesian_text_never_contains_dash_characters(): void
    {
        $json = json_decode(file_get_contents(base_path('lang/id.json')), true);
        foreach ($json as $en => $id) {
            $this->assertDoesNotMatchRegularExpression('/[\x{2013}\x{2014}]|\s-\s|(?<=\w)-(?=\w)/u', $id, "Dash found in Indonesian text for: {$en}");
        }
    }
}
