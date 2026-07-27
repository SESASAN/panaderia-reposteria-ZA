<x-Empleado>
    <div class="form-wrapper mx-auto my-[3rem] w-[90%] max-w-[800px] rounded-[12px] bg-cafe-500 p-[3rem] text-cafe-900 shadow-[0_6px_16px_rgba(0,0,0,0.3)] max-768:my-8 max-768:mx-4 max-768:p-8 max-480:my-6 max-480:mx-auto max-480:p-4 max-480:px-4 max-480:py-6">
        <h1 class="m-0 mb-2 text-center text-[2rem] max-480:text-[1.4rem]">Editar Producto</h1>
        <h2 class="m-0 mb-8 text-center text-[1.3rem] max-480:mb-4 max-480:text-[1rem]">Repostería</h2>

        @if ($errors->any())
            <div class="error-box mb-4 rounded-md border border-red-400 bg-red-50 p-4 text-red-700">
                <h2>Errores:</h2>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="Form rounded-[12px] bg-cafe-300 p-6">
            <form action="{{ route('reposteria.update', $producto) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $producto->nombre) }}" placeholder="Ingrese el nombre del producto" required>
                @error('nombre')<p class="mensaje-error -mt-2 mb-4 text-[0.875rem] text-red-700">{{ $message }}</p>@enderror

                <label for="slug">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $producto->slug) }}" placeholder="Ingrese el slug del producto">
                @error('slug')<p class="mensaje-error -mt-2 mb-4 text-[0.875rem] text-red-700">{{ $message }}</p>@enderror

                <label for="descripcion">Descripción</label>
                <textarea name="descripcion" id="descripcion" rows="4" placeholder="Ingrese una descripción del producto" required>{{ old('descripcion', $producto->descripcion) }}</textarea>
                @error('descripcion')<p class="mensaje-error -mt-2 mb-4 text-[0.875rem] text-red-700">{{ $message }}</p>@enderror

                <label for="precio">Precio</label>
                <input type="number" name="precio" id="precio" value="{{ old('precio', $producto->precio) }}" placeholder="Ingrese el precio del producto" required>
                @error('precio')<p class="mensaje-error -mt-2 mb-4 text-[0.875rem] text-red-700">{{ $message }}</p>@enderror

                <label for="imagen">Imagen</label>
                <input type="file" name="imagen" id="imagen" accept="image/*">
                @if ($producto->imagen)
                    <img src="{{ asset($producto->imagen) }}" alt="Imagen actual del producto" width="128" height="128" loading="lazy" decoding="async" class="mb-4 h-32 w-32 rounded-lg object-cover">
                @endif
                @error('imagen')<p class="mensaje-error -mt-2 mb-4 text-[0.875rem] text-red-700">{{ $message }}</p>@enderror

                <label for="categoria_id">Categoría</label>
                <select name="categoria_id" id="categoria_id" required>
                    <option value="">Selecciona una categoría</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected(old('categoria_id', $producto->categoria_id) == $categoria->id)>{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
                @error('categoria_id')<p class="mensaje-error -mt-2 mb-4 text-[0.875rem] text-red-700">{{ $message }}</p>@enderror

                <div class="button-container text-center">
                    <button type="submit" class="cursor-pointer rounded-lg border-0 bg-cafe-650 px-6 py-2.5 text-base font-bold text-white shadow-[0_4px_0_#6b3e22] transition-colors duration-300 hover:bg-[#6c3f20]">Editar Producto</button>
                </div>
            </form>
        </div>
    </div>
</x-Empleado>
