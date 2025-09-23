<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Http\Requests\MassRequest;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users', compact('users'));
    }

    public function create()
    {
        // return response('Error 500: Internal Server Error', 500);
        // me retorna al formulario crear usuario
        return view('create');
    }

    public function store(UserRequest $request)
    {
        // return response()->json(['error' => 'Method not implemented'], 501);
        
        // crear usuario con los datos validados
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'dni' => $request->dni,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario creado exitosamente.');
    }

    public function edit($id)
    {
        // return response('Error 404: Page Not Found', 404);
        $user = User::findOrFail($id);
        return view('edit', compact('user'));
    }

    public function update(UserRequest $request, $id)
    {
        // return response()->json(['error' => 'Method not implemented'], 501);
        // buscar el usuario por id
        $user = User::findOrFail($id);
        
        $data = $request->validated();
        
        // solo actualizar la contraseña si se proporciona una nueva
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }
        
        $user->update($data);
        
        return redirect()->route('users.index')->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $user = User::find($id);
    
        if (!$user) {
            return redirect()->route('users.index')->with('error', 'Usuario no encontrado.');
        }
        
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }

    // ==================================================
    // MASS USER CREATION METHODS
    // ==================================================

    public function massCreate()
    {
        // return response()->json(['error' => 'Mass creation view not implemented'], 501);
        return view('mass-create');
    }

    public function massStore(MassRequest $request)
    {
        return response()->json(['error' => 'Mass store method not implemented'], 501);
        
    }

    public function massPreview(Request $request)
    {
        return response()->json(['error' => 'Mass preview method not implemented'], 501);
    }

    public function csvTemplate()
    {
        return response()->json(['error' => 'CSV template method not implemented'], 501);
    }

    // ==================================================
    // MASS USER DELETION METHODS
    // ==================================================

    public function massDelete()
    {
        return response()->json(['error' => 'Mass deletion view not implemented'], 501);
    }

    public function massDestroy(Request $request)
    {
        return response()->json(['error' => 'Mass destroy method not implemented'], 501);
    }
}
