<x-Empleado>
    <h1 class="font-serif text-[28px] font-bold text-cafe-700 max-768:text-[22px]">Pedidos</h1>

    <div class="my-5 w-full overflow-x-auto">
        <table class="w-full border-collapse border border-gray-200 bg-white max-768:block max-768:overflow-hidden">
            <thead class="bg-gray-100 max-768:hidden">
                <tr>
                    <th class="border border-gray-200 px-4 py-2 text-left">Cliente</th>
                    <th class="border border-gray-200 px-4 py-2 text-left">Producto</th>
                    <th class="border border-gray-200 px-4 py-2 text-left">Fecha de Entrega</th>
                    <th class="border border-gray-200 px-4 py-2 text-left">Dirección</th>
                    <th class="border border-gray-200 px-4 py-2 text-left">Cantidad</th>
                    <th class="border border-gray-200 px-4 py-2 text-left">Total</th>
                    <th class="border border-gray-200 px-4 py-2 text-left">Estado</th>
                    <th class="border border-gray-200 px-4 py-2 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pedidos as $pedido)
                    @php $detalle = $pedido->detalles->first(); @endphp
                    <tr class="max-768:mb-4 max-768:block max-768:rounded-lg max-768:border max-768:border-gray-200 max-768:bg-white max-768:p-2.5">
                        <td data-label="Cliente" class="border border-gray-200 px-4 py-2 max-768:block max-768:border-0 max-768:p-2.5 max-768:text-right max-768:relative before:content-[attr(data-label)] before:font-bold before:mr-2 max-768:before:inline-block max-768:before:text-left">{{ $pedido->cliente->nombre }}</td>
                        <td data-label="Producto" class="border border-gray-200 px-4 py-2 max-768:block max-768:border-0 max-768:p-2.5 max-768:text-right before:content-[attr(data-label)] before:font-bold before:mr-2 max-768:before:inline-block max-768:before:text-left">{{ $detalle->producto->nombre ?? 'N/A' }}</td>
                        <td data-label="Fecha de Entrega" class="border border-gray-200 px-4 py-2 max-768:block max-768:border-0 max-768:p-2.5 max-768:text-right before:content-[attr(data-label)] before:font-bold before:mr-2 max-768:before:inline-block max-768:before:text-left">{{ $pedido->fecha_entrega->format('Y-m-d') }}</td>
                        <td data-label="Dirección" class="border border-gray-200 px-4 py-2 max-768:block max-768:border-0 max-768:p-2.5 max-768:text-right before:content-[attr(data-label)] before:font-bold before:mr-2 max-768:before:inline-block max-768:before:text-left">{{ $pedido->direccion_entrega }}</td>
                        <td data-label="Cantidad" class="border border-gray-200 px-4 py-2 max-768:block max-768:border-0 max-768:p-2.5 max-768:text-right before:content-[attr(data-label)] before:font-bold before:mr-2 max-768:before:inline-block max-768:before:text-left">{{ $detalle->cantidad ?? '—' }}</td>
                        <td data-label="Total" class="border border-gray-200 px-4 py-2 max-768:block max-768:border-0 max-768:p-2.5 max-768:text-right before:content-[attr(data-label)] before:font-bold before:mr-2 max-768:before:inline-block max-768:before:text-left">${{ number_format($pedido->total, 2) }}</td>
                        <td data-label="Estado" class="border border-gray-200 px-4 py-2 max-768:block max-768:border-0 max-768:p-2.5 max-768:text-right before:content-[attr(data-label)] before:font-bold before:mr-2 max-768:before:inline-block max-768:before:text-left">{{ $pedido->estado }}</td>
                        <td data-label="Acciones" class="actions border border-gray-200 px-4 py-2 max-768:block max-768:border-0 max-768:p-2.5 max-768:text-right before:content-[attr(data-label)] before:font-bold before:mr-2 max-768:before:inline-block max-768:before:text-left">
                            <div class="flex flex-wrap gap-2 max-768:justify-center">
                                @if($pedido->estado === 'pendiente')
                                    <form action="{{ route('pedidos.aceptar', $pedido->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <button type="submit" class="button accept cursor-pointer rounded border-0 bg-green-500 px-3 py-1 text-[0.875rem] text-white">Aceptar</button>
                                    </form>
                                    <form action="{{ route('pedidos.rechazar', $pedido->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <button type="submit" class="button reject cursor-pointer rounded border-0 bg-amber-500 px-3 py-1 text-[0.875rem] text-white">Rechazar</button>
                                    </form>
                                @elseif($pedido->estado === 'rechazado')
                                    <form action="{{ route('pedidos.aceptar', $pedido->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <button type="submit" class="button accept cursor-pointer rounded border-0 bg-green-500 px-3 py-1 text-[0.875rem] text-white">Aceptar</button>
                                    </form>
                                    <form action="{{ route('pedidos.destroy', $pedido->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="button delete cursor-pointer rounded border-0 bg-red-600 px-3 py-1 text-[0.875rem] text-white">Eliminar</button>
                                    </form>
                                @else
                                    <span class="text-muted text-gray-600">Sin acciones</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-muted border border-gray-200 px-4 py-2 text-gray-600">No hay pedidos todavía.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-Empleado>
