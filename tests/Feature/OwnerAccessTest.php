<?php

namespace Tests\Feature;

use App\Support\RentalPassword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Multitenancy\Http\Middleware\EnsureValidTenantSession;
use Spatie\Multitenancy\Http\Middleware\NeedsTenant;
use Tests\TestCase;

class OwnerAccessTest extends TestCase
{
    public function test_legacy_passwords_are_rejected_and_blank_edits_preserve_hash(): void
    {
        $this->assertFalse(RentalPassword::matches('plaintext', 'plaintext'));
        $this->assertSame([], RentalPassword::fields(Request::create('/', 'POST', ['password' => '']), true));
        $hash = RentalPassword::fields(Request::create('/', 'POST', ['password' => 'test-password']))['password'];
        $this->assertNotSame('test-password', $hash);
        $this->assertTrue(RentalPassword::matches('test-password', $hash));
        $this->assertFalse(RentalPassword::matches('incorrect', $hash));
    }

    public function test_only_signed_single_use_ticket_establishes_owner_session(): void
    {
        config(['database.connections.landlord' => ['driver' => 'sqlite', 'database' => ':memory:']]);
        $db = DB::connection('landlord');
        $db->statement('CREATE TABLE rentals (idrental INTEGER PRIMARY KEY, nama_rental TEXT, email TEXT, password TEXT)');
        $login = ['email' => 'test@example.org', 'password' => 'test-password'];
        $db->table('rentals')->insert(['idrental' => 4, 'nama_rental' => 'Demo', 'email' => $login['email']]
            + RentalPassword::fields(Request::create('/', 'POST', $login)));

        $this->post('/postlogin', ['password' => 'wrong'] + $login)->assertRedirect('/login-rental');
        $response = $this->post('/postlogin', $login)->assertRedirect();
        $url = $response->headers->get('Location');
        $this->assertStringStartsWith('http://demo.localhost/rental/access/', $url);
        $this->assertStringNotContainsString('test-password', $url);
        // No real tenant or tenant database is provisioned in this route test.
        $this->withoutMiddleware([NeedsTenant::class, EnsureValidTenantSession::class]);
        $this->get('http://demo.localhost/rental/logincheck/aktif/4/Demo')->assertNotFound();
        $this->get(str_replace('demo.localhost', 'other.localhost', $url))->assertForbidden();
        $this->get($url)->assertRedirect('http://demo.localhost/rental/dashboard')->assertSessionHas('rental_tenant', 'demo');
        $this->get($url)->assertForbidden();
        $this->get('http://other.localhost/rental/dashboard')->assertRedirect('http://localhost/login-rental');
    }
}
