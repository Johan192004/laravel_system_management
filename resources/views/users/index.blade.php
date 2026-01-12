<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <div class="container mt-4">
        <div class="mb-3">
            <a href="{{ route('users.create') }}" class="btn btn-success">+ Agregar Usuario</a>
        </div>
    <table class="table table-dark">
  <thead>
    <th>id</th>
    <th>name</th>
    <th>email</th>
    <th>created_at</th>
    <th>actions</th>
  </thead>
  <tbody>
    @foreach($users as $user)
    <tr>
      <th scope="row">{{ $user -> id }}</th>
      <td>{{ $user -> name }}</td>
      <td>{{ $user -> email }}</td>
      <td>{{ $user -> created_at }}</td>
      <td>
        <a href="{{ route('users.show',$user->id) }}" class="btn btn-info">show</a>
        <a href="{{ route('users.edit',$user->id) }}" class="btn btn-warning">edit</a>
        <form action="{{ route('users.destroy',$user->id) }}" method="POST" style="display:inline;">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar este usuario?')">delete</button>
        </form>
      </td>
    </tr>
    @endforeach

  </tbody>
</table>
<div class="d-flex justify-content-center">
        {{ $users->links() }}
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

  <form action="{{ route('logout')}}" method="post">
    @csrf
    <button>Cerrar</button>
  </form>
  </body>
</html>