<x-Layout>
    <section>
        <h2 class="titulo-productos mt-[30px] text-center font-serif text-[40px] font-bold text-cafe-700 max-992:text-[32px] max-480:text-[26px]">Nuevos productos</h2>
        <div class="productos box-border flex w-full flex-wrap justify-center gap-5 bg-cafe-100 py-2.5 max-480:flex-col max-480:gap-4 max-480:px-4 max-480:py-2.5">
            <div class="producto rounded-[10px] bg-white p-5 text-center w-[250px] shadow-[0_4px_8px_rgba(0,0,0,0.2)] max-768:h-auto max-768:w-[45%] max-480:w-full max-480:p-4">
                <img src="{{ asset('images/tortadeleche.jpg') }}" alt="Torta de leche asada" class="h-[250px] w-full rounded-[10px] max-768:h-[200px] max-480:h-[180px]" width="250" height="250" loading="lazy" decoding="async">
                <h3 class="titulo_tarjeta my-2.5 text-[18px] text-cafe-800 max-480:text-[16px]">Torta de leche asada</h3>
                <p class="precio my-2.5 text-[18px] font-bold text-cafe-800 max-480:text-[16px]">$24000</p>
            </div>

            <div class="producto rounded-[10px] bg-white p-5 text-center w-[250px] shadow-[0_4px_8px_rgba(0,0,0,0.2)] max-768:h-auto max-768:w-[45%] max-480:w-full max-480:p-4">
                <img src="{{ asset('images/dulcealfajor.jpg') }}" alt="Dulce de Alfajor" class="h-[250px] w-full rounded-[10px] max-768:h-[200px] max-480:h-[180px]" width="250" height="250" loading="lazy" decoding="async">
                <h3 class="titulo_tarjeta my-2.5 text-[18px] text-cafe-800 max-480:text-[16px]">Dulce de Alfajor</h3>
                <p class="precio my-2.5 text-[18px] font-bold text-cafe-800 max-480:text-[16px]">$5500</p>
            </div>

            <div class="producto rounded-[10px] bg-white p-5 text-center w-[250px] shadow-[0_4px_8px_rgba(0,0,0,0.2)] max-768:h-auto max-768:w-[45%] max-480:w-full max-480:p-4">
                <img src="{{ asset('images/roll.jpg') }}" alt="Roll de Canela" class="h-[250px] w-full rounded-[10px] max-768:h-[200px] max-480:h-[180px]" width="250" height="250" loading="lazy" decoding="async">
                <h3 class="titulo_tarjeta my-2.5 text-[18px] text-cafe-800 max-480:text-[16px]">Roll de Canela</h3>
                <p class="precio my-2.5 text-[18px] font-bold text-cafe-800 max-480:text-[16px]">$4000</p>
            </div>
        </div>
    </section>

    <h2 class="titulo-categorias mt-[30px] text-center font-serif text-[40px] font-bold text-cafe-700 max-992:text-[32px] max-576:mt-5 max-576:text-[26px]">Nuestras Categorias!</h2>
    <div class="opciones mb-[50px] flex justify-center">
        <select name="menu" id="categoriaSelect" aria-label="Selecciona una categoría" class="appearance-none [-webkit-appearance:none] [-moz-appearance:none] min-w-[200px] cursor-pointer rounded-[5px] border-2 border-cafe-600 bg-cafe-100 bg-[url('data:image/svg+xml,%3Csvg viewBox=%270 0 140 140%27 xmlns=%27http://www.w3.org/2000/svg%27%3E%3Cpolyline points=%2730,50 70,90 110,50%27 fill=%27none%27 stroke=%27%236b3e26%27 stroke-width=%2715%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27/%3E%3C/svg%3E')] bg-[length:12px] bg-no-repeat bg-[right_15px_center] p-2.5 px-[15px] font-serif text-[16px] text-cafe-800 focus:border-cafe-700 focus:bg-[#f2d7b6] focus:outline-none max-992:mb-10 max-992:min-w-[150px] max-992:p-2 max-992:px-3 max-992:text-[14px] max-576:mb-[30px] max-576:min-w-0 max-576:w-full max-576:p-2.5 max-576:text-[14px]">
            <option value="panaderia">Panadería</option>
            <option value="reposteria">Repostería</option>
        </select>
    </div>

    <div id="productosContainer" class="flex flex-wrap justify-center gap-5 max-576:gap-4">
        @include('partials.productos', ['productos' => $productosPanaderia])
    </div>

    @push('scripts')
        <script>
            const cache = new Map();
            document.getElementById('categoriaSelect').addEventListener('change', function () {
                const categoria = this.value;
                const container = document.getElementById('productosContainer');
                if (cache.has(categoria)) {
                    container.innerHTML = cache.get(categoria);
                    return;
                }
                fetch(`/productos/categoria/${categoria}`)
                    .then(response => response.text())
                    .then(html => {
                        cache.set(categoria, html);
                        container.innerHTML = html;
                    })
                    .catch(error => console.error('Error cargando productos:', error));
            });
        </script>
    @endpush
</x-Layout>
