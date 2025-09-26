<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Jobs\ProcessUserCsv;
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
        $user = User::findOrFail($id);  // si no lo encuentra lanza un 404
        return view('edit', compact('user'));
    }

    public function update(UserRequest $request, $id)
    {
        // return response()->json(['error' => 'Method not implemented'], 501);
        // buscar el usuario por id
        $user = User::findOrFail($id);
        
        $data = $request->validated();  // obtengo datos validados del form
        
        if (empty($data['password'])) { // si no se llena la contraseña, no se actualiza
            unset($data['password']);
        } else {    // si se llena la contraseña, se encripta
            $data['password'] = Hash::make($data['password']);
        }
        
        $user->update($data);  // actualizo el usuario con los datos
        
        return redirect()->route('users.index')->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $user = User::find($id);
    
        if (!$user) {   // si no encuentra el usuario, error
            return redirect()->route('users.index')->with('error', 'Usuario no encontrado.');
        }
        
        $user->delete();    // elimina el usuario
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
        try {
            \Log::info('Iniciando procesamiento de archivo CSV');
            
            // Validar que se haya subido un archivo
            if (!$request->hasFile('file')) {
                \Log::warning('No se encontró archivo en la request');
                return redirect()->back()->with('error', 'No se ha seleccionado ningún archivo.');
            }

            $file = $request->file('file');
            
            // Validar que sea un archivo CSV
            if ($file->getClientOriginalExtension() !== 'csv') {
                return redirect()->back()->with('error', 'El archivo debe ser un CSV.');
            }

            // Leer el archivo CSV
            \Log::info('Parseando archivo CSV');
            $csvData = $this->parseCsvFile($file);
            \Log::info('Datos parseados: ' . count($csvData) . ' filas');
            
            if (empty($csvData)) {
                \Log::warning('Archivo CSV vacío o formato incorrecto');
                return redirect()->back()->with('error', 'El archivo CSV está vacío o no tiene el formato correcto.');
            }

            // Dividir los datos en chunks para procesar en lotes
            $chunks = array_chunk($csvData, 50); // Procesar 50 usuarios por job
            $batchId = uniqid('batch_', true);
            \Log::info("Creando " . count($chunks) . " jobs para batch: $batchId");

            // Crear jobs para cada chunk
            foreach ($chunks as $index => $chunk) {
                \Log::info("Enviando job " . ($index + 1) . " con " . count($chunk) . " usuarios");
                ProcessUserCsv::dispatch($chunk, $batchId);
            }

            return redirect()->route('users.index')
                ->with('success', "Se han enviado " . count($csvData) . " usuarios para procesar. El proceso se ejecutará en segundo plano.");

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al procesar el archivo: ' . $e->getMessage());
        }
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

    /**
     * Parsear archivo CSV y convertir a array
     */
    private function parseCsvFile($file)
    {
        $csvData = [];
        $handle = fopen($file->getPathname(), 'r');
        
        if ($handle === false) {
            throw new \Exception('No se pudo abrir el archivo CSV.');
        }

        // Leer la primera fila (headers)
        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            throw new \Exception('El archivo CSV está vacío.');
        }

        // Normalizar headers (convertir a minúsculas y quitar espacios)
        $headers = array_map(function($header) {
            return trim(strtolower($header));
        }, $headers);

        // Validar que los headers requeridos estén presentes
        $requiredHeaders = ['nombre', 'email'];
        foreach ($requiredHeaders as $required) {
            if (!in_array($required, $headers)) {
                fclose($handle);
                throw new \Exception("El archivo CSV debe contener la columna '{$required}'.");
            }
        }

        // Leer las filas de datos
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== count($headers)) {
                continue; // Saltar filas con número incorrecto de columnas
            }

            $rowData = array_combine($headers, $row);
            
            // Filtrar filas vacías
            if (empty($rowData['nombre']) && empty($rowData['email'])) {
                continue;
            }

            $csvData[] = [
                'name' => trim($rowData['nombre'] ?? ''),
                'email' => trim($rowData['email'] ?? ''),
                'phone' => trim($rowData['telefono'] ?? $rowData['phone'] ?? ''),
                'dni' => trim($rowData['dni'] ?? ''),
            ];
        }

        fclose($handle);
        return $csvData;
    }
}
