<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\TipoPlan;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(): View
    {
        $planes = Plan::with('tipoPlan')->orderByDesc('codigo_plan')->get();
        $tiposPlan = TipoPlan::orderBy('nombre')->get();

        return view('planes.index', compact('planes', 'tiposPlan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'id_tipo_plan' => ['required', 'integer', 'exists:tipo_plan,id_tipo_plan'],
            'descripcion' => ['required', 'string', 'min:5'],
            'precio' => ['required', 'numeric', 'min:0'],
            'cupos' => ['required', 'integer', 'min:1'],
            'observacion' => ['nullable', 'string', 'max:255'],
            'recomendacion' => ['nullable', 'string', 'max:255'],
        ]);

        $datos['estado'] = 'disponible';
        $datos['disponibilidad'] = true;
        $datos['id_documento'] = session('usuario.id', 100000003);

        Plan::create($datos);

        return redirect()->route('planes.index')->with('ok', 'Plan turístico creado correctamente en MySQL.');
    }

    public function update(Request $request, int $codigo_plan): RedirectResponse
    {
        $plan = Plan::findOrFail($codigo_plan);

        $datos = $request->validate([
            'id_tipo_plan' => ['required', 'integer', 'exists:tipo_plan,id_tipo_plan'],
            'descripcion' => ['required', 'string', 'min:5'],
            'precio' => ['required', 'numeric', 'min:0'],
            'cupos' => ['required', 'integer', 'min:0'],
            'estado' => ['required', 'in:disponible,no disponible,reservada'],
            'observacion' => ['nullable', 'string', 'max:255'],
            'recomendacion' => ['nullable', 'string', 'max:255'],
        ]);

        $datos['disponibilidad'] = $datos['estado'] === 'disponible' && $datos['cupos'] > 0;
        $plan->update($datos);

        return redirect()->route('planes.index')->with('ok', "Plan #{$codigo_plan} actualizado correctamente.");
    }

    public function destroy(int $codigo_plan): RedirectResponse
    {
        try {
            $plan = Plan::findOrFail($codigo_plan);
            $plan->delete();

            return redirect()->route('planes.index')->with('ok', "Plan #{$codigo_plan} eliminado de la base de datos.");
        } catch (QueryException $e) {
            return redirect()->route('planes.index')->with('error', 'No se puede eliminar este plan porque ya tiene reservas asociadas.');
        }
    }
}
