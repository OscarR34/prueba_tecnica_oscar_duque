<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Carga masiva de usuarios</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <style>
            .upload-container {
                background: white;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                padding: 3rem;
                margin-top: 2rem;
            }
            .upload-area {
                border: 2px  #dee2e6;
                border-radius: 10px;
                padding: 3rem 2rem;
                text-align: center;
                background: #f8f9fa;
                cursor: pointer;
            }
            .upload-area.dragover {
                border-color: #007bff;
                background: #e3f2fd;
            }
            .upload-icon {
                font-size: 3rem;
                color: #6c757d;
                margin-bottom: 1rem;
            }
            .file-info {
                background: #e9ecef;
                border-radius: 5px;
                padding: 10px;
                margin-top: 1rem;
                display: none;
            }
            .requirements {
                background: #fff3cd;
                padding: 1rem;
                margin: 1.5rem 0;
            }
        </style>
    </head>
    <body>
        
        <div class="container mt-4">
            <div class="row justify-content-center">
                <div class="col-10">
                    <div class="upload-container">
                        <div class="text-center mb-4">
                            <h1 class="h3">Carga Masiva de Usuarios</h1>
                            <p class="text-muted">Sube un archivo CSV para agregar varios usuarios al sistema</p>
                        </div>

                        <!-- mesajes de carga masiva -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="fas fa-check-circle"></i> 
                                <strong>¡Exito!</strong> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-circle"></i> 
                                <strong>Error:</strong> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- requisitos-->
                        <div class="requirements">
                            <h6 class="mb-2"><i class="fas fa-info-circle"></i> Requisitos del archivo CSV:</h6>
                            <ul class="mb-0 small">
                                <li>El archivo debe tener <strong>columnas en este orden</strong>: nombre, email, teléfono, dni</li>
                                <li>La <strong>primera fila</strong> debe contener los nombres de las columnas</li>
                                <li>Formato de ejemplo:</li>
                            </ul>
                            <div class="mt-2 small bg-white p-2 rounded">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>nombre</th>
                                            <th>email</th>
                                            <th>telefono</th>
                                            <th>dni</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Juan Perez</td>
                                            <td>juan@example.com</td>
                                            <td>322897453</td>
                                            <td>12345678A</td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>

                        <!-- seccion subir archivo -->
                        <form action="{{ route('users.mass-store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                            @csrf
                            
                            <div class="upload-area" id="uploadArea">
                                <h5>Haz clic para seleccionar un archivo CSV</h5>
                                <input type="file" name="file" id="fileInput" accept=".csv" class="d-none" required>
                                <button type="button" class="btn btn-primary mt-2" onclick="document.getElementById('fileInput').click()">
                                    Buscar archivo
                                </button>
                            </div>

                            <!-- Botón de enviar -->
                            <div class="d-flex justify-content-center gap-3 mt-4">
                                <a href="{{route('users.index')}}" class="btn btn-secondary">Volver</a>
                                <button type="submit" class="btn btn-success">Subir Archivo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>



        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>