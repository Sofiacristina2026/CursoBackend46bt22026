@extends('layouts.app')

@section('titulo', 'Login')

@section('conteudo')
    <div class="tela-login">
        <div class="caixa-login">
            <h1>Lente<span>.</span>Viva</h1>
            <p class="subtitulo">Estúdio Fotográfico &mdash; painel administrativo</p>

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="campo">
                    <label for="email">E-mail <span class="obrigatorio">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="admin@lenteviva.com" required autofocus>
                    @error('email')
                        <div class="erro-campo">{{ $message }}</div>
                    @enderror
                </div>

                <div class="campo">
                    <label for="password">Senha <span class="obrigatorio">*</span></label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                    @error('password')
                        <div class="erro-campo">{{ $message }}</div>
                    @enderror
                </div>

                <div class="campo">
                    <label style="text-transform:none; font-weight:400;">
                        <input type="checkbox" name="remember" value="1" style="width:auto;">
                        Manter conectado
                    </label>
                </div>

                <button type="submit" class="btn btn-destaque" style="width:100%;">Entrar</button>
            </form>

            <p class="muted" style="margin-top:18px;">
                Acesso de demonstração: <strong>admin@lenteviva.com</strong> / <strong>password</strong>
            </p>
        </div>
    </div>
@endsection
