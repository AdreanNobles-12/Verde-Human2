<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Planes disponibles | Verde Human</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    <style>
        .database-plans { max-width: 1100px; margin: 48px auto; padding: 24px; }
        .database-plans h1 { color: #1f6f43; }
        .database-plan { background: #fff; border-radius: 14px; box-shadow: 0 5px 20px rgba(0,0,0,.08); margin: 16px 0; padding: 20px; }
        .database-plan h2 { margin: 0 0 8px; }
        .database-plan p { margin: 8px 0; }
        .database-plan-price { color: #1f6f43; font-size: 1.15rem; font-weight: bold; }
    </style>
</head>
<body>
    <main class="database-plans">
        <p><a href="{{ route('home') }}">← Volver a Verde Human</a></p>
        <h1>Experiencias disponibles</h1>
        <p>Esta lista se obtiene de las tablas <code>plan</code> y <code>tipo_plan</code> de MySQL.</p>

        @forelse ($planes as $plan)
            <article class="database-plan">
                <h2>{{ $plan->tipoPlan?->nombre ?? 'Experiencia rural' }}</h2>
                <p>{{ $plan->descripcion }}</p>
                <p class="database-plan-price">${{ number_format((float) $plan->precio, 0, ',', '.') }} COP</p>
                <p>Cupos: {{ $plan->cupos }} · Estado: {{ $plan->estado ?? 'disponible' }}</p>
                @if ($plan->observacion)
                    <p>Ten en cuenta: {{ $plan->observacion }}</p>
                @endif
            </article>
        @empty
            <p>No hay planes disponibles en la base de datos.</p>
        @endforelse
    </main>
</body>
</html>
