@extends('layouts.app')
@section('titulo', 'Usuários')
@section('conteudo')
<div class="pagina-titulo"><h1>Usuários</h1><a class="btn btn-destaque" href="{{ route('admin.usuarios.create') }}">Novo usuário</a></div>
<div class="cartao"><table class="tabela"><thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th></th></tr></thead><tbody>
@foreach($usuarios as $usuario)<tr><td>{{ $usuario->name }}</td><td>{{ $usuario->email }}</td><td>{{ $usuario->isAdmin() ? 'Administrador' : 'Equipe' }}</td><td><a class="btn btn-outline" href="{{ route('admin.usuarios.edit', $usuario) }}">Editar</a> @if($usuario->id !== auth()->id())<form method="POST" action="{{ route('admin.usuarios.destroy', $usuario) }}">@csrf @method('DELETE')<button class="btn btn-outline">Excluir</button></form>@endif</td></tr>@endforeach
</tbody></table>{{ $usuarios->links('partials.paginacao') }}</div>
@endsection
