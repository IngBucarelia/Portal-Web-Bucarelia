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


            'nombre' => [
                Rule::requiredIf(function () {
                    return $this->input('anonimo') !== 'Anónimo';
                }),
                'nullable',
                'max:60',
                'regex:/^[a-zA-Z\s]+$/',
            ],


                'peticion' => [
                    'required_without_all:quejareclamo,reconocimiento,sugerencia',
                    function ($attribute, $value, $fail) {
                        // Verificar si al menos uno de los campos está marcado
                        $atLeastOneChecked = $this->input('peticion') ||
                            $this->input('quejareclamo') ||
                            $this->input('reconocimiento') ||
                            $this->input('sugerencia');

                        if (!$atLeastOneChecked) {
                            $fail('Debe seleccionar al menos una opción.');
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

            'recepcion' => [
                function ($attribute, $value, $fail) {
                    if ($this->input('anonimo') === 'Anónimo') {
                        return;
                    }

                    // Verificar si al menos uno de los campos está marcado
                    $atLeastOneChecked = $this->input('recepcion') ||
                        $this->input('celular_ch') ||
                        $this->input('correorespuesta_ch');

                    if (!$atLeastOneChecked) {
                        $fail('Debe seleccionar al menos una opción.');
                    }
                },
            ],



            'descripcion'=> 'required|max:300',
            'celular' => [
                Rule::requiredIf(function () {
                    return $this->input('anonimo') !== 'Anónimo'
                        && $this->input('celular_ch') === 'Celular';
                }),
                'nullable', // Asegura que el campo pueda ser nulo si no se cumple la condición
                'regex:/^[0-9]{10}$/',
                'numeric',
            ],

            'correorespuesta' => [
                Rule::requiredIf(function () {
                    return $this->input('anonimo') !== 'Anónimo'
                        && $this->input('correorespuesta_ch') === 'Correo';
                }),
                'nullable', // Asegura que el campo pueda ser nulo si no se cumple la condición
                'email',
                'max:60',

            ],

            'direccion' => [
                Rule::requiredIf(function () {
                    return $this->input('anonimo') !== 'Anónimo'
                        && $this->input('recepcion') === 'Recepción';
                }),
                'nullable', // Asegura que el campo pueda ser nulo si no se cumple la condición
                'max:60',

            ],




        ];
        
    }




    public function messages(): array
    {
        return [
            'required_without_all' => 'Debe seleccionar al menos una opción.',
            'descripcion.required' => 'Debes describir tu PQRS.',
            'descripcion.max' => 'El maximo de caracteres que puedes escribir es: max:300.',
            'nombre.required'=> 'Debes escribir tu nombre.',
            'nombre.max'=>'Exedio el maximo de caracteres para nombre: max:60',
            'nombre.regex'=>'El campo nombre solo acepta letras.',
            'celular.required'=> 'Debes ingresar tu celular.',
            'celular.regex' => 'El número de celular debe tener 10 dígitos numéricos.',
            'correorespuesta.required' => 'Debe ingresar un correo.',
            'correorespuesta.email' => 'El correo electrónico debe ser una dirección de correo válida.',
            'correorespuesta.max' => 'Exedio el maximo de caracteres max:60.',
            'direccion.max'=>'Exedio el maximo de caracteres max:60.'


        ];
    }


}
