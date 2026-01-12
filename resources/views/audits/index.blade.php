<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body class="bg-dark">
    <div class="container mt-4">
        <form method="GET" action="{{ route('audits.index') }}">
            <table class="table table-dark table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Event</th>
                        <th>Modelo</th>
                        <th>IP</th>
                        <th>Datos Antiguos</th>
                        <th>Datos Nuevos</th>
                    </tr>
                    <tr>
                        <td><input type="text" name="id" class="form-control bg-secondary text-light" value="{{ request('id') }}"></td>
                        <td><input type="text" name="user" class="form-control bg-secondary text-light" value="{{ request('user') }}"></td>
                        <td>
                            <select name="event" class="form-control bg-secondary text-light">
                                <option value="">Todos</option>
                                @foreach($events as $event)
                                    <option value="{{ $event }}" {{ request('event') == $event ? 'selected' : '' }}>
                                        {{ $event }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                          <select name="auditable_type" class="form-control bg-secondary text-light">
                                <option value="">Todos</option>
                                @foreach($models as $model)
                                    <option value="{{ $model }}" {{ request('auditable_type') == $model ? 'selected' : '' }}>
                                        {{ $model }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="text" name="ip_address" class="form-control bg-secondary text-light" value="{{ request('ip_address') }}"></td>
                        <td colspan="2"><button type="submit" class="btn btn-warning" >Buscar</button></td>
                    </tr>
                </thead>
                <tbody>
                    @foreach($audits as $audit)
                    <tr>
                        <td>{{ $audit->id }}</td>
                        <td>{{ $audit->user ? $audit->user->name : 'Usuario no encontrado' }}</td>
                        <td>{{ $audit->event }}</td>
                        <td>{{ $audit->auditable_type }}</td>
                        <td>{{ $audit->ip_address }}</td>
                        <td><a href="{{ route('audits.show_old', $audit->id) }}" class="btn btn-primary" target="_blank">Ver</a></td>
                        <td><a href="{{ route('audits.show_new', $audit->id) }}" class="btn btn-primary" target="_blank">Ver</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </form>
    </div>
</body>
</html>