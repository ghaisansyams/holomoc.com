<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Section;
use App\Models\SiteContent;
use App\Models\User;
use App\Support\Cms;
use App\Support\Cms\Sanitizer;
use App\Support\Cms\Schemas;
use App\Support\Microsite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        \App\Models\Setting::create(['email' => 'hi@example.com', 'phone_number' => '62800000000', 'address' => 'Jakarta', 'bank' => 'b', 'account_name' => 'n', 'account_number' => '1', 'description_summary' => 'Summary', 'status' => 1]);
    }

    private function admin(): User
    {
        return User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => bcrypt('Passw0rd!'), 'role' => 0, 'status' => 1]);
    }

    private function product(array $over = []): Product
    {
        $s = Section::create(['name' => 'Display', 'slug' => 'display', 'order' => 1, 'status' => 1]);
        $c = Category::create(['section_id' => $s->id, 'name' => 'Signage', 'slug' => 'signage', 'order' => 1, 'status' => 1]);
        return Product::create($over + ['category_id' => $c->id, 'name' => 'Kiosk', 'slug' => 'kiosk', 'summary' => 'A kiosk', 'description' => '<p>Real copy.</p>', 'status' => 1, 'publish_status' => 'published']);
    }

    public function test_guests_and_regular_users_cannot_reach_the_cms(): void
    {
        $p = $this->product();
        $this->get('/admin/cms/home')->assertRedirect();
        $this->postJson("/admin/product/{$p->id}/microsite/save", ['data' => ['blocks' => []]])->assertStatus(401);

        $user = User::create(['name' => 'U', 'email' => 'u@example.com', 'password' => bcrypt('Passw0rd!'), 'role' => 1, 'status' => 1]);
        $this->actingAs($user)->get('/admin/cms/home')->assertForbidden();
        $this->actingAs($user)->postJson('/admin/cms/home/publish')->assertForbidden();
        $this->actingAs($user)->post('/admin/media', [])->assertForbidden();
    }

    public function test_home_draft_stays_private_until_published(): void
    {
        $this->actingAs($this->admin());
        $data = Cms::editable('home');
        $data['hero']['title'] = 'Draft {headline}';

        $this->postJson('/admin/cms/home/save', ['data' => $data])->assertOk()->assertJsonPath('state.dirty', true);
        auth()->logout();
        $this->get('/')->assertOk()->assertDontSee('Draft headline', false);

        $this->actingAs($this->admin());
        $this->postJson('/admin/cms/home/publish')->assertOk()->assertJsonPath('state.live', true);
        auth()->logout();
        $this->get('/')->assertOk()->assertSee('Draft', false)->assertSee('headline', false);
    }

    public function test_clients_and_catalog_pages_are_editable_from_the_cms(): void
    {
        $this->actingAs($this->admin());

        $clients = Cms::editable('clients');
        $clients['title'] = 'Names we are proud of';
        $clients['items'][0]['name'] = 'Edited Client Name';
        $this->postJson('/admin/cms/clients/save', ['data' => $clients])->assertOk();
        $this->postJson('/admin/cms/clients/publish')->assertOk();

        $pages = Cms::editable('pages');
        $pages['products_title'] = 'Every solution we make';
        $pages['articles_title'] = 'Our latest notes';
        $this->postJson('/admin/cms/pages/save', ['data' => $pages])->assertOk();
        $this->postJson('/admin/cms/pages/publish')->assertOk();
        auth()->logout();

        $this->get('/clients')->assertOk()->assertSee('Names we are proud of')->assertSee('Edited Client Name');
        $this->get('/')->assertOk()->assertSee('Edited Client Name');
        $this->get('/all-products')->assertOk()->assertSee('Every solution we make');
        $this->get('/articles')->assertOk()->assertSee('Our latest notes');
    }

    public function test_discard_restores_the_published_version(): void
    {
        $this->actingAs($this->admin());
        $d = Cms::editable('brand'); $d['accent'] = '#112233';
        $this->postJson('/admin/cms/brand/save', ['data' => $d]);
        $this->postJson('/admin/cms/brand/publish');
        $d['accent'] = '#445566';
        $this->postJson('/admin/cms/brand/save', ['data' => $d]);
        $this->postJson('/admin/cms/brand/discard')->assertOk();
        $this->assertSame('#112233', SiteContent::where('key', 'brand')->first()->draft['accent']);
    }

    public function test_draft_products_are_hidden_from_visitors_but_previewable_by_admins(): void
    {
        $p = $this->product(['publish_status' => 'draft']);
        $this->get('/display/signage/kiosk')->assertNotFound();

        $this->actingAs($this->admin())->get('/cms-preview/on?to=/display/signage/kiosk')->assertRedirect('/display/signage/kiosk');
        $this->get('/display/signage/kiosk')->assertOk()->assertSee('Preview mode', false);
        $this->get('/cms-preview/off')->assertRedirect();
        $this->get('/display/signage/kiosk')->assertNotFound();
    }

    public function test_microsite_edits_go_to_a_draft_and_publish_makes_them_live(): void
    {
        $p = $this->product();
        $this->actingAs($this->admin());
        $blocks = Microsite::forProduct($p, true)['blocks'];
        $blocks[1]['title'] = 'Custom story headline';
        $this->postJson("/admin/product/{$p->id}/microsite/save", ['data' => ['blocks' => $blocks]])->assertOk()->assertJsonPath('state.dirty', true);

        auth()->logout();
        $this->get('/display/signage/kiosk')->assertOk()->assertDontSee('Custom story headline');

        $this->actingAs($this->admin());
        $this->postJson("/admin/product/{$p->id}/microsite/publish")->assertOk();
        auth()->logout();
        $this->get('/display/signage/kiosk')->assertOk()->assertSee('Custom story headline');
    }

    public function test_disabled_blocks_and_block_order_are_respected(): void
    {
        $p = $this->product();
        $this->actingAs($this->admin());
        $blocks = Microsite::forProduct($p, true)['blocks'];
        foreach ($blocks as &$b) if ($b['type'] === 'faq') $b['enabled'] = false;
        unset($b);
        $this->postJson("/admin/product/{$p->id}/microsite/save", ['data' => ['blocks' => $blocks]]);
        $this->postJson("/admin/product/{$p->id}/microsite/publish");
        auth()->logout();
        $this->get('/display/signage/kiosk')->assertOk()->assertDontSee('Frequently asked questions');
    }

    public function test_product_settings_validate_slug_accent_and_visibility(): void
    {
        $p = $this->product();
        $this->actingAs($this->admin());
        $ok = ['name' => 'Kiosk', 'slug' => 'kiosk', 'category_id' => $p->category_id, 'summary' => 's', 'publish_status' => 'published'];

        $this->postJson("/admin/product/{$p->id}/settings", array_merge($ok, ['slug' => 'Bad Slug']))->assertStatus(422);
        $this->postJson("/admin/product/{$p->id}/settings", array_merge($ok, ['slug' => 'admin']))->assertStatus(422);
        $this->postJson("/admin/product/{$p->id}/settings", array_merge($ok, ['accent' => 'red']))->assertStatus(422);
        $this->postJson("/admin/product/{$p->id}/settings", array_merge($ok, ['publish_status' => 'maybe']))->assertStatus(422);
        $this->postJson("/admin/product/{$p->id}/settings", array_merge($ok, ['publish_status' => 'draft', 'accent' => '#22d3ee']))->assertOk();
        $this->assertSame('draft', $p->refresh()->publish_status);
        $this->assertSame('#22d3ee', $p->accent);
    }

    public function test_sanitizer_drops_unsafe_input(): void
    {
        $clean = Sanitizer::fields(Schemas::navItem(), ['type' => 'url', 'label' => str_repeat('x', 900), 'href' => 'javascript:alert(1)', 'icon' => 'nope', 'visible' => 'false']);
        $this->assertSame('', $clean['href']);
        $this->assertSame(300, mb_strlen($clean['label']));
        $this->assertSame('grid', $clean['icon']);
        $this->assertNotContains('sparkles', \App\Support\Icon::names(), 'the AI sparkle icon must not exist in the icon set');
        $this->assertFalse($clean['visible']);

        $html = Cms::clean('<p onclick="x()">Hi <script>alert(1)</script><a href="javascript:x()">bad</a> <a href="https://ok.example">ok</a><img src=x onerror=y></p>');
        $this->assertStringNotContainsString('script', $html);
        $this->assertStringNotContainsString('onclick', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('<img', $html);
        $this->assertStringContainsString('https://ok.example', $html);
    }

    public function test_blocks_with_unknown_types_are_rejected(): void
    {
        $f = ['k' => 'blocks', 't' => 'blocks', 'types' => Microsite::types(), 'common' => Microsite::common()];
        $out = Sanitizer::value($f, [['type' => 'exec', 'enabled' => true], ['type' => 'faq', 'title' => 'T', 'items' => [['q' => 'Q', 'a' => 'A']]]]);
        $this->assertCount(1, $out);
        $this->assertSame('faq', $out[0]['type']);
    }

    public function test_media_upload_dedupes_and_rejects_non_media(): void
    {
        \Storage::fake('public');
        $this->actingAs($this->admin());
        $img = \Illuminate\Http\UploadedFile::fake()->image('a.png', 400, 300);
        $this->post('/admin/media', ['files' => [$img]], ['Accept' => 'application/json'])->assertCreated();
        $this->post('/admin/media', ['files' => [\Illuminate\Http\UploadedFile::fake()->createWithContent('b.png', file_get_contents($img->getRealPath()))]], ['Accept' => 'application/json'])->assertCreated()->assertJsonPath('skipped', 1);
        $this->assertSame(1, \App\Models\Media::count());
        $this->post('/admin/media', ['files' => [\Illuminate\Http\UploadedFile::fake()->create('x.php', 1, 'application/x-php')]], ['Accept' => 'application/json'])->assertStatus(422);
    }

    public function test_dashboard_shows_real_counts_and_an_honest_empty_state(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin/dashboard')->assertOk()->assertSee('Nothing has been created yet');
        $this->product();
        $this->get('/admin/dashboard')->assertOk()->assertSee('Kiosk');
    }

    public function test_navigation_document_controls_the_sidebar(): void
    {
        $this->product();
        $this->actingAs($this->admin());
        $this->postJson('/admin/cms/nav/save', ['data' => ['items' => [
            ['type' => 'home', 'label' => 'Beranda', 'visible' => true],
            ['type' => 'url', 'label' => 'Evil', 'href' => 'javascript:alert(1)', 'visible' => true],
            ['type' => 'page', 'ref' => 'articles', 'label' => 'Hidden', 'visible' => false],
        ]]])->assertOk();
        $this->postJson('/admin/cms/nav/publish');
        auth()->logout();
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('Beranda', $html);
        $this->assertStringNotContainsString('Evil', $html);
        $this->assertStringNotContainsString('Hidden', $html);
    }

    public function test_articles_respect_publish_state(): void
    {
        \App\Models\Article::create(['slug' => 'pub', 'name' => 'Published one', 'summary' => 's', 'description' => '<p>x</p>', 'status' => 1, 'article_status' => 1]);
        \App\Models\Article::create(['slug' => 'dra', 'name' => 'Draft one', 'summary' => 's', 'description' => '<p>x</p>', 'status' => 1, 'article_status' => 0]);
        $this->get('/articles')->assertOk()->assertSee('Published one')->assertDontSee('Draft one');
        $this->get('/article/dra')->assertNotFound();
        $this->get('/article/pub')->assertOk();
    }
}
