<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        $userId = $this->route('id'); // obtengo el id del usuario si es edicion

        return [
            'name' => 'required|string|min:1|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($userId)  // unico en la tabla users, si esta editando ignora el id
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users')->ignore($userId)
            ],
            'dni' => [
                'required',
                'string',
                'max:20', 
                Rule::unique('users')->ignore($userId)
            ],
            //          si el metodo es post es obligatorio, sino (put) es opcional
            'password' => $this->isMethod('post') ? 'required|string|min:8|confirmed' : 'nullable|string|min:8|confirmed',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.min' => 'El nombre no debe estar vacío.',
            'name.max' => 'El nombre es demasiado largo.',
            
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'El formato del correo no es valido.',
            'email.max' => 'El correo es demasiado largo.',
            'email.unique' => 'Este correo ya está registrado.', 
            
            'phone.required' => 'El teléfono es obligatorio.',
            'phone.max' => 'El teléfono es demasiado largo.',
            'phone.unique' => 'Este teléfono ya está registrado.',
            
            'dni.required' => 'El documento es obligatorio.',
            'dni.max' => 'El DNI es demasiado largo.',
            'dni.unique' => 'Este DNI ya está registrado.',
            
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ];
    }
}
