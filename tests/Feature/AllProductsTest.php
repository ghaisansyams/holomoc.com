<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Section;
use App\Models\Setting;
use App\Rules\NotReservedSlug;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllProductsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::create(['email' => 'hi@example.com', 'phone_number' => '62800000000', 'address' => 'Jakarta', 'bank' => 'b', 'account_name' => 'n', 'account_number' => '1', 'description_summary' => 'Holomoc']);
    }

    private function product(string $sectionSlug, string $name, array $over = []): Product
    {
        $s = Section::firstOrCreate(['slug' => $sectionSlug], ['name' => ucfirst($sectionSlug), 'order' => Section::count() + 1, 'status' => 1]);
        $c = Category::firstOrCreate(['section_id' => $s->id, 'slug' => $sectionSlug . '-cat'], ['name' => ucfirst($sectionSlug) . ' category', 'order' => 1, 'status' => 1]);

        return Product::create($over + ['category_id' => $c->id, 'name' => $name, 'slug' => str($name)->slug()->toString(), 'summary' => $name . ' summary', 'description' => '<p>Real copy.</p>', 'status' => 1, 'publish_status' => 'published']);
    }

    public function test_every_published_product_from_every_section_is_on_one_page(): void
    {
        $this->product('display', 'Kiosk');
        $this->product('projection', 'Dome');
        $this->product('projection', 'Hidden draft', ['publish_status' => 'draft']);

        $this->get('/all-products')->assertOk()
            ->assertSee('Kiosk')->assertSee('Dome')->assertDontSee('Hidden draft')
            ->assertSee('data-sectab="display"', false)->assertSee('data-sectab="projection"', false);
    }

    public function test_there_is_no_browse_the_catalog_button_any_more(): void
    {
        $this->product('display', 'Kiosk');

        $this->get('/display')->assertOk()->assertDontSee('Browse the catalog');
        $this->get('/')->assertOk()->assertDontSee('Browse the catalog')->assertSee('What we have delivered')->assertSee(route('portfolio'), false);
        $this->get('/portfolio')->assertOk()->assertSee('Planetarium Jakarta');
    }

    public function test_the_all_products_address_cannot_be_taken_by_a_section(): void
    {
        $this->assertContains('all-products', NotReservedSlug::RESERVED_SLUGS);
    }
}
