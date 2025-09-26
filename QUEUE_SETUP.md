# Configuración de Queues para Carga Masiva de Usuarios

## ¿Qué son las Queues?

Las **queues** (colas) en Laravel permiten procesar tareas de forma asíncrona en segundo plano. Esto es especialmente útil para:

- Procesar archivos grandes sin causar timeouts
- Mejorar la experiencia del usuario (respuesta inmediata)
- Manejar tareas que requieren mucho tiempo de procesamiento

## Configuración Actual

El proyecto está configurado para usar **database queues** (colas en base de datos), que es la opción más simple para desarrollo.

### Archivos de configuración:
- `config/queue.php` - Configuración de queues
- `app/Jobs/ProcessUserCsv.php` - Job para procesar usuarios
- Tablas de base de datos: `jobs`, `job_batches`, `failed_jobs`

## Cómo Funciona

1. **Usuario sube archivo CSV** → Se valida y se divide en chunks
2. **Se crean jobs** → Cada chunk se envía a la cola
3. **Worker procesa jobs** → Los usuarios se crean en segundo plano
4. **Usuario recibe confirmación** → Inmediatamente, sin esperar

## Comandos para Ejecutar

### 1. Procesar Jobs (Worker)
```bash
# En una terminal separada, ejecutar:
php artisan queue:work

# Para desarrollo con más información:
php artisan queue:work --verbose  # Utilizo este mejor

# Para procesar solo un job y salir:
php artisan queue:work --once
```

### 2. Ver Estado de las Colas
```bash
# Ver jobs pendientes:
php artisan queue:monitor

# Ver jobs fallidos:
php artisan queue:failed
```

### 3. Limpiar Jobs Fallidos
```bash
# Reintentar jobs fallidos:
php artisan queue:retry all

# Limpiar jobs fallidos:
php artisan queue:flush
```

## Para Producción

### Opción 1: Supervisor (Recomendado)
Crear archivo `/etc/supervisor/conf.d/laravel-worker.conf`:
```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /ruta/a/tu/proyecto/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/ruta/a/tu/proyecto/storage/logs/worker.log
stopwaitsecs=3600
```

### Opción 2: Cron Job
Agregar a crontab:
```bash
* * * * * cd /ruta/a/tu/proyecto && php artisan schedule:run >> /dev/null 2>&1
```

## Monitoreo

### Logs
Los logs se guardan en:
- `storage/logs/laravel.log` - Logs generales
- `storage/logs/worker.log` - Logs del worker (si usas supervisor)

### Base de Datos
- Tabla `jobs` - Jobs pendientes
- Tabla `failed_jobs` - Jobs que fallaron
- Tabla `job_batches` - Información de lotes

## Solución de Problemas

### El worker no procesa jobs
1. Verificar que el worker esté ejecutándose: `php artisan queue:work`
2. Verificar la configuración en `.env`: `QUEUE_CONNECTION=database`
3. Verificar que las migraciones estén ejecutadas: `php artisan migrate`

### Jobs fallan
1. Revisar logs: `tail -f storage/logs/laravel.log`
2. Ver jobs fallidos: `php artisan queue:failed`
3. Reintentar: `php artisan queue:retry all`

### Performance
- Para archivos muy grandes, considera usar Redis en lugar de database
- Ajusta el tamaño de chunks en `UsersController::massStore()` (línea 112)
- Usa `php artisan queue:work --max-jobs=100` para limitar jobs por worker
