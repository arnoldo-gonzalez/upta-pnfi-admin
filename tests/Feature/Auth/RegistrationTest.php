<?php

use App\Enums\UserStatus;
use App\Models\Section;
use App\Models\Trayecto;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new students register as pending and are not logged in', function () {
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'estudiante']);

    $trayecto = Trayecto::create([
        'nombre' => 'Trayecto 2',
        'numero' => 2,
    ]);

    $section = Section::create([
        'nombre' => 'Sección 1',
        'trayecto_id' => $trayecto->id,
        'maximo_equipo' => 3,
        'periodo' => '2026-2027',
        'activo' => true,
    ]);

    $response = $this->post('/register', [
        'nombre' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'cedula' => '32123456',
        'telefono' => '04141234567',
        'seccion_id' => $section->id,
    ]);

    $response->assertRedirect(route('login'));

    $this->assertGuest();
    $this->assertDatabaseHas('usuarios', [
        'email' => 'test@example.com',
        'estado_id' => UserStatus::PENDING->value,
    ]);
});
