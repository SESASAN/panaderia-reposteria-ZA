@foreach ($productos as $producto)
    <div class="producto rounded-[10px] bg-white p-5 text-center w-[250px] shadow-[0_4px_8px_rgba(0,0,0,0.2)] max-768:h-auto max-768:w-[45%] max-480:w-full max-480:p-4">
        <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" class="h-[250px] w-full rounded-[10px] max-768:h-[200px] max-480:h-[180px]" width="250" height="250" loading="lazy" decoding="async">
        <h3 class="titulo_tarjeta my-2.5 text-[18px] text-cafe-800 max-480:text-[16px]">{{ $producto->nombre }}</h3>
        <p class="precio my-2.5 text-[18px] font-bold text-cafe-800 max-480:text-[16px]">${{ number_format($producto->precio, 0, ',', '.') }}</p>
        <a href="{{ route('reposteria.show', $producto) }}" class="btn inline-block cursor-pointer rounded-[5px] border-0 bg-cafe-600 p-2.5 text-white no-underline max-576:w-full max-576:p-3 max-576:text-[16px]">Comprar Ahora</a>
    </div>
@endforeach
