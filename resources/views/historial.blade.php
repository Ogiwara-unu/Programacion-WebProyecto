@extends('layouts.app')
@section('titulo', 'Historial de Transacciones')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-clock-history"></i> Historial de Transacciones</h3>
</div>
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID Compra</th>
                        <th>Comprador</th>
                        <th>Vehículo</th>
                        <th>Vendedor</th>
                        <th>Ubicación</th>
                        <th>Precio Final</th>
                        <th>Método Pago</th>
                        <th>Estado Compra</th>
                        <th>Fecha Compra</th>
                        <th>Reseña</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($datos as $compra)
                    <tr>
                        {{-- Campo 1: ID Compra (tabla compras) --}}
                        <td>{{ $compra->id_compra }}</td>

                        {{-- Campo 2: Comprador (tabla usuarios) --}}
                        <td>{{ $compra->usuario->nombre ?? '-' }}</td>

                        {{-- Campo 3: Vehículo (tabla vehiculos) --}}
                        <td>
                            {{ $compra->vehiculo->marca ?? '-' }}
                            {{ $compra->vehiculo->modelo ?? '' }}
                            ({{ $compra->vehiculo->anio ?? '' }})
                        </td>

                        {{-- Campo 4: Vendedor (tabla usuarios via vehiculo) --}}
                        <td>{{ $compra->vehiculo->vendedor->nombre ?? '-' }}</td>

                        {{-- Campo 5: Ubicación (tabla ubicaciones) --}}
                        <td>
                            @if($compra->vehiculo->ubicacion)
                                {{ $compra->vehiculo->ubicacion->ciudad }},
                                {{ $compra->vehiculo->ubicacion->pais }}
                            @else
                                -
                            @endif
                        </td>

                        {{-- Campo 6: Precio Final (tabla compras) --}}
                        <td>${{ number_format($compra->precio_final, 2) }}</td>

                        {{-- Campo 7: Método de Pago (tabla pagos) --}}
                        <td>
                            @if($compra->pagos->count())
                                {{ $compra->pagos->first()->metodo_pago }}
                            @else
                                <span class="text-muted">Sin pago</span>
                            @endif
                        </td>

                        {{-- Campo 8: Estado Compra (tabla compras) --}}
                        <td>
                            <span class="badge
                                {{ $compra->estado == 'pagado' ? 'bg-success' :
                                   ($compra->estado == 'pendiente' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                {{ $compra->estado }}
                            </span>
                        </td>

                        {{-- Campo 9: Fecha Compra (tabla compras) --}}
                        <td>{{ $compra->fecha_compra }}</td>

                        {{-- Campo 10: Reseña (tabla resenas) --}}
                        <td>
                            @if($compra->vehiculo->resenas->count())
                                @php $resena = $compra->vehiculo->resenas->first(); @endphp
                                <span class="text-warning">
                                    {{ str_repeat('★', $resena->calificacion) }}{{ str_repeat('☆', 5 - $resena->calificacion) }}
                                </span>
                            @else
                                <span class="text-muted">Sin reseña</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">No hay transacciones registradas</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection