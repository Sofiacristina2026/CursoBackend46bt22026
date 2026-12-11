<header class="lv-nav">
    <div class="lv-nav__inner">
        <a class="lv-nav__brand" href="{{ route('publico.inicio') }}">LENTE<span>VIVA</span></a>
        <nav class="lv-nav__links" aria-label="Navegação principal">
            @auth
                <a href="{{ route('publico.inicio') }}" @if(request()->routeIs('publico.inicio')) aria-current="page" @endif>Início</a>
                <a href="{{ route('publico.catalogo') }}" @if(request()->routeIs('publico.catalogo')) aria-current="page" @endif>Pacotes e produtos</a>
                <a href="{{ route('carrinho.index') }}" @if(request()->routeIs('carrinho.*')) aria-current="page" @endif>Carrinho ({{ count(session('carrinho', [])) }})</a>
                @if(auth()->user()->cliente)
                    <a href="{{ route('publico.sessoes') }}" @if(request()->routeIs('publico.sessoes')) aria-current="page" @endif>Minhas sessões</a>
                @endif
                <a href="{{ route('publico.desenvolvedoras') }}" @if(request()->routeIs('publico.desenvolvedoras')) aria-current="page" @endif>Desenvolvedoras</a>
                @if(in_array(auth()->user()->role, ['staff', 'admin'], true))
                    <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Painel</a>
                    <a href="{{ route('clientes.index') }}" @if(request()->routeIs('clientes.*')) aria-current="page" @endif>Clientes</a>
                    <a href="{{ route('produtos.index') }}" @if(request()->routeIs('produtos.*')) aria-current="page" @endif>Gerir catálogo</a>
                    <a href="{{ route('agendamentos.index') }}" @if(request()->routeIs('agendamentos.*')) aria-current="page" @endif>Agenda</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.usuarios.index') }}" @if(request()->routeIs('admin.usuarios.*')) aria-current="page" @endif>Usuários</a>
                    <a href="{{ route('admin.acessos.index') }}" @if(request()->routeIs('admin.acessos.*')) aria-current="page" @endif>Acessos</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Sair</button></form>
            @else
                <a href="{{ route('publico.cadastro') }}" @if(request()->routeIs('publico.cadastro')) aria-current="page" @endif>Criar conta</a>
                <a href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Entrar</a>
            @endauth
        </nav>
    </div>
</header>