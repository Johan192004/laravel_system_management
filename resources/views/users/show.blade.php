<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="mt-4">
                        <label for="">Nombre</label>
                        <input type="text" value="{{ $user-> name }}" disabled>
                    </div>
                    <div class="mt-4">
                        <label for="">Correo</label>
                        <input type="text" value="{{ $user-> email }}" disabled>
                    </div>
                    <a href="{{ route('users.index') }}">volver</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>