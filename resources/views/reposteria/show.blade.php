<x-Empleado>
    <div class="encabezado-producto relative rounded-[15px] bg-cafe-200 p-[30px] text-center max-768:p-5">
        <h1 class="titulo-producto m-0 font-serif text-[32px] font-bold text-[#3e2a1f] max-768:text-[26px] max-480:text-[22px]">Producto</h1>
        <div class="volver-btn absolute left-5 top-5 max-768:static max-768:mt-2.5 max-768:text-center">
            <a href="{{ route('reposteria') }}" class="absolute left-[-123px] top-5 rounded-md bg-cafe-300 px-4 py-2 text-[14px] font-bold text-cafe-650 no-underline shadow-[inset_0_-2px_0_rgba(0,0,0,0.1)] transition-all duration-300 hover:bg-cafe-400 hover:text-[#5e3520] max-768:static max-768:left-auto max-768:top-auto max-768:mx-auto max-768:inline-block">Volver</a>
        </div>
    </div>

    <div class="producto-card mx-auto my-10 max-w-[720px] rounded-[12px] bg-cafe-500 p-[30px] text-[#3e2a1f] shadow-[0_6px_18px_rgba(0,0,0,0.15)] max-768:my-[30px] max-768:max-w-[90%] max-768:p-5">
        <div class="info-producto mb-[30px] rounded-[12px] bg-cafe-300 p-6">
            <h2 class="producto-nombre mb-2.5 font-serif text-[26px] font-bold max-768:text-[22px] max-480:text-[20px]">Nombre: {{ $producto->nombre }}</h2>
            <p class="producto-descripcion mb-5 text-base max-768:text-[15px]">{{ $producto->descripcion }}</p>

            <div class="producto-imagen-contenedor mb-5 text-center">
                <img src="{{ asset($producto->imagen) }}" alt="Imagen del producto" class="producto-imagen mx-auto h-auto max-w-[280px] rounded-[10px] shadow-[0_2px_10px_rgba(0,0,0,0.2)] max-768:max-w-[220px] max-480:max-w-[180px]" width="280" height="280" loading="lazy" decoding="async">
            </div>

            <p class="producto-precio mt-2.5 text-[20px] font-bold max-768:text-[18px] max-480:text-[16px]">Precio: ${{ $producto->precio }}</p>
        </div>

        <div class="acciones-producto mt-5 flex flex-wrap justify-between gap-4 max-768:flex-col max-768:gap-3">
            <a href="{{ route('reposteria.edit', $producto) }}" class="btn-editar inline-block cursor-pointer rounded-lg border-0 bg-[#b57e1e] px-[22px] py-2.5 text-center text-[14px] font-bold text-white no-underline shadow-[inset_0_-2px_0_rgba(0,0,0,0.2)] transition-colors duration-300 hover:bg-[#a06713] max-768:w-full max-768:p-3 max-768:text-base">Editar Producto</a>

            <form action="{{ route('reposteria.destroy', $producto) }}" method="POST" class="inline-block">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-eliminar inline-block cursor-pointer rounded-lg border-0 bg-[#a03c3c] px-[22px] py-2.5 text-center text-[14px] font-bold text-white no-underline shadow-[inset_0_-2px_0_rgba(0,0,0,0.2)] transition-colors duration-300 hover:bg-[#7a1e1e] max-768:w-full max-768:p-3 max-768:text-base">Eliminar Producto</button>
            </form>
        </div>
    </div>
</x-Empleado>
