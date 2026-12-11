@extends('layouts.app')
@section('titulo', 'Novo usuário')
@section('conteudo')
<div class="cartao"><h1>{{ $usuario->exists ? 'Editar usuário' : 'Novo usuário' }}</h1><form method="POST" action="{{ $usuario->exists ? route('admin.usuarios.update', $usuario) : route('admin.usuarios.store') }}">@csrf @if($usuario->exists) @method('PUT') @endif
<div class="campo"><label>Nome</label><input name="name" value="{{ old('name', $usuario->name) }}" required>@error('name')<div class="erro-campo">{{ $message }}</div>@enderror</div>
<div class="campo"><label>E-mail</label><input type="email" name="email" value="{{ old('email', $usuario->email) }}" required>@error('email')<div class="erro-campo">{{ $message }}</div>@enderror</div>
<div class="campo"><label>Senha {{ $usuario->exists ? '(deixe vazia para manter)' : '' }}</label><input type="password" name="password" @required(! $usuario->exists)>@error('password')<div class="erro-campo">{{ $message }}</div>@enderror</div>
<div class="campo"><label>Confirme a senha</label><input type="password" name="password_confirmation" required></div>
<div class="campo"><label>Perfil</label><select name="role"><option value="staff" @selected(old('role', $usuario->role) === 'staff')>Equipe</option><option value="admin" @selected(old('role', $usuario->role) === 'admin')>Administrador</option></select></div>
<button class="btn btn-destaque">Salvar</button></form></div>
@endsection
