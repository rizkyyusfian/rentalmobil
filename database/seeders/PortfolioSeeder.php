<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Schema\Blueprint;

final class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('DEMO_PASSWORD');
        if (!is_string($password) || strlen($password) < 12) {
            throw new \RuntimeException('Set a local DEMO_PASSWORD with at least 12 characters.');
        }
        foreach (['landlord', 'tenant'] as $connection) {
            $config = config("database.connections.$connection");
            abort_unless(empty($config['url']) && in_array($config['host'], ['localhost', '127.0.0.1', '::1'], true), 403);
        }
        $main = DB::connection('landlord');
        abort_unless(app()->isLocal() && config('app.demo_mode') && $main->getDatabaseName() === 'p7_rentalmobil_main', 403);
        $main->getSchemaBuilder()->create('rentals', function (Blueprint $table) {
            $table->id('idrental');
            foreach (['nama_rental', 'nama_lengkap_rental', 'nama_owner', 'alamat', 'no_telepon', 'foto', 'kota', 'deskripsi', 'password'] as $key) {
                $table->string($key);
            }
            $table->string('email')->unique();
        });
        foreach (['alpha' => 'Teluk', 'beta' => 'Senja'] as $slug => $label) {
            $name = ucfirst($slug);
            $db = 'p7_rentalmobil_'.$slug;
            $owner = ['nama_rental' => $name, 'nama_lengkap_rental' => 'Rental '.$label, 'nama_owner' => 'Pengelola '.$name, 'alamat' => 'Jalan Simulasi '.$label, 'kota' => 'Sorong', 'email' => $slug.'@example.test', 'password' => Hash::make($password), 'foto' => 'demo-'.$slug.'-0.svg', 'deskripsi' => 'Penyewaan mobil demo'];
            $main->table('rentals')->insert($owner + ['no_telepon' => '0000000000']);
            $main->table('tenants')->insert(['name' => $name, 'domain' => $slug.'.localhost', 'database' => $db]);
            $tenant = DB::build(array_replace(config('database.connections.tenant'), ['database' => $db, 'url' => null]));
            $tenant->table('usersrentals')->insert($owner + ['nohp' => '0000000000']);
            foreach ([
                ['Kota', 'honda', 5, 325000],
                ['Lintas', 'toyota', 7, 475000],
                ['Bukit', 'suzuki', 4, 550000],
            ] as $i => [$model, $brand, $seats, $rate]) {
                $daily = $rate + ($slug === 'beta' ? 25000 : 0);
                $tenant->table('mobils')->insert([
                    'nama_mobil' => "$model $label", 'tahun_mobil' => 2022 + $i,
                    'merk_mobil' => $brand, 'jenis_mobil' => $i === 2 ? 'manual' : 'automatic',
                    'status' => 'tersedia', 'kondisi_mobil' => 'baik', 'kapasitas' => $seats,
                    'harga_per_hari' => $daily, 'harga_per_jam' => $daily / 5,
                    'plat_nomor' => "DEMO $name $i", 'foto' => "demo-$slug-$i.svg",
                ]);
            }
        }
    }
}
