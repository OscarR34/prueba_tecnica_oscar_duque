<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessUserCsv implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    protected $csvData;
    protected $batchId;

    /**
     * The number of times the job may be attempted.
     */
    public $tries = 3;

    /**
     * The maximum number of seconds the job can run.
     */
    public $timeout = 300; // 5 minutos

    /**
     * Create a new job instance.
     */
    public function __construct(array $csvData, string $batchId = null)
    {
        $this->csvData = $csvData;
        $this->batchId = $batchId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Procesar cada fila del CSV
            foreach ($this->csvData as $row) {
                $this->createUser($row);
            }
            
            Log::info("Job completado para batch: {$this->batchId}");
        } catch (\Exception $e) {
            Log::error("Error en ProcessUserCsv: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Crear un usuario individual
     */
    private function createUser(array $userData): void
    {
        // Validar que los datos requeridos estén presentes
        if (empty($userData['name']) || empty($userData['email'])) {
            Log::warning("Datos incompletos para usuario: " . json_encode($userData));
            return;
        }

        // Verificar si el usuario ya existe
        if (User::where('email', $userData['email'])->exists()) {
            Log::info("Usuario ya existe: {$userData['email']}");
            return;
        }

        // Crear el usuario
        User::create([
            'name' => $userData['name'],
            'email' => $userData['email'],
            'phone' => $userData['phone'] ?? null,
            'dni' => $userData['dni'] ?? null,
            'password' => Hash::make('password123'), // Contraseña por defecto
        ]);

        Log::info("Usuario creado: {$userData['email']}");
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Job ProcessUserCsv falló para batch {$this->batchId}: " . $exception->getMessage());
        Log::error("Datos del job: " . json_encode($this->csvData));
    }
}
