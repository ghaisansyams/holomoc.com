<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /** A brand-new install has no sections, products, articles or settings and must still render. */
    public function test_public_pages_render_on_an_empty_database(): void
    {
        foreach (['/', '/articles', '/inquiry', '/clients'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
