<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    @include('layouts.navbar')
    <div class="container" style="margin-top: 20px;">
        @if(session('message'))
            <div class="card-panel green lighten-4 green-text text-darken-4">
                {{ session('message') }}
            </div>
        @endif

        @if($errors->any())
            <div class="card-panel red lighten-4 red-text text-darken-4">
                <strong>¡Error!</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col s12">
                <h4>Gestión de Usuarios</h4>
                <a href="{{ route('users.create') }}" class="btn waves-effect waves-light blue">
                    <i class="material-icons left">add</i>Agregar Usuario
                </a>
            </div>
        </div>

        <table class="striped highlight responsive-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Fecha de Creación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="new badge {{ $user->role === 'admin' ? 'purple' : 'blue' }}" data-badge-caption="">{{ ucfirst($user->role) }}</span>
                        </td>
                        <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('users.show', $user->id) }}" class="btn-small blue waves-effect waves-light tooltipped" data-tooltip="Ver detalles">
                                <i class="material-icons">visibility</i>
                            </a>
                            <a href="{{ route('users.edit', $user->id) }}" class="btn-small orange waves-effect waves-light tooltipped" data-tooltip="Editar">
                                <i class="material-icons">edit</i>
                            </a>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro de eliminar este usuario?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-small red waves-effect waves-light tooltipped" data-tooltip="Eliminar">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            @else
                                <span class="grey-text">Usuario actual</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="center-align grey-text">
                            No hay usuarios registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="center-align" style="margin-top: 20px;">
            {{ $users->links() }}
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var elems = document.querySelectorAll('.tooltipped');
            M.Tooltip.init(elems);
        });
    </script>
</body>
</html>
