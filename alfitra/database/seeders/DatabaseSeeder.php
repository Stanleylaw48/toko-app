<?php

namespace Database\Seeders;

use App\Models\barang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        //cara 1 inser
        User::insert([
            'nama_barang' => 'mie instan',
            'jumlah' => '12',
            'status' => 1,
            'tgl_input' => date("y-m-d")
        ]);
        // cara 2
        $barangbaru = new barang();
        $barangbaru->nama_barang ="Air Minerak";
        $barangbaru-> jumlah="24";
        $barangbaru-> status= 1;
        $barangbaru-> harga=4000;
        $barangbaru->tgl_input="2026-05-01";
        $barangbaru-save();
    }
}
