<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthRedirectTest extends TestCase
{
    /**
     * Test that the login route redirects to the Zoogol app login page.
     */
    public function test_login_route_redirects_to_app_login(): void
    {
        $response = $this->get(route('login'));

        $response->assertRedirect('https://app.zoogol.in/login');
    }

    /**
     * Test that the register route redirects to the Zoogol app register page.
     */
    public function test_register_route_redirects_to_app_register(): void
    {
        $response = $this->get(route('register'));

        $response->assertRedirect('https://app.zoogol.in/register');
    }

    /**
     * Test that navigation and CTA links point directly to the app login and register URLs.
     */
    public function test_pages_link_to_app_login_and_register_urls(): void
    {
        $routesWithBoth = ['home', 'how-zoogol-works', 'how-to-start'];

        foreach ($routesWithBoth as $routeName) {
            $response = $this->get(route($routeName));

            $response->assertOk();
            $response->assertSee('https://app.zoogol.in/login', false);
            $response->assertSee('https://app.zoogol.in/register', false);
            $response->assertDontSee('#login', false);
            $response->assertDontSee('#quick-register', false);
        }

        foreach (['about-us', 'refer-and-earn'] as $routeName) {
            $response = $this->get(route($routeName));

            $response->assertOk();
            $response->assertSee('https://app.zoogol.in/register', false);
            $response->assertDontSee('#quick-register', false);
        }
    }
}
