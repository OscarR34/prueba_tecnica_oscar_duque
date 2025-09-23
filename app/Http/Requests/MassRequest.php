<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MassRequest extends FormRequest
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
            'csv_file' => 'required|file|mimes:csv,txt|max:5120', // 5MB
        ];
    }

    public function messages(): array
    {
        return [
            'csv_file.required' => 'Debes seleccionar un archivo CSV',
            'csv_file.mimes' => 'El archivo debe ser CSV (extensión .csv o .txt)',
            'csv_file.max' => 'El archivo no debe superar 5MB',
        ];
    }
}
