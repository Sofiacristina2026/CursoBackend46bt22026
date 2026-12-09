<header class="navbar">
    <div class="container">
        <a href="{{ route('home') }}" class="marca">Lente<span>.</span>Viva</a>

        <nav>
            @auth
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'ativo' : '' }}">Painel</a>
                <a href="{{ route('clientes.index') }}" class="{{ request()->routeIs('clientes.*') ? 'ativo' : '' }}">Clientes</a>
                <a href="{{ route('produtos.index') }}" class="{{ request()->routeIs('produtos.*') ? 'ativo' : '' }}">Catálogo</a>
                <a href="{{ route('agendamentos.index') }}" class="{{ request()->routeIs('agendamentos.*') ? 'ativo' : '' }}">Agendamentos</a>
            @endauth
        </nav>

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-destaque btn-pequeno">Sair</button>
            </form>
        @endauth
    </div>
</header>
