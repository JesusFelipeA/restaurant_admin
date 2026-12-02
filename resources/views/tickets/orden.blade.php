@php
    $pagada = $pago !== null;
    $cancelada = $orden->estado === 'CANCELADA';
    $fecha = $pagada ? $pago->fecha_hora : now();
    $metodos = ['EFECTIVO' => 'Efectivo', 'TARJETA' => 'Tarjeta', 'TRANSFERENCIA' => 'Transferencia'];
    $anchoContenido = $ancho === 58 ? 48 : 72; // área imprimible real en mm
    $articulos = $orden->detalle->sum(fn ($d) => $d->producto?->tipo === 'PESO' ? 1 : (int) $d->cantidad);
    $dinero = fn ($valor): string => '$' . number_format((float) $valor, 2);
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pagada ? 'Ticket' : 'Cuenta' }} · Mesa {{ $orden->mesa->numero }} · {{ $negocio['nombre'] }}</title>
    <link rel="icon" type="image/png" href="/icons/favicon-32.png">
    <style>
        @page { size: {{ $ancho }}mm auto; margin: 0; }

        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body {
            background: #e9e4de;
            color: #000;
            font-family: "Courier New", Courier, monospace;
            font-size: {{ $ancho === 58 ? '11px' : '12.5px' }};
            line-height: 1.35;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .ticket {
            width: {{ $anchoContenido }}mm;
            margin: 16px auto;
            padding: 4mm 0 6mm;
            background: #fff;
            box-shadow: 0 6px 24px rgba(0, 0, 0, .15);
        }
        .ticket > * { padding: 0 {{ $ancho === 58 ? '1mm' : '2mm' }}; }

        .centro { text-align: center; }
        .derecha { text-align: right; }
        .negrita { font-weight: 700; }
        .nombre { font-size: 1.7em; font-weight: 900; letter-spacing: .04em; line-height: 1.1; }
        .chico { font-size: .88em; }
        .grande { font-size: 1.45em; font-weight: 900; }
        .linea { border: 0; border-top: 1px dashed #000; margin: 2mm 0; padding: 0; }
        .doble { border-top: 3px double #000; }
        .aviso {
            margin: 2mm 0;
            padding: 1.5mm 0;
            border: 1.5px solid #000;
            text-align: center;
            font-weight: 900;
            letter-spacing: .05em;
        }
        .aviso.invertido { background: #000; color: #fff; }

        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: .4mm 0; }
        .cant { width: 1%; white-space: nowrap; padding-right: 2mm; font-weight: 700; }
        .importe { width: 1%; padding-left: 2mm; text-align: right; white-space: nowrap; }
        .detalle td { padding-top: 0; }
        .encabezado td { padding-bottom: 1mm; border-bottom: 1px dashed #000; }
        .encabezado + tr td { padding-top: 1.5mm; }
        .fila-dato { display: flex; justify-content: space-between; gap: 2mm; }

        /* Barra de herramientas: solo en pantalla */
        .herramientas {
            position: sticky; top: 0; z-index: 1;
            display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; align-items: center;
            padding: 10px; background: #1A1310; font-family: system-ui, sans-serif; font-size: 14px;
        }
        .herramientas button, .herramientas a {
            border: 0; border-radius: 10px; padding: 10px 16px; font: inherit; font-weight: 700;
            cursor: pointer; text-decoration: none; color: #fff; background: rgba(255,255,255,.12);
        }
        .herramientas .principal { background: #B23B1E; }
        .herramientas .activo { background: #E39B2D; color: #1A1310; }
        .herramientas span { color: rgba(255,255,255,.6); }

        @media print {
            body { background: #fff; }
            .herramientas { display: none !important; }
            .ticket { margin: 0; box-shadow: none; width: {{ $anchoContenido }}mm; padding-top: 0; }
        }
    </style>
</head>
<body>

<div class="herramientas">
    <button type="button" class="principal" onclick="window.print()">🖨 Imprimir</button>
    <span>Papel:</span>
    <a href="{{ request()->fullUrlWithQuery(['ancho' => 80, 'imprimir' => null]) }}" class="{{ $ancho === 80 ? 'activo' : '' }}">80 mm</a>
    <a href="{{ request()->fullUrlWithQuery(['ancho' => 58, 'imprimir' => null]) }}" class="{{ $ancho === 58 ? 'activo' : '' }}">58 mm</a>
    <button type="button" onclick="cerrarTicket()">Cerrar</button>
</div>

<div class="ticket">
    {{-- Encabezado del negocio --}}
    <div class="centro">
        <div class="nombre">{{ $negocio['nombre'] }}</div>
        @if (! empty($negocio['sucursal']))
            <div class="chico negrita">{{ $negocio['sucursal'] }}</div>
        @endif
        @if ($negocio['direccion'])
            <div class="chico">{{ $negocio['direccion'] }}</div>
        @endif
        @if ($negocio['telefono'])
            <div class="chico">Tel. {{ $negocio['telefono'] }}</div>
        @endif
        @if ($negocio['rfc'])
            <div class="chico">RFC {{ $negocio['rfc'] }}</div>
        @endif
    </div>

    <hr class="linea">

    @if ($cancelada)
        <div class="aviso">ORDEN CANCELADA</div>
    @elseif ($pagada)
        <div class="aviso invertido">TICKET DE PAGO</div>
    @else
        <div class="aviso">CUENTA</div>
    @endif

    {{-- Datos de la orden --}}
    <div>
        <div class="fila-dato"><span>Mesa:</span><span class="negrita">{{ $orden->mesa->numero }}</span></div>
        <div class="fila-dato"><span>Folio:</span><span>{{ str_pad($orden->id, 6, '0', STR_PAD_LEFT) }}</span></div>
        <div class="fila-dato"><span>Atendió:</span><span>{{ \Illuminate\Support\Str::limit($orden->mesero->nombre ?? '—', $ancho === 58 ? 16 : 24, '') }}</span></div>
        <div class="fila-dato"><span>Fecha:</span><span>{{ $fecha->format('d/m/Y H:i') }}</span></div>
    </div>

    <hr class="linea">

    {{-- Productos --}}
    <div>
        <table>
            <tr class="chico negrita encabezado">
                <td class="cant">CANT</td>
                <td>DESCRIPCIÓN</td>
                <td class="importe">IMPORTE</td>
            </tr>
            @forelse ($orden->detalle as $detalle)
                @php
                    $esPeso = $detalle->producto?->tipo === 'PESO';
                    $cantidad = $esPeso
                        ? rtrim(rtrim(number_format((float) $detalle->cantidad, 2), '0'), '.')
                        : (int) $detalle->cantidad;
                @endphp
                <tr>
                    <td class="cant">{{ $cantidad }}{{ $esPeso ? ' kg' : '' }}</td>
                    <td>{{ $detalle->producto->nombre ?? 'Producto' }}</td>
                    <td class="importe">{{ $dinero($detalle->subtotal) }}</td>
                </tr>
                @if ($esPeso || (int) $detalle->cantidad > 1)
                    <tr class="detalle chico">
                        <td></td>
                        <td colspan="2">@ {{ $dinero($detalle->precio_unitario) }}{{ $esPeso ? '/kg' : ' c/u' }}</td>
                    </tr>
                @endif
                @if ($detalle->observaciones)
                    <tr class="detalle chico">
                        <td></td>
                        <td colspan="2">* {{ $detalle->observaciones }}</td>
                    </tr>
                @endif
            @empty
                <tr><td colspan="3" class="centro">Sin productos</td></tr>
            @endforelse
        </table>
    </div>

    <hr class="linea">

    {{-- Totales --}}
    <div>
        <div class="fila-dato chico"><span>Artículos:</span><span>{{ $articulos }}</span></div>
        <hr class="linea doble">
        <div class="fila-dato grande"><span>TOTAL</span><span>{{ $dinero($pagada ? $pago->total : $total) }}</span></div>
        <hr class="linea doble">

        @if ($pagada)
            <div class="fila-dato"><span>Forma de pago:</span><span class="negrita">{{ $metodos[$pago->metodo_pago] ?? $pago->metodo_pago }}</span></div>
            @if ($pago->monto_recibido !== null)
                <div class="fila-dato"><span>Recibido:</span><span>{{ $dinero($pago->monto_recibido) }}</span></div>
                <div class="fila-dato negrita"><span>Cambio:</span><span>{{ $dinero($pago->cambio) }}</span></div>
            @endif
        @endif
    </div>

    <hr class="linea">

    <div class="centro">
        @if (! $pagada && ! $cancelada)
            <div class="negrita">ESTE TICKET NO ES UN</div>
            <div class="negrita">COMPROBANTE DE PAGO</div>
        @else
            <div class="negrita">{{ $negocio['mensaje_pie'] }}</div>
        @endif
        <div class="chico" style="margin-top: 2mm;">{{ now()->format('d/m/Y H:i:s') }}</div>
    </div>
</div>

<script>
    function cerrarTicket() {
        if (window.frameElement) {
            window.frameElement.remove();
        } else if (window.opener) {
            window.close();
        } else {
            history.back();
        }
    }

    @if ($imprimir)
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 150);
        });
        window.addEventListener('afterprint', function () {
            if (window.frameElement) {
                setTimeout(function () { window.frameElement && window.frameElement.remove(); }, 500);
            } else if (window.opener) {
                window.close();
            }
        });
    @endif
</script>
</body>
</html>
