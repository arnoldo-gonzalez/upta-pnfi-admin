<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CriteriaType;

class CriteriaTypeSeeder extends Seeder
{
    public function run(): void
    {
        CriteriaType::firstOrCreate(['nombre' => 'Informe Escrito']);
        CriteriaType::firstOrCreate(['nombre' => 'Desarrollo Técnico']);
    }
}