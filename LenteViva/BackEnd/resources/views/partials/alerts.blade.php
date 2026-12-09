@if (session('success'))
    <div class="alerta alerta-sucesso" role="alert">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alerta alerta-erro" role="alert">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alerta alerta-erro" role="alert">
        <strong>Corrija os erros abaixo:</strong>
        <ul>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif
