<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planes disponibles | Verde Human</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    <style>
        .database-plans { max-width: 1100px; margin: 48px auto; padding: 24px; }
        .database-plans h1 { color: #1f6f43; }
        .database-plan { background: #fff; border-radius: 14px; box-shadow: 0 5px 20px rgba(0,0,0,.08); margin: 16px 0; padding: 20px; }
        .database-plan h2 { margin: 0 0 8px; }
        .database-plan p { margin: 8px 0; }
        .database-plan-price { color: #1f6f43; font-size: 1.15rem; font-weight: bold; }
        .crud-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px; margin-top: 10px; }
        .crud-grid input, .crud-grid select { width: 100%; padding: 9px; border: 1px solid #c5d4ca; border-radius: 8px; }
        .btn-crud { background: #1f6f43; color: #fff; border: 0; padding: 10px 16px; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        .btn-del { background: #b83227; color: #fff; border: 0; padding: 8px 12px; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .alerta-ok { background: #e3f7ea; border-left: 4px solid #1f6f43; padding: 12px; border-radius: 8px; margin: 12px 0; }
        .alerta-err { background: #fdeaea; border-left: 4px solid #b83227; padding: 12px; border-radius: 8px; margin: 12px 0; }
    </style>
</head>
<body>
    <main class="database-plans">
        <p><a href="{{ route('home') }}">← Volver a Verde Human</a></p>
        <h1>Experiencias disponibles (CRUD)</h1>
        <p>Esta lista se conecta en tiempo real con las tablas <code>plan</code> y <code>tipo_plan</code> de MySQL.</p>

        @if(session('ok'))
            <div class="alerta-ok">{{ session('ok') }}</div>
        @endif
        @if(session('error'))
            <div class="alerta-err">{{ session('error') }}</div>
        @endif

        <!-- CREAR -->
        <section class="database-plan">
            <h2>+ Registrar nuevo plan turístico</h2>
            <form method="POST" action="{{ route('planes.store') }}">
                @csrf
                <div class="crud-grid">
                    <select name="id_tipo_plan" required>
                        @foreach(($tiposPlan ?? []) as $tipo)
                            <option value="{{ $tipo->id_tipo_plan }}">{{ $tipo->nombre }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="descripcion" required placeholder="Descripción del plan">
                    <input type="number" name="precio" step="1000" min="0" required placeholder="Precio (COP)">
                    <input type="number" name="cupos" min="1" required placeholder="Cupos disponibles">
                    <input type="text" name="observacion" placeholder="Observación (opcional)">
                    <input type="text" name="recomendacion" placeholder="Recomendación (opcional)">
                </div>
                <button type="submit" class="btn-crud">Guardar en MySQL</button>
            </form>
        </section>

        <!-- CONSULTAR, ACTUALIZAR Y ELIMINAR -->
        @forelse ($planes as $plan)
            <article class="database-plan">
                <h2>#{{ $plan->codigo_plan }} · {{ $plan->tipoPlan?->nombre ?? 'Experiencia rural' }}</h2>
                <p>{{ $plan->descripcion }}</p>
                <p class="database-plan-price">${{ number_format((float)$plan->precio, 0, ',', '.') }} COP</p>
                <p>Cupos: {{ $plan->cupos }} · Estado: {{ $plan->estado ?? 'disponible' }}</p>
                @if ($plan->observacion)
                    <p>Ten en cuenta: {{ $plan->observacion }}</p>
                @endif

                <div style="display:flex; gap:12px; align-items:flex-start; margin-top:12px; flex-wrap:wrap;">
                    <!-- ACTUALIZAR -->
                    <details>
                        <summary style="cursor:pointer; color:#1f6f43; font-weight:bold; padding:6px 0;">Editar plan</summary>
                        <form method="POST" action="{{ route('planes.update', $plan->codigo_plan) }}" class="crud-grid" style="margin-top:8px;">
                            @csrf
                            @method('PUT')
                            <select name="id_tipo_plan">
                                @foreach(($tiposPlan ?? []) as $tipo)
                                    <option value="{{ $tipo->id_tipo_plan }}" @selected($plan->id_tipo_plan == $tipo->id_tipo_plan)>{{ $tipo->nombre }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="descripcion" value="{{ $plan->descripcion }}" required>
                            <input type="number" name="precio" value="{{ (int)$plan->precio }}" required>
                            <input type="number" name="cupos" value="{{ $plan->cupos }}" required>
                            <select name="estado">
                                <option value="disponible" @selected($plan->estado === 'disponible')>disponible</option>
                                <option value="no disponible" @selected($plan->estado === 'no disponible')>no disponible</option>
                                <option value="reservada" @selected($plan->estado === 'reservada')>reservada</option>
                            </select>
                            <button type="submit" class="btn-crud" style="margin-top:0;">Actualizar</button>
                        </form>
                    </details>

                    <!-- ELIMINAR -->
                    <form method="POST" action="{{ route('planes.destroy', $plan->codigo_plan) }}" onsubmit="return confirm('¿Eliminar el plan #{{ $plan->codigo_plan }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-del">Eliminar</button>
                    </form>
                </div>
            </article>
        @empty
            <p>No hay planes disponibles en la base de datos.</p>
        @endforelse
    </main>
</body>
</html>
