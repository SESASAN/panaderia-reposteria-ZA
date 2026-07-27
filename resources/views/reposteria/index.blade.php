<x-Empleado>
    <div class="panaderia-card mx-auto my-[60px] max-w-[420px] rounded-[10px] bg-cafe-500 p-[30px_25px] text-white shadow-[0_4px_10px_rgba(0,0,0,0.3)] max-768:my-[30px] max-768:mx-4 max-768:p-5">
        <h1 class="panaderia-title mb-[25px] text-left font-serif text-[28px] font-bold text-[#2e1f12] max-768:text-center max-768:text-[22px]">Repostería</h1>

        <div class="boton-contenedor mb-[30px] text-center">
            <a href="{{ route('reposteria.create') }}" class="boton-nuevo inline-block cursor-pointer rounded-lg border-0 bg-cafe-650 px-6 py-2.5 text-base font-bold text-white shadow-[0_4px_0_#6b3e22] transition-colors duration-300 hover:bg-cafe-700 max-768:w-full max-768:p-3 max-768:text-base">Nuevo producto</a>
        </div>

        <div class="productos-contenedor rounded-lg bg-cafe-300 p-5">
            <h2 class="productos-titulo mb-[15px] text-left text-[20px] font-bold text-[#3b2b1f] max-768:text-center max-768:text-[18px]">Nuestros productos</h2>
            <ul class="productos-lista m-0 list-none p-0">
                @foreach ($productos as $producto)
                    @if ($producto->categoria_id == 2)
                        <li class="producto-item mb-2.5 flex items-center gap-2.5 rounded-md bg-[#ede0d4] p-2.5 px-[15px] text-left text-[#3b2b1f] max-768:p-3 max-768:text-[0.95rem]">
                            <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" class="aspect-square h-[64px] w-[64px] rounded-full object-cover" width="64" height="64" loading="lazy" decoding="async">
                            <a href="{{ route('reposteria.show', $producto) }}" class="producto-link font-medium text-inherit no-underline hover:text-cafe-650">
                                {{ $producto->nombre }}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
</x-Empleado>
