@extends('layouts.publico')
@section('titulo', 'Desenvolvedoras')

@push('styles')
<style>
    .lv-nav { background:#56575b; }
    .site-main { max-width:none; padding:0; }
    .designer-scene { position:relative; min-height:calc(100vh - 76px); overflow:hidden; padding:72px 20px 110px; background:radial-gradient(circle at 20% 20%,#dddcd6 0,#aaa9a4 44%,#858681 100%); }
    .designer-scene::before { content:""; position:absolute; inset:-10%; background:radial-gradient(ellipse at 82% 25%,rgba(255,255,255,.4),transparent 38%),radial-gradient(ellipse at 12% 85%,rgba(18,18,18,.22),transparent 48%); filter:blur(35px); pointer-events:none; }
    .designer-scene__inner { position:relative; max-width:1180px; margin:auto; }
    .designer-scene__eyebrow { margin:0 0 8px; color:#fff; font-size:.76rem; font-weight:800; letter-spacing:.25em; text-align:center; text-transform:uppercase; }
    .designer-scene__title { margin:0 0 72px; color:#101010; font-size:clamp(2rem,5vw,4.3rem); line-height:1.05; letter-spacing:-.04em; text-align:center; text-transform:uppercase; }
    .designer-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:68px 38px; align-items:start; }
    .designer-card { position:relative; min-height:460px; padding:52px 35px 34px 190px; border-radius:18px 18px 32px 18px; background:repeating-linear-gradient(to bottom,transparent 0,transparent 31px,rgba(77,83,81,.13) 32px,transparent 33px),#eee9d7; box-shadow:0 22px 50px rgba(0,0,0,.22),inset 0 0 0 1px rgba(255,255,255,.45); }
    .designer-card::before { content:""; position:absolute; top:19px; left:43%; width:38px; height:8px; border:3px solid #a7a7a2; border-bottom:0; border-radius:16px 16px 0 0; transform:rotate(10deg); }
    .designer-photo { position:absolute; top:-33px; left:24px; width:145px; padding:8px 8px 27px; background:#fff; box-shadow:0 8px 18px rgba(0,0,0,.22); transform:rotate(-7deg); }
    .designer-photo__square { width:100%; aspect-ratio:1; overflow:hidden; display:grid; place-items:center; border:1px dashed #8e8e8e; background:linear-gradient(135deg,#d5d5d2,#a7a7a4); color:#555; text-align:center; font-size:.72rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; }
    .designer-photo__square img { display:block; width:100%; height:100%; object-fit:cover; object-position:center; transform-origin:center; }
    .designer-photo__square img.face-yasmin { transform:translate(0,-10px) rotate(90deg) scale(1.7); }
    .designer-photo__square img.face-sofia { transform:translate(-16px,-8px) rotate(-90deg) scale(1.7); }
    .designer-photo__caption { display:block; padding-top:8px; color:#111; font-family:'Great Vibes',cursive; font-size:1.35rem; text-align:center; line-height:1; }
    .designer-card h2 { margin:0 0 34px; color:#111; font-size:clamp(1.55rem,2.6vw,2.15rem); font-weight:900; letter-spacing:-.045em; line-height:1.1; text-transform:uppercase; }
    .designer-card h2 span { display:block; }
    .designer-card__name { margin:0 0 26px; font-size:1.5rem; font-weight:800; text-transform:uppercase; }
    .designer-card dl { margin:0; }
    .designer-card dt { margin:17px 0 2px; color:#444; font-size:.72rem; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
    .designer-card dd { margin:0; color:#111; font-size:.95rem; overflow-wrap:anywhere; }
    .designer-card a { color:#111; text-decoration:none; border-bottom:1px solid #111; }
    .designer-card a:hover { color:#b40000; border-color:#b40000; }
    .designer-scene__note { position:relative; max-width:760px; margin:42px auto 0; color:#222; font-size:.84rem; text-align:center; }
    @media (max-width:1000px) { .designer-card { padding-left:150px; } .designer-photo { width:114px; left:19px; } }
    @media (max-width:760px) { .designer-scene { padding:48px 16px 80px; } .designer-scene__title { margin-bottom:65px; } .designer-grid { grid-template-columns:1fr; max-width:520px; margin:auto; } .designer-card { min-height:390px; padding-left:170px; } .designer-photo { width:132px; } }
    @media (max-width:440px) { .designer-card { min-height:450px; padding:158px 22px 25px; } .designer-photo { top:-38px; left:24px; width:128px; } .designer-card h2 { margin-bottom:22px; } .designer-card__name { margin-bottom:16px; } }
</style>
@endpush

@section('conteudo')
<section class="designer-scene" aria-labelledby="designer-title">
    <div class="designer-scene__inner">
        <p class="designer-scene__eyebrow">Lente Viva Estúdio</p>
        <h1 id="designer-title" class="designer-scene__title">Desenvolvedoras</h1>
        <div class="designer-grid">
            @foreach($desenvolvedoras as $desenvolvedora)
                <article class="designer-card">
                    <div class="designer-photo">
                        <div class="designer-photo__square">
                            @if($desenvolvedora['foto'])
                                <img class="{{ $loop->first ? 'face-yasmin' : 'face-sofia' }}" src="{{ asset('fotos/'.$desenvolvedora['foto']) }}" alt="Foto de {{ $desenvolvedora['nome'] }}">
                            @else
                                <span>Foto<br>em breve</span>
                            @endif
                        </div>
                        <span class="designer-photo__caption">{{ $desenvolvedora['nome'] }}</span>
                    </div>
                    <h2><span>Conheça a</span> desenvolvedora</h2>
                    <p class="designer-card__name">{{ $desenvolvedora['nome'] }}</p>
                    <dl>
                        <dt>E-mail</dt>
                        <dd>@if($desenvolvedora['email'])<a href="mailto:{{ $desenvolvedora['email'] }}">{{ $desenvolvedora['email'] }}</a>@else A informar @endif</dd>
                        <dt>Telefone</dt>
                        <dd>@if($desenvolvedora['telefone'])<a href="tel:{{ preg_replace('/\D/', '', $desenvolvedora['telefone']) }}">{{ $desenvolvedora['telefone'] }}</a>@else A informar @endif</dd>
                    </dl>
                </article>
            @endforeach
        </div>
        <p class="designer-scene__note">Projeto Integrador SENAI-SP · Lente Viva Estúdio</p>
    </div>
</section>
@endsection
