<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Trayecto;

class TrayectoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Trayecto::firstOrCreate(
            ['numero' => 1],
            ['nombre' => 'Trayecto I']
        );

        Trayecto::firstOrCreate(
            ['numero' => 2],
            ['nombre' => 'Trayecto II']
        );

        Trayecto::firstOrCreate(
            ['numero' => 3],
            ['nombre' => 'Trayecto III']
        );

        Trayecto::firstOrCreate(
            ['numero' => 4],
            ['nombre' => 'Trayecto IV']
        );
    }
}