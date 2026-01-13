<nav class="blue darken-2">
    <div class="nav-wrapper container">
        <a href="{{ route('dashboard') }}" class="brand-logo">Sistema de Gestión</a>
        <ul id="nav-mobile" class="right hide-on-med-and-down">
            <li><a href="{{ route('dashboard') }}"><i class="material-icons left">dashboard</i>Dashboard</a></li>
            @if(Auth::user()->isAdmin())
                <li><a href="{{ route('users.index') }}"><i class="material-icons left">people</i>Usuarios</a></li>
            @endif
            <li><a href="{{ route('products.index') }}"><i class="material-icons left">shopping_cart</i>Productos</a></li>
            @if(Auth::user()->isAdmin())
                <li><a href="{{ route('audits.index') }}"><i class="material-icons left">assignment</i>Auditoría</a></li>
            @endif
            <li>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-flat white-text waves-effect">
                        <i class="material-icons left">exit_to_app</i>Salir
                    </button>
                </form>
            </li>
        </ul>
    </div>
</nav>
