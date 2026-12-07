<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EventType;

class EventTypeSeeder extends Seeder
{
    public function run(): void
    {
        EventType::firstOrCreate(['id' => 1, 'nombre' => 'Académico']);
        EventType::firstOrCreate(['id' => 2, 'nombre' => 'Entrega de Documentos']);
        EventType::firstOrCreate(['id' => 3, 'nombre' => 'Socialización / Defensa']);
        EventType::firstOrCreate(['id' => 4, 'nombre' => 'Feriado / Receso']);
    }
}