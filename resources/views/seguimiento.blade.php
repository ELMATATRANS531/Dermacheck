<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>DermaCheck - Seguimiento de pedido</title>
    <link href="https://cloudflare.com" rel="stylesheet">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/panel.css') }}" rel="stylesheet">
</head>
<body style="background:#f8fafc;">

    <header class="pn-top">
        <a class="pn-brand" href="{{ url('/cuenta') }}">
            <img src="{{ asset('img/dermacheck-icon.png') }}" alt="" />
            <span>DermaCheck</span>
            <small>Rastreo de envíos</small>
        </a>
        <div class="pn-top-actions">
            <a href="{{ url('/cuenta#productos') }}" class="pn-btn pn-btn-ghost pn-btn-sm">
                <i class="fa fa-arrow-left"></i> Volver a Productos
            </a>
            <a href="{{ url('/cuenta#notificaciones') }}" class="pn-btn pn-btn-sm">
                <i class="fa fa-bell"></i> Ver factura en Notificaciones
            </a>
        </div>
    </header>

    <main class="pn-main" style="max-width:960px; margin:28px auto; padding:0 16px;">
        @if (session('compra_ok'))
            <div style="margin-bottom:20px; padding:16px 20px; border-radius:12px; background:#dcfce7; border:1px solid #86efac; color:#15803d; font-weight:700; font-size:16px;">
                <i class="fa fa-check-circle"></i> {{ session('compra_ok') }}
            </div>
        @endif

        @if (!$pedido)
            <div class="pn-card-box" style="padding:28px; text-align:center;">
                <h3>Aún no tienes pedidos registrados</h3>
                <p style="color:#64748b;">Realiza una compra en la tienda para hacer seguimiento de tu envío en tiempo real.</p>
                <a href="{{ url('/cuenta#productos') }}" class="pn-btn">Ir a la tienda</a>
            </div>
        @else
            @php
                $paso = match ($pedido->status) {
                    'delivered' => 4,
                    'shipped'   => 3,
                    'paid'      => 2,
                    default     => 1,
                };
                $guia = 'DCK-' . strtoupper(substr(md5($pedido->order_number), 0, 8));
            @endphp

            <div class="pn-card-box" style="padding:26px; margin-bottom:24px; border-top:4px solid #0284c7;">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
                    <div>
                        <span style="font-size:12px; font-weight:700; color:#0284c7; text-transform:uppercase;">Rastreo oficial DermaCheck</span>
                        <h2 style="margin:4px 0 0; color:#0f172a;">Pedido {{ $pedido->order_number }}</h2>
                        <small style="color:#64748b;">Guía de transporte: <strong>{{ $guia }}</strong> • Fecha: {{ $pedido->order_date }}</small>
                    </div>
                    <span style="padding:6px 14px; border-radius:99px; font-weight:700; font-size:13px; background:#dcfce7; color:#15803d;">
                        {{ $pedido->status === 'delivered' ? 'Entregado' : ($pedido->status === 'shipped' ? 'En camino' : 'Preparando envío') }}
                    </span>
                </div>

                <!-- Línea de tiempo de seguimiento -->
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:14px; margin:20px 0;">
                    <div style="padding:14px; border-radius:12px; background:#dcfce7; border:1px solid #86efac; color:#15803d;">
                        <div style="font-size:20px; margin-bottom:4px;"><i class="fa fa-check-circle"></i></div>
                        <strong>1. Pago aprobado</strong>
                        <p style="margin:4px 0 0; font-size:12px;">Ref: {{ $pedido->payment_ref ?? 'Aprobado' }}</p>
                    </div>
                    <div style="padding:14px; border-radius:12px; background:{{ $paso >= 2 ? '#dcfce7' : '#f1f5f9' }}; border:1px solid {{ $paso >= 2 ? '#86efac' : '#cbd5e1' }}; color:{{ $paso >= 2 ? '#15803d' : '#64748b' }};">
                        <div style="font-size:20px; margin-bottom:4px;"><i class="fa fa-box-open"></i></div>
                        <strong>2. Empacando pedido</strong>
                        <p style="margin:4px 0 0; font-size:12px;">Farmacia central DermaCheck</p>
                    </div>
                    <div style="padding:14px; border-radius:12px; background:{{ $paso >= 3 ? '#dcfce7' : '#f1f5f9' }}; border:1px solid {{ $paso >= 3 ? '#86efac' : '#cbd5e1' }}; color:{{ $paso >= 3 ? '#15803d' : '#64748b' }};">
                        <div style="font-size:20px; margin-bottom:4px;"><i class="fa fa-truck"></i></div>
                        <strong>3. En camino</strong>
                        <p style="margin:4px 0 0; font-size:12px;">Mensajería especializada</p>
                    </div>
                    <div style="padding:14px; border-radius:12px; background:{{ $paso >= 4 ? '#dcfce7' : '#f1f5f9' }}; border:1px solid {{ $paso >= 4 ? '#86efac' : '#cbd5e1' }}; color:{{ $paso >= 4 ? '#15803d' : '#64748b' }};">
                        <div style="font-size:20px; margin-bottom:4px;"><i class="fa fa-home"></i></div>
                        <strong>4. Entregado</strong>
                        <p style="margin:4px 0 0; font-size:12px;">Entrega estimada: 24-48h</p>
                    </div>
                </div>

                <!-- Detalle de entrega y productos -->
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap:16px; margin-top:18px; padding-top:18px; border-top:1px solid #e2e8f0;">
                    <div>
                        <h4 style="margin:0 0 8px; font-size:15px;">Datos de entrega y pago</h4>
                        <p style="margin:0 0 4px; font-size:14px;"><strong>Dirección:</strong> {{ $pedido->address }}, {{ $pedido->neighborhood }}</p>
                        <p style="margin:0 0 4px; font-size:14px;"><strong>Ciudad:</strong> {{ $pedido->city }} ({{ $pedido->department }})</p>
                        <p style="margin:0 0 4px; font-size:14px;"><strong>Método de pago:</strong> {{ $pedido->payment_method ?? 'En línea' }}</p>
                        <p style="margin:0; font-size:15px; color:#0284c7;"><strong>Total pagado: $ {{ number_format((float) ($pedido->amount ?? 0), 0, ',', '.') }}</strong></p>
                    </div>
                    <div>
                        <h4 style="margin:0 0 8px; font-size:15px;">Productos en este envío</h4>
                        <ul style="margin:0; padding-left:18px; font-size:14px; color:#334155;">
                            @foreach ($detalles as $d)
                                <li><strong>{{ $d->name }}</strong> — Cantidad: {{ $d->quantity }} ($ {{ number_format((float) $d->unit_price * $d->quantity, 0, ',', '.') }})</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            @if ($misPedidos->count() > 1)
                <div class="pn-card-box" style="padding:20px;">
                    <h4 style="margin:0 0 12px;">Otros pedidos tuyos</h4>
                    <div style="display:flex; flex-wrap:wrap; gap:10px;">
                        @foreach ($misPedidos as $mp)
                            <a href="{{ url('/seguimiento-pedido/' . $mp->order_number) }}" class="pn-btn pn-btn-ghost pn-btn-sm">
                                <i class="fa fa-truck"></i> {{ $mp->order_number }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif
    </main>
</body>
</html>
