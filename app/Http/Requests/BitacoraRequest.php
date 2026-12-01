<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BitacoraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'equipo_id' => ['required', 'exists:equipos,id'],
            'fecha' => ['required', 'date'],
            'turno' => ['required', 'in:'.implode(',', array_keys(\App\Models\Bitacora::TURNOS))],
            'tipo' => ['required', 'in:'.implode(',', array_keys(\App\Models\Bitacora::TIPOS))],
            'titulo' => ['required', 'string', 'max:120'],
            'descripcion' => ['required', 'string', 'max:1000'],
            'estado' => ['required', 'in:'.implode(',', array_keys(\App\Models\Bitacora::ESTADOS))],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'exists' => 'El equipo seleccionado no es válido.',
            'date' => 'La fecha no tiene un formato válido.',
            'in' => 'El valor seleccionado para :attribute no es válido.',
            'max' => 'El campo :attribute no puede superar :max caracteres.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('titulo')) {
            $this->merge(['titulo' => trim($this->input('titulo'))]);
        }
        if ($this->filled('descripcion')) {
            $this->merge(['descripcion' => trim($this->input('descripcion'))]);
        }
    }
}
