<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelloWorldTest extends TestCase
{
    public function test_hello_world_page_loads_successfully(): void
    {
        $response = $this->get('/hello');

        $response->assertOk();
        $response->assertSee('Plateforme Cinéma — Hello World');
        $response->assertSee('Laravel '.app()->version());
        $response->assertSee('PHP '.PHP_VERSION);
    }

    public function test_hello_route_has_expected_name(): void
    {
        $this->assertSame(url('/hello'), route('hello'));
    }
}
