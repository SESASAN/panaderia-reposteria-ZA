<header>
    <nav class="flex h-24 items-center justify-between bg-[#d6c0a0] px-4 text-[18px] max-768:h-auto max-768:flex-col max-768:gap-2.5 max-768:px-4 max-768:py-2.5">
        <a href="/dashboard">
            <div class="logo flex items-center">
                <img src="{{ asset('images/logoconnegro.png') }}" alt="Logo" width="120" height="120" class="w-[120px]" fetchpriority="high" decoding="async">
            </div>
        </a>

        <ul class="nav-links m-0 flex w-auto grow list-none items-center justify-center gap-2 p-0 max-768:w-full max-768:flex-col max-768:items-stretch max-768:justify-center max-768:gap-3">
            <li class="list-none">
                <a href="{{ route('reposteria') }}" class="block px-10 py-0 text-black no-underline border-x border-black mx-5 max-768:m-0 max-768:border-0 max-768:border-b max-768:border-black max-768:p-2.5 hover:text-gray-500">Repostería</a>
            </li>
            <li class="list-none">
                <a href="{{ route('panaderia') }}" class="block px-10 py-0 text-black no-underline border-x border-black mx-5 max-768:m-0 max-768:border-0 max-768:border-b max-768:border-black max-768:p-2.5 hover:text-gray-500">Panadería</a>
            </li>
        </ul>

        @auth
            <div class="user-info ml-auto flex items-center max-768:mt-2.5 max-768:w-full max-768:justify-center">
                <p>{{ Auth::user()->nombre }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button ml-2.5 inline-block cursor-pointer rounded-md border-none bg-cafe-650 px-5 py-2.5 font-bold text-white shadow-[inset_0_-2px_0_rgba(0,0,0,0.2)] transition-all duration-300 hover:bg-cafe-700 max-768:w-full max-768:text-center">Cerrar sesión</button>
                </form>
            </div>
        @endauth
    </nav>
</header>
