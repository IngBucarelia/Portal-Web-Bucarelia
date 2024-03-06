<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class validacionesFormularios extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
    
            'nombre' => 'required_if:anonimo,0',
            
                'peticion' => [
                    'required_without_all:quejareclamo,reconocimiento,sugerencia',
                    function ($attribute, $value, $fail) {
                        // Verificar si al menos uno de los campos está marcado
                        $atLeastOneChecked = $this->input('peticion') ||
                            $this->input('quejareclamo') ||
                            $this->input('reconocimiento') ||
                            $this->input('sugerencia');
        
                        if (!$atLeastOneChecked) {
                            $fail('Debe seleccionar al menos una opciónr.');
                        }
                    },
                ],
       
                'empleados' => [
                    'required_without_all:contratista,visitante,comunidad,proveedor,conductor,cual',
                    function ($attribute, $value, $fail) {
                        // Verificar si al menos uno de los campos está marcado
                        $atLeastOneChecked = $this->input('empleados') ||
                            $this->input('contratista') ||
                            $this->input('visitante') ||
                            $this->input('comunidad') ||
                            $this->input('proveedor') ||
                            $this->input('conductor') ||
                            $this->input('cual');
        
                        if (!$atLeastOneChecked) {
                            $fail('Debe seleccionar al menos una opción o escribe cual.');
                        }
                    },
                ],
            
            'escrito' => [
                'required_without_all:cartelera,recepcion,plantacion,extractora,celular_ch,telefono_ch,correorespuesta_ch',
                function ($attribute, $value, $fail) {
                    // Verificar si al menos uno de los campos está marcado
                    $atLeastOneChecked = $this->input('escrito') ||
                        $this->input('recepcion') ||
                        $this->input('plantacion') ||
                        $this->input('cartelera') ||
                        $this->input('extractora') ||
                        $this->input('celular_ch') ||
                        $this->input('telefono_ch') ||
                        $this->input('correorespuesta_ch');
    
                    if (!$atLeastOneChecked) {
                        $fail('Debe seleccionar al menos una opción.');
                    }
                },
            ],

            

            'descripcion'=> 'required|max:300',
            'celular' => [
                Rule::requiredIf(function () {
                    return $this->input('celular_ch') === 'Celular';
                }),
                'nullable', // Asegura que el campo pueda ser nulo si no se cumple la condición
                'regex:/^[0-9]{10}$/',
                'numeric',
            ],

            'telefono' => [
                Rule::requiredIf(function () {
                    return $this->input('telefono_ch') === 'Telefono';
                }),
                'nullable', // Asegura que el campo pueda ser nulo si no se cumple la condición
                'regex:/^[0-9]{10}$/',
                'numeric',
            ],
            
       
            'correorespuesta' => 'required_if:correorespuesta_ch,Correo',
   
        ];
    }
    
    
    
    
    public function messages(): array
    {
        return [
            'required_without_all' => 'Debe seleccionar al menos una opción.',
            'descripcion.required' => 'Debes describir tu PQRS.',
            'descripcion.max' => 'el maximo de caracteres que puedes escribir es: max:300.',
            'nombre.required_if'=> 'Debes escribir tu nombre.',
            'telefono.required' => 'Debes ingresar tu teléfono.',
            'telefono.regex' => 'El número de telefono debe tener 10 dígitos numéricos.',
            'celular.required'=> 'Debes ingresar tu celular.',
            'celular.regex' => 'El número de celular debe tener 10 dígitos numéricos.',
            'correorespuesta.required_if' => 'Debe ingresar un correo.',
            'correorespuesta.email' => 'El correo electrónico debe ser una dirección de correo válida.',
            
            
        ];
    }
    
    
}
