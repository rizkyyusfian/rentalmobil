<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testBasicTest()
    {
        $this->assertSame('sqlite', DB::getDefaultConnection());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        DB::statement('CREATE TABLE rentals (idrental INTEGER PRIMARY KEY)');

        $response = $this->get('/');

        $response->assertStatus(200)->assertSeeText('Rentalin.')->assertSeeText('Sewa mobil di kotamu');
    }
}
