<?php

namespace Database\Seeders;

use App\Enums\UserStatus;
use App\Models\Enrollment;
use App\Models\Section;
use App\Models\Trayecto;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear los roles

        // 1.1 Administrador general del sistema
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // 1.2 Coordinador general de proyecto
        $coordinadorRole = Role::firstOrCreate(['name' => 'coordinador']);

        // 1.3 Docente (Aquí entran tutores, asesores y evaluadores. 
        // La funcion del docente depende de su relacion con la materia de proyecto en si, y con un proyecto en particular.
        $docenteRole = Role::firstOrCreate(['name' => 'docente']);

        // 1.4 Estudiante, es quien cursa la materia.
        $estudianteRole = Role::firstOrCreate(['name' => 'estudiante']);

        // 2. Crear un usuario de prueba por cada rol

        // --- ADMIN ---
        $admin = User::firstOrCreate(
            ['email' => 'admin@uptamcy.com'],
            [
                'nombre' => 'Admin Sistema',
                'password' => Hash::make('password'),
                'cedula' => '10000001',
                'telefono' => '04140000001',
                'estado_id' => UserStatus::ACTIVE->value,
            ]
        );
        $admin->assignRole($adminRole);

        // --- COORDINADOR ---
        $coordinador = User::firstOrCreate(
            ['email' => 'coordinador@uptamcy.com'],
            [
                'nombre' => 'Coordinador PNFI',
                'password' => Hash::make('password'),
                'cedula' => '20000002',
                'telefono' => '04140000002',
                'estado_id' => UserStatus::ACTIVE->value,
            ]
        );
        $coordinador->assignRole($coordinadorRole);

        // --- DOCENTE ---
        $docente = User::firstOrCreate(
            ['email' => 'docente@uptamcy.com'],
            [
                'nombre' => 'Docente Tutor',
                'password' => Hash::make('password'),
                'cedula' => '20000003',
                'telefono' => '04140000003',
                'estado_id' => UserStatus::ACTIVE->value,
            ]
        );
        $docente->assignRole($docenteRole);

        $docente_1 = User::firstOrCreate(
            ['email' => 'docente_1@uptamcy.com'],
            [
                'nombre' => 'Docente_1 Tutor',
                'password' => Hash::make('password'),
                'cedula' => '20000004',
                'telefono' => '04140000004',
                'estado_id' => UserStatus::ACTIVE->value,
            ]
        );
        $docente_1->assignRole($docenteRole);

        $docente_2 = User::firstOrCreate(
            ['email' => 'docente_2@uptamcy.com'],
            [
                'nombre' => 'Docente_2 Tutor',
                'password' => Hash::make('password'),
                'cedula' => '20000005',
                'telefono' => '04140000005',
                'estado_id' => UserStatus::ACTIVE->value,
            ]
        );
        $docente_2->assignRole($docenteRole);

        $docente_3 = User::firstOrCreate(
            ['email' => 'docente_3@uptamcy.com'],
            [
                'nombre' => 'Docente_3 Tutor',
                'password' => Hash::make('password'),
                'cedula' => '20000006',
                'telefono' => '04140000006',
                'estado_id' => UserStatus::ACTIVE->value,
            ]
        );
        $docente_3->assignRole($docenteRole);

        $docente_4 = User::firstOrCreate(
            ['email' => 'docente_4@uptamcy.com'],
            [
                'nombre' => 'Docente_4 Tutor',
                'password' => Hash::make('password'),
                'cedula' => '20000007',
                'telefono' => '04140000007',
                'estado_id' => UserStatus::ACTIVE->value,
            ]
        );
        $docente_4->assignRole($docenteRole);

        // --- ESTUDIANTE ---

        for ($i = 0; $i <= 10; $i++) {

            $estudiante = User::firstOrCreate(
                ['email' => "estudiante_$i@uptamcy.com"],
                [
                    'nombre' => "Estudiante Prueba $i",
                    'password' => Hash::make('password'),
                    'cedula' => 3000000 + $i,
                    'telefono' => '0' . (4140000004 + $i),
                    // Al menos un estudiante activo para poder probar el flujo completo.
                    'estado_id' => $i === 0 ? UserStatus::ACTIVE->value : UserStatus::PENDING->value,
                ]
            );
            $estudiante->assignRole($estudianteRole);
    
            // --- INSCRIPCIÓN DEL ESTUDIANTE DE PRUEBA ---
            
            $trayecto = Trayecto::firstOrCreate(['numero' => 2], ['nombre' => 'Trayecto 2']);
            $seccion = Section::firstOrCreate(
                ['nombre' => 'Sección 1', 'trayecto_id' => $trayecto->id, 'periodo' => '2026-2027']
            );
    
            Enrollment::firstOrCreate([
                'usuario_id' => $estudiante->id,
                'seccion_id' => $seccion->id,
            ], [
                'activo' => true,
                'completado_en' => null,
            ]);

        }

    }
}