<?php

use App\Enums\UserStatus;
use App\Models\AcademicActivity;
use App\Models\AcademicTerm;
use App\Models\CriteriaType;
use App\Models\DocumentType;
use App\Models\Enrollment;
use App\Models\EvaluationCriteria;
use App\Models\EvaluationStage;
use App\Models\InvestigationLine;
use App\Models\Project;
use App\Models\ProjectDocument;
use App\Models\ProjectEvaluation;
use App\Models\ProjectInvitation;
use App\Models\ProjectStudent;
use App\Models\Section;
use App\Models\ThematicAxis;
use App\Models\Trayecto;
use App\Models\TutorRequestStatus;
use App\Models\User;
use App\Services\BackupService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

function mkTestUser(string $role): User
{
    Role::firstOrCreate(['name' => $role]);

    $user = User::factory()->create();
    $user->assignRole($role);

    return $user;
}

function mkTestBase(): array
{
    $trayecto = Trayecto::create([
        'nombre' => 'Trayecto 2',
        'numero' => 2,
    ]);

    $axis = ThematicAxis::create([
        'nombre' => 'Eje de prueba',
        'trayecto_id' => $trayecto->id,
    ]);

    $line = InvestigationLine::create([
        'nombre' => 'Línea de prueba',
        'eje_tematico_id' => $axis->id,
    ]);

    $section = Section::create([
        'nombre' => 'Sección 1',
        'trayecto_id' => $trayecto->id,
        'maximo_equipo' => 3,
        'periodo' => '2026-2027',
        'activo' => true,
    ]);

    TutorRequestStatus::firstOrCreate(['id' => 1, 'nombre' => 'sin_solicitud']);
    TutorRequestStatus::firstOrCreate(['id' => 2, 'nombre' => 'pendiente']);
    TutorRequestStatus::firstOrCreate(['id' => 3, 'nombre' => 'aceptada']);
    TutorRequestStatus::firstOrCreate(['id' => 4, 'nombre' => 'rechazada']);

    return [$section, $line, $axis, $trayecto];
}

function mkTestEnrollment(User $student, Section $section): Enrollment
{
    return Enrollment::create([
        'usuario_id' => $student->id,
        'seccion_id' => $section->id,
        'activo' => true,
    ]);
}

function mkTestProject(Enrollment $enrollment, Section $section, InvestigationLine $line, array $overrides = []): Project
{
    $project = Project::create(array_merge([
        'titulo' => 'Proyecto de prueba',
        'linea_investigacion_id' => $line->id,
        'justificacion' => 'Justificación de prueba',
        'estado_id' => UserStatus::DRAFT->value,
        'seccion_id' => $section->id,
        'docente_seccion_id' => null,
        'estado_solicitud_tutor_id' => 1,
    ], $overrides));

    ProjectStudent::create([
        'proyecto_id' => $project->id,
        'inscripcion_id' => $enrollment->id,
    ]);

    return $project;
}

test('las pantallas del estudiante renderizan sin proyecto', function () {
    [$section] = mkTestBase();

    $student = mkTestUser('estudiante');
    mkTestEnrollment($student, $section);

    foreach ([
        'dashboard',
        'projects.index',
        'tutors.student.index',
        'protocolo.llenar',
        'profile.edit',
    ] as $route) {
        $this->actingAs($student)->get(route($route))->assertSuccessful();
    }
});

test('las pantallas del docente renderizan', function () {
    $teacher = mkTestUser('docente');

    foreach ([
        'dashboard',
        'tutors.index',
        'tutor-logs.teacher',
        'evaluations.teacher.index',
        'evaluations.teacher.history',
        'profile.edit',
    ] as $route) {
        $this->actingAs($teacher)->get(route($route))->assertSuccessful();
    }
});

test('el dashboard renderiza para un usuario con varios roles', function () {
    $admin = mkTestUser('admin');
    Role::firstOrCreate(['name' => 'docente']);
    $admin->assignRole('docente');

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk();
});

test('el asesor puede ser asignado como evaluador de su sección', function () {
    [$section, $line] = mkTestBase();

    $coordinator = mkTestUser('coordinador');
    $advisor = mkTestUser('docente');
    $student = mkTestUser('estudiante');

    $advisor->update([
        'especialidad' => 'Desarrollo de software',
        'disponibilidad' => 'Lunes a viernes, 8:00 a.m. a 12:00 m.',
        'disponible_jurado' => true,
    ]);

    $section->teachers()->attach($advisor->id, ['activo' => true]);
    $enrollment = mkTestEnrollment($student, $section);
    $project = mkTestProject($enrollment, $section, $line, [
        'estado_id' => UserStatus::READY_FOR_EXPERTS->value,
    ]);

    EvaluationStage::firstOrCreate(['nombre' => 'Defensa Final']);

    $this->actingAs($coordinator)
        ->get(route('evaluations.coordinator.assign', $project))
        ->assertOk()
        ->assertSee('Desarrollo de software')
        ->assertSee('Lunes a viernes, 8:00 a.m. a 12:00 m.');

    $this->actingAs($coordinator)
        ->post(route('evaluations.coordinator.assign.store', $project), [
            'teachers' => [$advisor->id],
        ])
        ->assertRedirect();

    expect(ProjectEvaluation::where('proyecto_id', $project->id)->where('usuario_id', $advisor->id)->exists())->toBeTrue();
});

test('un docente no disponible para jurado no puede ser asignado', function () {
    [$section, $line] = mkTestBase();

    $coordinator = mkTestUser('coordinador');
    $teacher = mkTestUser('docente');
    $student = mkTestUser('estudiante');

    $teacher->update(['disponible_jurado' => false]);

    $enrollment = mkTestEnrollment($student, $section);
    $project = mkTestProject($enrollment, $section, $line, [
        'estado_id' => UserStatus::READY_FOR_EXPERTS->value,
    ]);

    EvaluationStage::firstOrCreate(['nombre' => 'Defensa Final']);

    $this->actingAs($coordinator)
        ->post(route('evaluations.coordinator.assign.store', $project), [
            'teachers' => [$teacher->id],
        ])
        ->assertRedirect()
        ->assertSessionHas('error');

    expect(ProjectEvaluation::where('proyecto_id', $project->id)->where('usuario_id', $teacher->id)->exists())->toBeFalse();
});

test('el estudiante puede editar los datos de su proyecto en borrador', function () {
    [$section, $line] = mkTestBase();

    $student = mkTestUser('estudiante');
    $enrollment = mkTestEnrollment($student, $section);
    $project = mkTestProject($enrollment, $section, $line);

    $this->actingAs($student)
        ->put(route('projects.update', $project), [
            'titulo' => 'Título actualizado',
            'linea_investigacion_id' => $line->id,
            'justificacion' => 'Justificación actualizada',
        ])
        ->assertRedirect();

    expect($project->fresh()->titulo)->toBe('Título actualizado');
});

test('el coordinador puede consultar el historial de tutorías', function () {
    [$section, $line] = mkTestBase();

    $coordinator = mkTestUser('coordinador');
    $teacher = mkTestUser('docente');
    $student = mkTestUser('estudiante');
    $enrollment = mkTestEnrollment($student, $section);
    $project = mkTestProject($enrollment, $section, $line, [
        'tutor_id' => $teacher->id,
        'estado_solicitud_tutor_id' => 3,
    ]);

    \App\Models\TutorLog::create([
        'proyecto_id' => $project->id,
        'usuario_id' => $student->id,
        'fecha_reunion' => now()->toDateString(),
        'descripcion' => 'Minuta de prueba',
        'estado_id' => UserStatus::PENDING->value,
    ]);

    $this->actingAs($coordinator)
        ->get(route('coordinator.tutor-logs', $project))
        ->assertOk()
        ->assertSee('Minuta de prueba');
});

test('el administrador puede crear usuarios con rol', function () {
    $admin = mkTestUser('admin');

    $this->actingAs($admin)
        ->post(route('admin.users.store'), [
            'nombre' => 'Nuevo Docente',
            'email' => 'nuevo.docente@example.com',
            'cedula' => '98765432',
            'telefono' => '04149876543',
            'role' => 'docente',
            'estado_id' => UserStatus::ACTIVE->value,
            'password' => 'password123',
            'maximo_proyectos_tutorados' => 5,
        ])
        ->assertRedirect();

    $user = User::where('email', 'nuevo.docente@example.com')->firstOrFail();
    expect($user->hasRole('docente'))->toBeTrue();
});

test('el usuario puede configurar y usar su pregunta de seguridad', function () {
    $user = User::factory()->create(['email' => 'seguridad@example.com']);

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'nombre' => $user->nombre,
            'email' => $user->email,
            'pregunta_seguridad' => '¿Cuál es el nombre de tu primera mascota?',
            'respuesta_seguridad' => 'Firulais',
        ])
        ->assertRedirect(route('profile.edit'));

    expect($user->fresh()->pregunta_seguridad)->not->toBeNull();

    auth()->logout();

    $this->post(route('password.security.find'), ['email' => 'seguridad@example.com'])
        ->assertRedirect(route('password.security.question'));

    $this->get(route('password.security.question'))->assertOk()->assertSee('primera mascota');

    $this->post(route('password.security.reset'), [
        'email' => 'seguridad@example.com',
        'respuesta_seguridad' => 'Firulais',
        'password' => 'nueva-clave-123',
        'password_confirmation' => 'nueva-clave-123',
    ])->assertRedirect(route('login'));

    expect(Hash::check('nueva-clave-123', $user->fresh()->password))->toBeTrue();
});

test('un evento puede asociarse a un proyecto y mostrarse en la cartelera', function () {
    [$section, $line] = mkTestBase();

    $admin = mkTestUser('admin');
    $student = mkTestUser('estudiante');
    $enrollment = mkTestEnrollment($student, $section);
    $project = mkTestProject($enrollment, $section, $line);
    $type = \App\Models\EventType::create(['nombre' => 'Socialización / Defensa']);

    $this->actingAs($admin)
        ->post(route('events.store'), [
            'titulo' => 'Defensa del proyecto',
            'fecha_inicio' => now()->addDay()->format('Y-m-d\TH:i'),
            'ubicacion' => 'Aula 3',
            'proyecto_id' => $project->id,
            'tipo_evento_id' => $type->id,
            'visible_para_roles' => ['estudiante', 'docente', 'coordinador'],
        ])
        ->assertRedirect();

    $this->actingAs($student)
        ->get(route('cartelera.index'))
        ->assertOk()
        ->assertSee('Defensa del proyecto')
        ->assertSee('Aula 3');
});

test('el servicio de respaldos genera un archivo para SQLite', function () {
    Storage::fake('local');

    $database = storage_path('app/private/backup-source.sqlite');
    file_put_contents($database, 'sqlite-data');

    config([
        'database.default' => 'sqlite',
        'database.connections.sqlite.database' => $database,
    ]);

    $path = (new BackupService())->create();

    Storage::disk('local')->assertExists($path);
    expect(Storage::disk('local')->get($path))->toBe('sqlite-data');

    @unlink($database);
});

test('un miembro puede descargar el documento y un ajeno no', function () {
    [$section, $line] = mkTestBase();

    $student = mkTestUser('estudiante');
    $outsider = mkTestUser('estudiante');
    $enrollment = mkTestEnrollment($student, $section);
    mkTestEnrollment($outsider, $section);
    $project = mkTestProject($enrollment, $section, $line);

    $type = DocumentType::firstOrCreate(['nombre' => 'Protocolo']);

    Storage::fake('local');
    Storage::disk('local')->put('protocols/test.docx', 'contenido');

    $document = ProjectDocument::create([
        'proyecto_id' => $project->id,
        'tipo_documento_id' => $type->id,
        'usuario_id' => $student->id,
        'ruta_archivo' => 'protocols/test.docx',
        'numero_envio' => 1,
    ]);

    $this->actingAs($student)
        ->get(route('documents.download', $document))
        ->assertOk();

    $this->actingAs($outsider)
        ->get(route('documents.download', $document))
        ->assertForbidden();
});

test('un estudiante no puede enviar el protocolo de un proyecto ajeno', function () {
    [$section, $line] = mkTestBase();

    $studentA = mkTestUser('estudiante');
    $studentB = mkTestUser('estudiante');

    $enrollmentA = mkTestEnrollment($studentA, $section);
    $enrollmentB = mkTestEnrollment($studentB, $section);

    mkTestProject($enrollmentA, $section, $line);
    $projectB = mkTestProject($enrollmentB, $section, $line);

    $this->actingAs($studentA)
        ->post(route('projects.submitProtocol', $projectB), [])
        ->assertForbidden();
});

test('un estudiante no puede solicitar tutor para un proyecto ajeno', function () {
    [$section, $line] = mkTestBase();

    $studentA = mkTestUser('estudiante');
    $studentB = mkTestUser('estudiante');

    $enrollmentA = mkTestEnrollment($studentA, $section);
    $enrollmentB = mkTestEnrollment($studentB, $section);

    $teacher = mkTestUser('docente');

    mkTestProject($enrollmentA, $section, $line);
    $projectB = mkTestProject($enrollmentB, $section, $line, [
        'estado_id' => UserStatus::ACTIVE->value,
    ]);

    $this->actingAs($studentA)
        ->post(route('tutors.request', $projectB), ['tutor_id' => $teacher->id])
        ->assertForbidden();
});

test('un estudiante no puede agregar bitácoras a un proyecto ajeno', function () {
    [$section, $line] = mkTestBase();

    $studentA = mkTestUser('estudiante');
    $studentB = mkTestUser('estudiante');

    $enrollmentA = mkTestEnrollment($studentA, $section);
    $enrollmentB = mkTestEnrollment($studentB, $section);

    $teacher = mkTestUser('docente');
    $tutorStatus = TutorRequestStatus::firstOrCreate(['id' => 3, 'nombre' => 'aceptada']);

    mkTestProject($enrollmentA, $section, $line);
    $projectB = mkTestProject($enrollmentB, $section, $line, [
        'tutor_id' => $teacher->id,
        'estado_solicitud_tutor_id' => $tutorStatus->id,
    ]);

    $this->actingAs($studentA)
        ->post(route('tutor-logs.store', $projectB), [
            'fecha_reunion' => now()->toDateString(),
            'descripcion' => 'Minuta falsa',
        ])
        ->assertForbidden();
});

test('un coordinador no puede editar ni borrar a un administrador', function () {
    $coordinator = mkTestUser('coordinador');
    $admin = mkTestUser('admin');

    $this->actingAs($coordinator)
        ->put(route('students.update', $admin), [
            'nombre' => 'Hackeado',
            'email' => 'hack@example.com',
            'cedula' => '12345678',
            'telefono' => '04141234567',
            'estado_id' => UserStatus::ACTIVE->value,
        ])
        ->assertNotFound();

    $this->actingAs($coordinator)
        ->delete(route('teachers.destroy', $admin))
        ->assertNotFound();

    $this->assertNotNull($admin->fresh());
});

test('un docente no puede editar el perfil de sus estudiantes', function () {
    [$section, $line] = mkTestBase();

    $teacher = mkTestUser('docente');
    $student = mkTestUser('estudiante');

    $section->teachers()->attach($teacher->id, ['activo' => true]);
    mkTestEnrollment($student, $section);

    $this->actingAs($teacher)
        ->put(route('students.update', $student), [
            'nombre' => 'Cambiado',
            'email' => 'cambiado@example.com',
            'cedula' => '12345678',
            'telefono' => '04141234567',
            'estado_id' => UserStatus::REJECTED->value,
        ])
        ->assertForbidden();
});

test('aprobar una prórroga guarda el permiso y no falla', function () {
    [$section, $line] = mkTestBase();

    $student = mkTestUser('estudiante');
    $coordinator = mkTestUser('coordinador');
    $enrollment = mkTestEnrollment($student, $section);
    $project = mkTestProject($enrollment, $section, $line);

    $this->actingAs($student)
        ->post(route('late-submission.store', $project), [
            'motivo' => 'Motivo suficientemente largo para la solicitud.',
        ])
        ->assertRedirect();

    $lateRequest = $project->lateSubmissionRequests()->firstOrFail();

    $this->actingAs($coordinator)
        ->post(route('late-requests.review', $lateRequest), [
            'decision' => 'approved',
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect($project->fresh()->permitir_envio_tardio)->toBeTrue();
    expect($lateRequest->fresh()->estado_id)->toBe(UserStatus::ACTIVE->value);
});

test('el día de cierre de una actividad sigue abierto', function () {
    $term = AcademicTerm::create([
        'nombre' => 'Trimestre 1',
        'periodo' => '2026-2027',
        'fecha_inicio' => now()->subDays(5)->toDateString(),
        'fecha_fin' => now()->addDays(5)->toDateString(),
    ]);

    AcademicActivity::create([
        'trimestre_academico_id' => $term->id,
        'nombre' => 'Carga de protocolos',
        'tipo' => 'protocol_submission',
        'fecha_inicio' => now()->subDay()->toDateString(),
        'fecha_fin' => now()->toDateString(),
    ]);

    expect(AcademicActivity::isOpen('protocol_submission'))->toBeTrue();
});

test('la evaluación del tutor exige todos los criterios y no divide por cero', function () {
    [$section, $line, $axis] = mkTestBase();

    $teacher = mkTestUser('docente');
    $student = mkTestUser('estudiante');
    $enrollment = mkTestEnrollment($student, $section);
    $project = mkTestProject($enrollment, $section, $line, [
        'estado_id' => UserStatus::ACTIVE->value,
        'tutor_id' => $teacher->id,
        'estado_solicitud_tutor_id' => 3,
    ]);

    $writtenType = CriteriaType::create(['nombre' => 'Informe Escrito']);
    $technicalType = CriteriaType::create(['nombre' => 'Desarrollo Técnico']);

    $written = EvaluationCriteria::create([
        'eje_tematico_id' => $axis->id,
        'tipo_criterio_id' => $writtenType->id,
        'nombre' => 'Redacción',
        'porcentaje_peso' => 100,
    ]);

    EvaluationCriteria::create([
        'eje_tematico_id' => $axis->id,
        'tipo_criterio_id' => $technicalType->id,
        'nombre' => 'Base de datos',
        'porcentaje_peso' => 100,
    ]);

    $this->actingAs($teacher)
        ->post(route('tutor-evaluations.store', $project), [
            'scores' => [$written->id => 100],
        ])
        ->assertRedirect()
        ->assertSessionHas('error');

    expect($project->fresh()->estado_id)->toBe(UserStatus::ACTIVE->value);
});

test('la evaluación completa del tutor aprueba y pasa a jurados', function () {
    [$section, $line, $axis] = mkTestBase();

    $teacher = mkTestUser('docente');
    $student = mkTestUser('estudiante');
    $enrollment = mkTestEnrollment($student, $section);
    $project = mkTestProject($enrollment, $section, $line, [
        'estado_id' => UserStatus::ACTIVE->value,
        'tutor_id' => $teacher->id,
        'estado_solicitud_tutor_id' => 3,
    ]);

    $writtenType = CriteriaType::create(['nombre' => 'Informe Escrito']);
    $technicalType = CriteriaType::create(['nombre' => 'Desarrollo Técnico']);

    $written = EvaluationCriteria::create([
        'eje_tematico_id' => $axis->id,
        'tipo_criterio_id' => $writtenType->id,
        'nombre' => 'Redacción',
        'porcentaje_peso' => 100,
    ]);

    $technical = EvaluationCriteria::create([
        'eje_tematico_id' => $axis->id,
        'tipo_criterio_id' => $technicalType->id,
        'nombre' => 'Base de datos',
        'porcentaje_peso' => 100,
    ]);

    $this->actingAs($teacher)
        ->post(route('tutor-evaluations.store', $project), [
            'scores' => [
                $written->id => 100,
                $technical->id => 100,
            ],
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect($project->fresh()->estado_id)->toBe(UserStatus::READY_FOR_EXPERTS->value);
    expect($project->fresh()->nota_escrita)->toBe(100.0);
});

test('no se puede borrar una sección con proyectos', function () {
    [$section, $line] = mkTestBase();

    $admin = mkTestUser('admin');
    $student = mkTestUser('estudiante');
    $enrollment = mkTestEnrollment($student, $section);

    mkTestProject($enrollment, $section, $line);

    $this->actingAs($admin)
        ->delete(route('sections.destroy', $section))
        ->assertRedirect()
        ->assertSessionHas('error');

    expect($section->fresh())->not->toBeNull();
});

test('guardar una sección con el mismo asesor no duplica el pivote', function () {
    [$section] = mkTestBase();

    $admin = mkTestUser('admin');
    $teacher = mkTestUser('docente');

    $section->teachers()->attach($teacher->id, ['activo' => true]);

    $this->actingAs($admin)
        ->put(route('sections.update', $section), [
            'nombre' => $section->nombre,
            'maximo_equipo' => $section->maximo_equipo,
            'trayecto_id' => $section->trayecto_id,
            'periodo' => $section->periodo,
            'activo' => 1,
            'teacher_id' => $teacher->id,
        ])
        ->assertRedirect();

    expect($section->teachers()->count())->toBe(1);
    expect($section->teachers()->wherePivot('activo', true)->count())->toBe(1);
});

test('no se puede invitar a un estudiante de otra sección', function () {
    [$section, $line, $axis, $trayecto] = mkTestBase();

    $otherSection = Section::create([
        'nombre' => 'Sección 2',
        'trayecto_id' => $trayecto->id,
        'maximo_equipo' => 3,
        'periodo' => '2026-2027',
        'activo' => true,
    ]);

    $sender = mkTestUser('estudiante');
    $receiver = mkTestUser('estudiante');

    $senderEnrollment = mkTestEnrollment($sender, $section);
    $receiverEnrollment = mkTestEnrollment($receiver, $otherSection);

    mkTestProject($senderEnrollment, $section, $line);

    $this->actingAs($sender)
        ->post(route('projects.invite'), [
            'inscripcion_receptor_id' => $receiverEnrollment->id,
        ])
        ->assertRedirect()
        ->assertSessionHas('error');

    expect(ProjectInvitation::count())->toBe(0);
});

test('dos trimestres pueden tener la misma actividad', function () {
    $first = AcademicTerm::create([
        'nombre' => 'Trimestre 1',
        'periodo' => '2026-2027',
        'fecha_inicio' => now()->subDays(10)->toDateString(),
        'fecha_fin' => now()->addDays(10)->toDateString(),
    ]);

    $second = AcademicTerm::create([
        'nombre' => 'Trimestre 2',
        'periodo' => '2026-2027',
        'fecha_inicio' => now()->addDays(20)->toDateString(),
        'fecha_fin' => now()->addDays(40)->toDateString(),
    ]);

    foreach ([$first, $second] as $term) {
        AcademicActivity::create([
            'trimestre_academico_id' => $term->id,
            'nombre' => 'Carga de protocolos',
            'tipo' => 'protocol_submission',
            'fecha_inicio' => $term->fecha_inicio->toDateString(),
            'fecha_fin' => $term->fecha_fin->toDateString(),
        ]);
    }

    expect(AcademicActivity::where('tipo', 'protocol_submission')->count())->toBe(2);
});

test('una invitación ya aceptada no se puede volver a aceptar', function () {
    [$section, $line] = mkTestBase();

    $sender = mkTestUser('estudiante');
    $receiver = mkTestUser('estudiante');
    $senderEnrollment = mkTestEnrollment($sender, $section);
    $receiverEnrollment = mkTestEnrollment($receiver, $section);

    $project = mkTestProject($senderEnrollment, $section, $line);

    $invitation = ProjectInvitation::create([
        'proyecto_id' => $project->id,
        'inscripcion_emisor_id' => $senderEnrollment->id,
        'inscripcion_receptor_id' => $receiverEnrollment->id,
        'estado_id' => UserStatus::PENDING->value,
    ]);

    $this->actingAs($receiver)
        ->post(route('invitations.accept', $invitation))
        ->assertRedirect();

    $this->actingAs($receiver)
        ->post(route('invitations.accept', $invitation))
        ->assertRedirect()
        ->assertSessionHas('error');

    expect(ProjectStudent::where('proyecto_id', $project->id)->where('inscripcion_id', $receiverEnrollment->id)->count())->toBe(1);
});
