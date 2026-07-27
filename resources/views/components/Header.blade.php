<header>
    <nav class="box-border flex h-[95px] items-center justify-between bg-[#d6c0a0] py-1 px-2.5 max-768:h-auto max-768:flex-col max-768:gap-2.5 max-768:px-4 max-768:py-2.5">
        <a href="/">
            <div class="logo flex items-center">
                <img src="{{ asset('images/logoconnegro.png') }}" alt="Zhandra Araujo Panadería Repostería" width="130" height="130" class="w-[130px]" fetchpriority="high" decoding="async">
            </div>
        </a>

        <ul class="nav-links m-0 flex w-full list-none items-center justify-center p-0 max-768:w-full max-768:flex-col max-768:items-stretch max-768:justify-center max-768:gap-3">
            <li class="dropdown group relative">
                <a href="#" class="dropbtn block py-2.5 text-center font-serif text-[25px] text-cafe-700 no-underline px-[15px] max-768:border-b max-768:border-black max-768:m-0 max-768:p-3 max-768:text-center max-768:border-t-0 max-768:border-x-0">Empleados</a>
                <div class="dropdown-content absolute z-10 hidden w-[250px] rounded-[5px] bg-[#b7a284] p-[15px] shadow-[0_4px_8px_rgba(0,0,0,0.3)] group-hover:block max-768:static max-768:w-full max-768:shadow-none max-768:mt-2.5">
                    <form action="{{ route('login') }}" method="POST" class="flex flex-col">
                        @csrf
                        <label for="username" class="mb-1 block font-bold text-cafe-900">Usuario:</label>
                        <input type="text" id="username" name="username" placeholder="Usuario" required class="mb-2.5 box-border w-full rounded-[5px] border-2 border-cafe-600 bg-cafe-100 p-2.5 text-cafe-800">
                        <label for="password" class="mb-1 block font-bold text-cafe-900">Contraseña:</label>
                        <input type="password" id="password" name="password" placeholder="Contraseña" required class="mb-2.5 box-border w-full rounded-[5px] border-2 border-cafe-600 bg-cafe-100 p-2.5 text-cafe-800">
                        <button type="submit" class="cursor-pointer rounded-[5px] border-none bg-cafe-600 p-2.5 font-bold text-white">Ingresar</button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    <div class="banner mx-auto mt-5 box-border flex w-full max-w-[1200px] flex-wrap items-center justify-center gap-5 px-10">
        <img src="{{ asset('images/banner3.png') }}" alt="Banner" class="banner-img aspect-[4/3] w-[30%] max-w-[400px] rounded-[20px] object-cover max-768:w-[90%] max-768:max-w-full" width="400" height="300" fetchpriority="high" decoding="async">
        <img src="{{ asset('images/logomama.png') }}" alt="Banner" class="banner-img aspect-[4/3] w-[30%] max-w-[400px] rounded-[20px] object-cover max-768:w-[90%] max-768:max-w-full" width="400" height="300" loading="lazy" decoding="async">
        <img src="{{ asset('images/bagge-roll.png') }}" alt="Banner" class="banner-img aspect-[4/3] w-[30%] max-w-[400px] rounded-[20px] object-cover max-768:w-[90%] max-768:max-w-full" width="400" height="300" loading="lazy" decoding="async">
    </div>
</header>
