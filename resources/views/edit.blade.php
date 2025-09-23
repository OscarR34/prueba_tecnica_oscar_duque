<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>EDITAR</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body>
        <div class="container">
            <div class="col-12 text-center mt-5">
                <h2>Editar usuario</h2>
            </div>

            <div class="row d-flex justify-content-center">
                <div class="col-6 rounded shadow p-4 mt-3">
                    <form action="{{route('users.update', $user->id)}}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <input name="name" type="text" class="form-control" placeholder="Nombre del usuario" value="{{ $user->name }}">
                            @error('name') 
                                <div class="alert alert-danger p-2 mt-1 small" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <input name="email" type="email" class="form-control" placeholder="Correo del usuario" value="{{ $user->email }}">
                            @error('email')
                                <div class="alert alert-danger p-2 mt-1 small" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <input name="phone" type="text" class="form-control" placeholder="Teléfono del usuario" value="{{ $user->phone }}">
                            @error('phone')
                                <div class="alert alert-danger p-2 mt-1 small" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <input name="dni" type="text" class="form-control" placeholder="DNI del usuario" value="{{ $user->dni }}">
                            @error('dni')
                                <div class="alert alert-danger p-2 mt-1 small" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <input name="password" type="password" class="form-control" placeholder="Contraseña">
                            @error('password')
                                <div class="alert alert-danger p-2 mt-1 small" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <input name="password_confirmation" type="password" class="form-control" placeholder="Confirmar contraseña">
                        </div>

                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{route('users.index')}}" class="btn btn-secondary">Volver</a>
                            <button type="submit" class="btn btn-success">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxMxD2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>