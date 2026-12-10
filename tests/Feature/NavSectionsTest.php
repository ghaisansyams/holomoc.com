<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Section;
use App\Support\Cms;
use App\Support\CmsDefaults;
use App\Support\Nav;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavSectionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (['ai-solutions' => 'AI Solutions', 'display-content' => 'Display & Content', 'interactive-media' => 'Interactive Media', 'other-works' => 'Other Works', 'brand-new' => 'Brand New'] as $slug => $name) {
            Section::create(['name' => $name, 'slug' => $slug, 'order' => Section::count() + 1, 'status' => 1]);
        }
    }

    private function labels(): array
    {
        return array_column(array_filter(Nav::build(), fn ($n) => !isset($n['heading'])), 'label');
    }

    public function test_two_sections_are_hidden_and_a_new_one_still_appears(): void
    {
        $labels = $this->labels();

        $this->assertContains('Display & Content', $labels);
        $this->assertContains('Brand New', $labels);
        $this->assertNotContains('Interactive Media', $labels);
        $this->assertNotContains('Other Works', $labels);
        $this->assertSame(1, count(array_keys($labels, 'AI Solutions')));
        // hidden from the menu only: the page itself still works
        $this->get('/interactive-media')->assertOk();
    }

    public function test_the_admin_can_show_a_hidden_section_again(): void
    {
        $data = CmsDefaults::nav();
        foreach ($data['items'] as &$item) {
            if (($item['ref'] ?? '') === 'other-works') $item['visible'] = true;
        }
        Cms::saveDraft('nav', $data);
        Cms::publish('nav');

        $this->assertContains('Other Works', $this->labels());
        $this->assertNotContains('Interactive Media', $this->labels());
    }

    public function test_an_old_link_to_a_moved_category_redirects(): void
    {
        $display = Section::where('slug', 'display-content')->first();
        Category::create(['section_id' => $display->id, 'name' => 'AV Performance', 'slug' => 'av-performance', 'order' => 1, 'status' => 1]);

        $this->get('/interactive-media/av-performance')->assertRedirect('/display-content/av-performance')->assertStatus(301);
        $this->get('/interactive-media/nothing-here')->assertNotFound();
    }
}
