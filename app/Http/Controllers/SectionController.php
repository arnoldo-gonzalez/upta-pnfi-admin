<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Section;
use App\Models\Trayecto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SectionController extends Controller
{
    /**
     * Display a listing of the sections.
     */
    public function index()
    {
        $sections = Section::with(['trayecto', 'activeTeacher'])->orderBy('trayecto_id')->paginate(10);
        
        return view('sections.index', compact('sections'));
    }

    public function create()
    {
        $trayectos = Trayecto::orderBy('numero')->get();
        $teachers = User::role('docente')
            ->where('estado_id', \App\Enums\UserStatus::ACTIVE->value)
            ->orderBy('nombre')
            ->get();

        return view('sections.create', compact('trayectos', 'teachers'));
    }

    public function edit(Section $section)
    {
        $trayectos = Trayecto::orderBy('numero')->get();
        $teachers = User::role('docente')
            ->where('estado_id', \App\Enums\UserStatus::ACTIVE->value)
            ->orderBy('nombre')
            ->get();

        $activeTeacher = $section->teachers()->wherePivot('activo', true)->first();
        $activeTeacherId = $activeTeacher ? $activeTeacher->id : null;
        
        return view('sections.edit', compact('section', 'trayectos', 'teachers', 'activeTeacherId'));
    }

    public function update(Request $request, Section $section)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'maximo_equipo' => ['required', 'integer', 'min:1'],
            'trayecto_id' => ['required', 'exists:trayectos,id'],
            'periodo' => ['required', 'string', 'max:20'],
            'activo' => ['nullable', 'boolean'],
            'teacher_id' => ['nullable', 'exists:usuarios,id'],
        ]);

        if ($request->filled('teacher_id') && ! User::role('docente')
            ->where('estado_id', \App\Enums\UserStatus::ACTIVE->value)
            ->whereKey($request->teacher_id)
            ->exists()) {
            return back()->withInput()->withErrors(['teacher_id' => __('The selected user is not an active teacher.')]);
        }

        $section->update([
            'nombre' => $request->nombre,
            'trayecto_id' => $request->trayecto_id,
            'maximo_equipo' => $request->maximo_equipo,
            'periodo' => $request->periodo,
            'activo' => $request->has('activo') ? $request->boolean('activo') : $section->activo,
        ]);

        $currentActiveTeacher = $section->teachers()->wherePivot('activo', true)->first();
        $newTeacherId = $request->filled('teacher_id') ? (int) $request->teacher_id : null;

        // Solo se toca el pivote si el asesor realmente cambió (o se quitó).
        if (! $currentActiveTeacher || $currentActiveTeacher->id !== $newTeacherId) {
            $section->teachers()->updateExistingPivot(
                $section->teachers()->wherePivot('activo', true)->pluck('usuarios.id')->toArray(),
                ['activo' => false]
            );

            if ($newTeacherId) {
                $section->teachers()->attach($newTeacherId, ['activo' => true]);
            }
        }

        AuditLog::record('update_section', 'Editó la sección ' . $section->nombre . ' del periodo ' . $section->periodo);

        return redirect()->route('sections.index')->with('success', __('Section updated successfully.'));
    }

    /**
     * Remove the specified section from storage.
     */
    public function destroy(Section $section)
    {
        if ($section->projects()->exists() || $section->enrollments()->exists()) {
            return back()->with('error', __('This section has projects or enrollments and cannot be deleted. Close the periodo instead.'));
        }

        $name = $section->nombre;
        $section->delete();

        AuditLog::record('delete_section', 'Eliminó la sección ' . $name);

        return redirect()->route('sections.index')->with('success', __('Section deleted successfully.'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'trayecto_id' => ['required', 'exists:trayectos,id'],
            'maximo_equipo' => ['required', 'integer', 'min:1'],
            'teacher_id' => ['nullable', 'exists:usuarios,id'],
            'periodo' => ['required', 'string', 'max:20'],
        ]);

        if ($request->filled('teacher_id') && ! User::role('docente')
            ->where('estado_id', \App\Enums\UserStatus::ACTIVE->value)
            ->whereKey($request->teacher_id)
            ->exists()) {
            return back()->withInput()->withErrors(['teacher_id' => __('The selected user is not an active teacher.')]);
        }

        $section = Section::create([
            'nombre' => $request->nombre,
            'trayecto_id' => $request->trayecto_id,
            'maximo_equipo' => $request->maximo_equipo,
            'periodo' => $request->periodo,
            'activo' => true,      
        ]);

        AuditLog::record('create_section', 'Creó la sección ' . $section->nombre . ' para el periodo ' . $section->periodo);

        if ($request->filled('teacher_id')) {
            $section->teachers()->attach($request->teacher_id, ['activo' => true]);
        }

        return redirect()->route('sections.index')->with('success', __('Section created successfully.'));
    }

    // Cerrar las secciones activas de un periodo (o todas si no se indica)
    public function closePeriod(Request $request)
    {
        $request->validate([
            'periodo' => ['nullable', 'string', 'max:20'],
        ]);

        $periodo = $request->input('periodo');

        $sections = Section::where('activo', true)
            ->when($periodo, fn ($query) => $query->where('periodo', $periodo))
            ->get();

        if ($sections->isEmpty()) {
            return back()->with('error', __('There are no active sections to close.'));
        }

        DB::transaction(function () use ($sections) {
            foreach ($sections as $section) {
                $section->update(['activo' => false]);

                // Cerrar también las inscripciones para que no sigan contando como activas.
                $section->enrollments()
                    ->where('activo', true)
                    ->update(['activo' => false, 'completado_en' => now()]);
            }
        });

        AuditLog::record('close_period', 'Cerró ' . $sections->count() . ' sección(es)' . ($periodo ? ' del periodo ' . $periodo : '') . '.');

        return redirect()->route('sections.index')->with('success', __('The selected sections and their enrollments have been closed.'));
    }

    // Clonar secciones de un periodo a otro
    public function clonePeriod(Request $request)
    {
        $request->validate([
            'current_period' => ['required', 'string'],
            'new_period' => ['required', 'string', 'different:current_period'],
        ]);

        $currentSections = Section::with('activeTeacher')->where('periodo', $request->current_period)->get();

        if ($currentSections->isEmpty()) {
            return back()->with('error', __('No sections found for the periodo :periodo.', ['periodo' => $request->current_period]));
        }

        $created = 0;

        DB::transaction(function () use ($currentSections, $request, &$created) {
            foreach ($currentSections as $section) {
                // Evitar duplicados si se pulsa "clonar" dos veces.
                $exists = Section::where('nombre', $section->nombre)
                    ->where('trayecto_id', $section->trayecto_id)
                    ->where('periodo', $request->new_period)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $newSection = Section::create([
                    'nombre' => $section->nombre,
                    'trayecto_id' => $section->trayecto_id,
                    'maximo_equipo' => $section->maximo_equipo,
                    'periodo' => $request->new_period,
                    'activo' => true,
                ]);

                // Copiar el asesor activo para que la nueva sección sea usable.
                $advisor = $section->activeTeacher->first();
                if ($advisor) {
                    $newSection->teachers()->attach($advisor->id, ['activo' => true]);
                }

                $created++;
            }
        });

        AuditLog::record('clone_period', 'Clonó ' . $created . ' sección(es) al periodo ' . $request->new_period . '.');

        return redirect()->route('sections.index')->with('success', __('Sections cloned to periodo :periodo successfully.', ['periodo' => $request->new_period]));
    }

}