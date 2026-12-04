<?php

namespace App\Http\Controllers;

use App\Models\Vacante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VacanteController extends Controller
{
    private function ensureCanManageVacantes(): void
    {
        abort_unless((bool) auth()->user()?->tienePermiso('vacantes.manage'), 403);
    }

    private function rules(): array
    {
        return [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:5000',
            'estudios' => 'required|string|max:3000',
            'conocimientos' => 'required|string|max:3000',
            'destrezas' => 'required|string|max:3000',
            'experiencia' => 'required|string|max:3000',
            'requisitos_adicionales' => 'nullable|string|max:3000',
        ];
    }

    private function messages(): array
    {
        return [
            'titulo.required' => 'El título de la vacante es obligatorio.',
            'titulo.max' => 'El título no puede superar los 255 caracteres.',
            'descripcion.required' => 'La descripción general de la vacante es obligatoria.',
            'estudios.required' => 'El campo de estudios realizados es obligatorio.',
            'conocimientos.required' => 'El campo de conocimientos es obligatorio.',
            'destrezas.required' => 'El campo de destrezas y habilidades es obligatorio.',
            'experiencia.required' => 'El campo de experiencia es obligatorio.',
        ];
    }

    public function index()
    {
        $this->ensureCanManageVacantes();

        $vacantes = Vacante::withCount('postulaciones')
            ->orderByDesc('id')
            ->get();

        return view('vacantes.index', compact('vacantes'));
    }

    public function create()
    {
        $this->ensureCanManageVacantes();

        return redirect()->route('vacantes.index');
    }

    public function store(Request $request)
    {
        $this->ensureCanManageVacantes();

        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return redirect()->route('vacantes.index')
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'create']));
        }

        $isActive = $request->boolean('activa');

        $vacante = Vacante::create([
            'titulo' => trim((string) $request->titulo),
            'descripcion' => trim((string) $request->descripcion),
            'estudios' => trim((string) $request->estudios),
            'conocimientos' => trim((string) $request->conocimientos),
            'destrezas' => trim((string) $request->destrezas),
            'experiencia' => trim((string) $request->experiencia),
            'requisitos_adicionales' => filled($request->requisitos_adicionales)
                ? trim((string) $request->requisitos_adicionales)
                : null,
            'activa' => $isActive ? 1 : 0,
            'estado' => $isActive ? 'activa' : 'no_disponible',
        ]);

        return redirect()->route('vacantes.index')
            ->with('success', "Vacante \"{$vacante->titulo}\" creada correctamente.");
    }

    public function edit(Vacante $vacante)
    {
        $this->ensureCanManageVacantes();

        return redirect()->route('vacantes.index');
    }

    public function update(Request $request, Vacante $vacante)
    {
        $this->ensureCanManageVacantes();

        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return redirect()->route('vacantes.index')
                ->withErrors($validator)
                ->withInput(array_merge(
                    $request->all(),
                    ['_modal' => 'edit', '_vacante_id' => $vacante->id]
                ));
        }

        $isActive = $request->boolean('activa');

        $vacante->update([
            'titulo' => trim((string) $request->titulo),
            'descripcion' => trim((string) $request->descripcion),
            'estudios' => trim((string) $request->estudios),
            'conocimientos' => trim((string) $request->conocimientos),
            'destrezas' => trim((string) $request->destrezas),
            'experiencia' => trim((string) $request->experiencia),
            'requisitos_adicionales' => filled($request->requisitos_adicionales)
                ? trim((string) $request->requisitos_adicionales)
                : null,
            'activa' => $isActive ? 1 : 0,
            'estado' => $isActive ? 'activa' : 'no_disponible',
        ]);

        return redirect()->route('vacantes.index')
            ->with('success', "Vacante \"{$vacante->titulo}\" actualizada correctamente.");
    }

    public function destroy(Vacante $vacante)
    {
        $this->ensureCanManageVacantes();

        return redirect()->route('vacantes.index')
            ->with('alerta', 'Las vacantes no se eliminan para conservar el historial de postulados. Usa Desactivar.');
    }

    public function desactivar($id)
    {
        $this->ensureCanManageVacantes();

        $vacante = Vacante::findOrFail($id);
        $vacante->update([
            'estado' => 'no_disponible',
            'activa' => 0,
        ]);

        return redirect()->route('vacantes.index')
            ->with('success', "Vacante \"{$vacante->titulo}\" desactivada correctamente.");
    }

    public function activar($id)
    {
        $this->ensureCanManageVacantes();

        $vacante = Vacante::findOrFail($id);
        $vacante->update([
            'estado' => 'activa',
            'activa' => 1,
        ]);

        return redirect()->route('vacantes.index')
            ->with('success', "Vacante \"{$vacante->titulo}\" activada correctamente.");
    }
}
