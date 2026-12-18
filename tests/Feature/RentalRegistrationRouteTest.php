<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Tests\TestCase;

class RentalRegistrationRouteTest extends TestCase
{
    public function test_demo_rejects_multipart_uploads_before_controllers(): void
    {
        config(['app.demo_mode' => true]);
        $this->post('/createrental', [
            'foto' => \Illuminate\Http\UploadedFile::fake()->create('contoh.jpg', 5),
        ])->assertForbidden();
    }

    public function test_registration_does_not_route_credentials_through_urls(): void
    {
        $routes = app('router')->getRoutes();
        foreach ($routes as $route) {
            $this->assertStringNotContainsString('{password}', $route->uri());
        }

        foreach (['localhost', 'demo.localhost'] as $host) {
            $post = Request::create("http://$host/createrental", 'POST', ['password' => 'test-only']);
            $this->assertSame('store', $routes->match($post)->getActionMethod());
            $this->assertStringNotContainsString('test-only', $post->fullUrl());
            $this->get("http://$host/createdatabase/a/b/c/d/e/f/test-only/h/i/j")->assertNotFound();
        }

        $this->assertSame('http://localhost/login-rental', route('rental.owner.login'));
    }

    public function test_demo_refuses_identity_and_transfer_uploads(): void
    {
        config(['app.demo_mode' => true]);
        foreach (['pesanbooking', 'registrasiuser'] as $method) {
            try {
                (new \App\Http\Controllers\frontendcontroller())->{$method}(Request::create('/', 'POST'));
                $this->fail('Document upload must be disabled.');
            } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
                $this->assertSame(403, $e->getStatusCode());
            }
        }
    }
}
