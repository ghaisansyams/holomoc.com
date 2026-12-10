<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Section;
use App\Support\Nav;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SingleProductCategoryTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $section = Section::create(['name' => 'Projection Mapping', 'slug' => 'projection-mapping', 'order' => 1, 'status' => 1]);
        $this->category = Category::create(['section_id' => $section->id, 'name' => 'Interactive', 'slug' => 'interactive', 'order' => 1, 'status' => 1]);
        $this->product('floor');
    }

    private function product(string $slug): void
    {
        Product::create(['category_id' => $this->category->id, 'name' => ucfirst($slug), 'slug' => $slug, 'summary' => 'x', 'description' => '', 'status' => 1, 'publish_status' => 'published']);
    }

    private function menuLink(): string
    {
        $section = collect(Nav::build())->firstWhere('label', 'Projection Mapping');
        return parse_url($section['children'][0]['href'], PHP_URL_PATH);
    }

    public function test_one_product_is_opened_directly(): void
    {
        $this->assertSame('/projection-mapping/interactive/floor', $this->menuLink());
        $this->get('/projection-mapping/interactive')->assertRedirect('/projection-mapping/interactive/floor');
        $this->get('/projection-mapping/interactive/floor')->assertOk();
    }

    public function test_two_products_keep_the_category_page(): void
    {
        $this->product('wall');

        $this->assertSame('/projection-mapping/interactive', $this->menuLink());
        $this->get('/projection-mapping/interactive')->assertOk();
    }
}
