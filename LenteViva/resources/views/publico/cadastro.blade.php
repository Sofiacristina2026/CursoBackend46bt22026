@extends('layouts.publico')
@section('titulo', 'Criar conta')

@push('styles')
<style>
    .lv-nav { background:#56575b; }
    .site-main { max-width:none; min-height:calc(100vh - 76px); padding:48px 16px 72px; display:grid; place-items:center; background:linear-gradient(rgba(10,10,12,.62),rgba(10,10,12,.7)),url('/fotos/foto%20principal.png') center 30%/cover no-repeat; }
    .register-card { width:min(100%,680px); padding:34px; background:#fff; border-top:5px solid #6b2031; box-shadow:0 20px 48px rgba(0,0,0,.28); }
    .register-card__eyebrow { margin:0; color:#6b2031; font-size:.76rem; font-weight:800; letter-spacing:.18em; text-transform:uppercase; }
    .register-card h1 { margin:10px 0 9px; font-size:clamp(2rem,5vw,3rem); }
    .register-card__intro { margin:0 0 28px; color:#555459; }
    .register-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
    .register-grid .full { grid-column:1/-1; }
    .register-card .field { min-width:0; }
    .register-card .field input,.register-card .field select { border-color:#c9c6c8; border-radius:3px; }
    .register-card .field input:focus,.register-card .field select:focus { outline-color:#6b2031; }
    .register-actions { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px; margin-top:26px; }
    .register-actions p { margin:0; color:#555459; }
    .register-actions a { color:#6b2031; font-weight:700; text-decoration:underline; }
    @media (max-width:600px) { .site-main { padding:28px 12px 50px; } .register-card { padding:24px 18px; } .register-grid { grid-template-columns:1fr; gap:13px; } .register-grid .full { grid-column:auto; } .register-actions .btn { width:100%; } }
</style>
@endpush

@section('conteudo')
<section class="register-card" aria-labelledby="cadastro-titulo">
    <p class="register-card__eyebrow">Lente Viva Estúdio</p>
    <h1 id="cadastro-titulo">Crie sua conta</h1>
    <p class="register-card__intro">Cadastre seus dados para escolher ensaios e acompanhar suas sessões.</p>
    <form method="POST" action="{{ route('publico.salvar') }}">
        @csrf
        <div class="register-grid">
            <div class="field full"><label for="nome">Nome completo</label><input id="nome" name="nome" value="{{ old('nome') }}" autocomplete="name" required></div>
            <div class="field"><label for="email">E-mail</label><input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></div>
            <div class="field"><label for="telefone">Telefone</label><input id="telefone" type="tel" name="telefone" value="{{ old('telefone') }}" placeholder="(19) 99999-9999" autocomplete="tel" required></div>
            <div class="field"><label for="cpf">CPF (opcional)</label><input id="cpf" name="cpf" value="{{ old('cpf') }}" placeholder="000.000.000-00" inputmode="numeric" maxlength="14" autocomplete="off"></div>
            <div class="field"><label for="tipo_ensaio_preferido">Ensaio preferido</label><select id="tipo_ensaio_preferido" name="tipo_ensaio_preferido" required><option value="">Selecione</option>@foreach($tipos as $codigo => $nome)<option value="{{ $codigo }}" @selected(old('tipo_ensaio_preferido') === $codigo)>{{ $nome }}</option>@endforeach</select></div>
            <div class="field"><label for="password">Senha</label><input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required></div>
            <div class="field"><label for="password_confirmation">Confirme a senha</label><input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required></div>
        </div>
        <div class="register-actions"><button class="btn btn-red" type="submit">Criar conta</button><p>Já tem conta? <a href="{{ route('login') }}">Entrar</a></p></div>
    </form>
</section>
@endsection
