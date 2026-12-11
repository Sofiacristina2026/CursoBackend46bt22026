@extends('layouts.app')
@section('titulo', 'Acessos')
@section('conteudo')
<div class="pagina-titulo"><h1>Entradas no site</h1></div>
<div class="cartao"><table class="tabela"><thead><tr><th>Data</th><th>Usuário</th><th>Página</th><th>IP</th></tr></thead><tbody>
@forelse($acessos as $acesso)<tr><td>{{ $acesso->created_at->format('d/m/Y H:i') }}</td><td>{{ $acesso->user?->name ?? 'Visitante' }}</td><td>{{ $acesso->path }}</td><td>{{ $acesso->ip_address }}</td></tr>@empty<tr><td colspan="4">Nenhum acesso registrado.</td></tr>@endforelse
</tbody></table>{{ $acessos->links('partials.paginacao') }}</div>
@endsection
