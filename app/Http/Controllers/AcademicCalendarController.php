<?php

namespace App\Http\Controllers;

use App\Models\AcademicActivity;
use App\Models\AcademicTerm;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AcademicCalendarController extends Controller
{
    public function index()
    {
        // Traemos los trimestres ordenados por fecha, con sus actividades
        $terms = AcademicTerm::with('activities')->orderBy('fecha_inicio', 'desc')->get();
        return view('calendar.index', compact('terms'));
    }

    public function storeTerm(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'], // Ej: Trimestre 1
            'periodo' => ['required', 'string', 'max:20'], // Ej: 2025-2026
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['required', 'date', 'after:fecha_inicio'],
        ]);

        $overlaps = AcademicTerm::where('fecha_inicio', '<=', $validated['fecha_fin'])
            ->where('fecha_fin', '>=', $validated['fecha_inicio'])
            ->exists();

        if ($overlaps) {
            return back()->withInput()->withErrors([
                'fecha_inicio' => __('This term overlaps with an existing term.'),
            ]);
        }

        $term = AcademicTerm::create($validated);

        AuditLog::record('create_term', 'Creó el trimestre ' . $term->nombre . ' (' . $term->periodo . ').');

        return redirect()->route('calendar.index')->with('success', __('Term created successfully.'));
    }

    public function destroyTerm(AcademicTerm $term)
    {
        $name = $term->nombre;
        $term->delete(); // Las actividades se borran en cascada por la migración

        AuditLog::record('delete_term', 'Eliminó el trimestre ' . $name . '.');

        return redirect()->route('calendar.index')->with('success', __('Term deleted successfully.'));
    }

    public function storeActivity(Request $request, AcademicTerm $term)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'tipo' => ['required', 'string', Rule::in(['protocol_submission', 'tutor_request'])],
            'fecha_inicio' => ['required', 'date', 'after_or_equal:' . $term->fecha_inicio->toDateString()],
            'fecha_fin' => ['required', 'date', 'after:fecha_inicio', 'before_or_equal:' . $term->fecha_fin->toDateString()],
        ]);

        if ($request->date('fecha_inicio') < $term->fecha_inicio || $request->date('fecha_fin') > $term->fecha_fin) {
            return back()->withInput()->withErrors([
                'fecha_inicio' => __('The activity must be inside the term dates.'),
            ]);
        }

        // Reemplaza la ventana anterior del mismo tipo dentro del trimestre.
        $term->activities()->where('tipo', $validated['tipo'])->delete();
        $activity = $term->activities()->create($validated);

        AuditLog::record('create_activity', 'Creó la actividad ' . $activity->nombre . ' del trimestre ' . $term->nombre . '.');

        return redirect()->route('calendar.index')->with('success', __('Activity added successfully.'));
    }

    public function destroyActivity(AcademicActivity $activity)
    {
        $name = $activity->nombre;
        $activity->delete();

        AuditLog::record('delete_activity', 'Eliminó la actividad ' . $name . '.');

        return redirect()->route('calendar.index')->with('success', __('Activity deleted successfully.'));
    }
}