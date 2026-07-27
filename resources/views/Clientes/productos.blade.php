<x-Layout>
    <div class="encabezado-producto relative rounded-[15px] bg-cafe-200 p-[30px] text-center max-768:p-5">
        <h1 class="titulo-producto m-0 font-serif text-[32px] font-bold text-[#3e2a1f] max-768:text-[26px] max-480:text-[22px]">Producto</h1>
        <div class="volver-btn absolute left-5 top-5 max-768:static max-768:mt-2.5 max-768:text-center">
            <a href="{{ route('reposteria') }}" class="absolute left-[-123px] top-5 rounded-md bg-cafe-300 px-4 py-2 text-[14px] font-bold text-cafe-650 no-underline shadow-[inset_0_-2px_0_rgba(0,0,0,0.1)] transition-all duration-300 hover:bg-cafe-400 hover:text-[#5e3520] max-768:static max-768:left-auto max-768:top-auto max-768:mx-auto max-768:inline-block">Volver</a>
        </div>
    </div>

    <div class="container my-10 mx-auto max-w-[700px] rounded-[12px] bg-white p-[30px] shadow-[0_4px_12px_rgba(0,0,0,0.1)] max-768:my-5 max-768:mx-5 max-768:p-5">
        <h2 class="mb-[15px] text-[28px] font-bold max-768:text-[1.5rem]">Nombre: {{ $producto->nombre }}</h2>
        <div class="img-container mb-5 flex w-full justify-center">
            <img src="{{ asset($producto->imagen) }}" alt="Imagen del producto" class="h-auto w-full max-w-[300px] rounded-[10px] shadow-[0_4px_8px_rgba(0,0,0,0.2)] max-768:max-w-full" width="300" height="300" loading="lazy" decoding="async">
        </div>
        <p class="description mb-5 text-[18px] text-[#5a4b3c]">{{ $producto->descripcion }}</p>
        <p class="price mb-[30px] text-[22px] font-semibold">Precio: ${{ $producto->precio }}</p>
    </div>

    <form action="{{ route('pedido.store', $producto) }}" method="POST" class="container my-10 mx-auto max-w-[700px] rounded-[12px] bg-white p-[30px] shadow-[0_4px_12px_rgba(0,0,0,0.1)] max-768:my-5 max-768:mx-5 max-768:p-5">
        @csrf

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Ingresa tu nombre" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Ingresa tu email" required>

        <label for="telefono">Teléfono:</label>
        <input type="tel" id="telefono" name="telefono" placeholder="Ingresa tu teléfono" required>

        <label for="fecha_entrega">Fecha:</label>
        <input type="date" id="fecha_entrega" name="fecha_entrega" required>

        <label for="direccion">Dirección:</label>
        <input type="text" id="direccion" name="direccion" placeholder="Ingresa tu dirección" required>

        <label for="cantidad">Cantidad:</label>
        <input type="number" id="cantidad" min="1" name="cantidad" placeholder="Ingresa la cantidad" required>

        <label for="total">Total:</label>
        <input type="text" id="total" name="total" readonly>

        <input type="hidden" name="producto_id" value="{{ $producto->id }}">
        <input type="hidden" name="precio_unitario" value="{{ $producto->precio }}">

        <button type="submit" class="cursor-pointer rounded-lg border-0 bg-cafe-650 px-6 py-2.5 text-base font-bold text-white shadow-[0_4px_0_#6b3e22] transition-colors duration-300 hover:bg-[#6c3f20]">Realizar Pedido</button>
    </form>

    @push('scripts')
        <script>
            const precio = {{ $producto->precio }};
            document.getElementById('cantidad').addEventListener('input', function () {
                const cantidad = parseInt(this.value) || 0;
                document.getElementById('total').value = (cantidad * precio).toFixed(2);
            });
        </script>
    @endpush
</x-Layout>
