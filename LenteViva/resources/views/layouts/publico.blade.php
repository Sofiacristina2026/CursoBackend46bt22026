<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') | Lente Viva</title>
    <style>
        :root { --preto:#0a0a0a; --vermelho:#6b2031; --cinza:#f4f4f4; }
        * { box-sizing:border-box; }
        body { margin:0; color:var(--preto); background:var(--cinza); font-family:Montserrat,'Segoe UI',sans-serif; line-height:1.5; }
        a { color:inherit; text-decoration:none; }
        button,input,select,textarea { font:inherit; }
        button { cursor:pointer; }
        .site-nav { background:#0a0a0a; color:white; display:flex; align-items:center; justify-content:space-between; gap:20px; padding:18px max(20px,calc((100vw - 1160px)/2)); }
        .site-logo { font-size:1.3rem; font-weight:700; white-space:nowrap; letter-spacing:.08em; }
        .site-logo span { color:var(--vermelho); }
        .site-links { display:flex; flex-wrap:wrap; align-items:center; gap:8px 22px; }
        .site-links a,.site-links button { color:white; background:none; border:0; padding:6px 0; text-transform:uppercase; font-size:.78rem; font-weight:700; letter-spacing:.08em; }
        .site-links a:hover,.site-links button:hover,.site-links .ativo { color:var(--vermelho); }
        .site-links form { margin:0; }
        .site-main { max-width:1160px; margin:auto; padding:42px 20px 80px; }
        .page-heading { margin-bottom:28px; }
        .eyebrow { color:var(--vermelho); font-size:.78rem; font-weight:700; letter-spacing:.18em; text-transform:uppercase; }
        h1 { font-size:clamp(2rem,5vw,3.7rem); line-height:1.1; text-transform:uppercase; margin:10px 0; }
        h2,h3 { line-height:1.2; }
        .muted { color:#666; }
        .notice { background:white; border-left:4px solid var(--vermelho); padding:15px 18px; margin-bottom:20px; }
        .notice.error { border-left-color:#a00000; color:#a00000; }
        .btn { display:inline-flex; align-items:center; justify-content:center; border:2px solid var(--preto); padding:10px 16px; background:white; font-weight:700; text-align:center; }
        .btn:hover { border-color:var(--vermelho); color:var(--vermelho); }
        .btn-red { background:var(--vermelho); border-color:var(--vermelho); color:white; }
        .btn-red:hover { background:#4a1422; border-color:#4a1422; color:white; }
        .btn-small { font-size:.82rem; padding:7px 11px; }
        .filter-bar { display:flex; flex-wrap:wrap; gap:12px; align-items:end; background:white; padding:18px; margin-bottom:24px; }
        .field { display:flex; flex-direction:column; gap:6px; min-width:140px; }
        .field label { font-size:.8rem; font-weight:700; }
        .field input,.field select,.field textarea { border:1px solid #bbb; background:white; border-radius:0; padding:10px; width:100%; min-height:44px; }
        .field input:focus,.field select:focus,.field textarea:focus { outline:2px solid var(--vermelho); outline-offset:1px; }
        .catalog-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:18px; }
        .product-card,.panel { background:white; padding:24px; border:1px solid #e1e1e1; }
        .product-card { display:flex; flex-direction:column; gap:10px; }
        .product-card h2 { font-size:1.3rem; margin:0; }
        .product-card p { margin:0; }
        .product-card .price { font-size:1.3rem; font-weight:700; margin-top:auto; }
        .tag { display:inline-block; color:var(--vermelho); text-transform:uppercase; letter-spacing:.1em; font-size:.72rem; font-weight:700; }
        .product-card form { display:flex; flex-wrap:wrap; gap:8px; align-items:end; }
        .product-card form .field { min-width:85px; max-width:105px; }
        .cart-layout { display:grid; grid-template-columns:minmax(0,1.3fr) minmax(280px,.7fr); gap:22px; align-items:start; }
        .cart-item { display:grid; grid-template-columns:minmax(0,1fr) auto; gap:14px; align-items:center; padding:18px 0; border-bottom:1px solid #ddd; }
        .cart-item:first-of-type { border-top:1px solid #ddd; }
        .cart-item h3 { margin:0 0 5px; }
        .cart-actions { display:flex; flex-wrap:wrap; align-items:end; justify-content:flex-end; gap:8px; }
        .cart-actions .field { min-width:75px; max-width:85px; }
        .cart-total { display:flex; justify-content:space-between; gap:12px; font-size:1.35rem; font-weight:700; padding:20px 0; }
        .checkout-form { display:grid; gap:15px; }
        .session-card { background:white; border-left:4px solid var(--vermelho); padding:22px; margin-bottom:14px; }
        .session-card h2 { margin:0 0 10px; }
        .session-card ul { padding-left:22px; }
        @media (max-width:760px) { .site-nav { align-items:flex-start; flex-direction:column; padding:17px 20px; } .site-links { gap:6px 14px; } .site-main { padding:28px 16px 60px; } .cart-layout { grid-template-columns:1fr; } .cart-item { grid-template-columns:1fr; } .cart-actions { justify-content:flex-start; } .filter-bar .field { flex:1 1 145px; } }
        @media (max-width:420px) { .site-links a,.site-links button { font-size:.69rem; } .catalog-grid { grid-template-columns:1fr; } .product-card,.panel { padding:18px; } }
    </style>
    @include('styles.navbar')
    @stack('styles')
</head>
<body>
    @include('partials.navbar')
    <main class="site-main">
        @if(session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="notice error" role="alert"><strong>Confira os dados:</strong><ul>@foreach($errors->all() as $erro)<li>{{ $erro }}</li>@endforeach</ul></div>@endif
        @yield('conteudo')
    </main>
</body>
</html>
