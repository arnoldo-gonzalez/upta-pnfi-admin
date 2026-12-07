<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Status::firstOrCreate(['id' => 1, 'nombre' => 'pendiente']);
        Status::firstOrCreate(['id' => 2, 'nombre' => 'activo']);
        Status::firstOrCreate(['id' => 3, 'nombre' => 'rechazado']);
        Status::firstOrCreate(['id' => 4, 'nombre' => 'borrador']);
        Status::firstOrCreate(['id' => 5, 'nombre' => 'requiere_correcciones']);
        Status::firstOrCreate(['id' => 6, 'nombre' => 'listo_para_jurados']);
    }
}
