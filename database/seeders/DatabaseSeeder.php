<?php

namespace Database\Seeders;

use App\Models\Biodata;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Biodata::query()->where('nim', '24010110188')->delete();

        Biodata::updateOrCreate(
            ['nim' => '24010110173'],
            [
                'nama' => 'Reza Ardiansyah',
                'deskripsi' => 'Front End',
                'foto' => null,
            ]
        );

        Biodata::updateOrCreate(
            ['nim' => '24010110196'],
            [
                'nama' => "Muhammada Mi'raja Purnamastu",
                'deskripsi' => 'Backend',
                'foto' => null,
            ]
        );
    }
}
