<header class="bg-white shadow">
    <div class="container mx-auto max-w-7xl px-4 py-4 flex justify-between items-center">
        <a href="/" class="text-2xl font-bold text-indigo-700">AutoParts</a>

        <nav class="space-x-6 hidden md:flex">
            <a href="/catalog" class="hover:text-indigo-600">Каталог</a>
            <a href="/about" class="hover:text-indigo-600">О компании</a>
            <a href="/contact" class="hover:text-indigo-600">Контакты</a>
        </nav>

        <form class="hidden md:flex items-center border rounded overflow-hidden"
              role="search"
              action="{{ route('main.search') }}"
              method="GET"
        >
            <input type="search" name="q" placeholder="Поиск запчастей" class="px-3 py-1 outline-none" value="{{ request('q') }}"/>
            <button type="submit" class="bg-indigo-600 px-4 py-1 text-white hover:bg-indigo-700">Найти</button>
        </form>

        <!-- Иконки пользователя и корзины (только на md+) -->
        <div class="hidden md:flex space-x-6 items-center">
            <a href="/profile" title="Профиль" class="hover:text-indigo-600">
                <!-- User icon -->
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 20v-2a8 8 0 0116 0v2"/>
                </svg>
            </a>
            <a href="/basket" title="Корзина" class="hover:text-indigo-600 relative">
                <!-- Cart icon -->
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
                </svg>
                <!-- Можно добавить счетчик товаров в корзине: -->

                @if(($cartCount ?? 0) > 0)
                    <span class="absolute top-0 right-0 bg-indigo-600 text-white text-xs rounded-full px-1">
                        {{ $cartCount }}
                    </span>
                @endif

            </a>
        </div>

        <!-- Иконка бургер-меню (мобильная) -->
        <button id="burger-btn" class="md:hidden rounded p-2 focus:outline-none">
            <svg class="w-6 h-6 text-indigo-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <nav id="mobile-nav" class="md:hidden fixed inset-0 bg-white bg-opacity-95 z-50 p-8 flex flex-col gap-6 text-xl font-medium transition hidden">
            <button id="close-btn" class="mb-8 self-end rounded p-2 focus:outline-none">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <form class="w-full mb-6" role="search">
                <div class="flex items-center border rounded overflow-hidden">
                    <input type="search" placeholder="Поиск запчастей" class="flex-1 h-10 px-3 outline-none" />
                    <button type="submit" class="h-10 w-10 flex items-center justify-center bg-indigo-600 text-white hover:bg-indigo-700 transition">
                        <!-- Иконка поиска -->
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                </div>
            </form>


            <a href="/catalog" class="hover:text-indigo-700">Каталог</a>
            <a href="/about" class="hover:text-indigo-700">О компании</a>
            <a href="/contact" class="hover:text-indigo-700">Контакты</a>
            <a href="/profile" class="hover:text-indigo-700">Профиль</a>
            <a href="/basket" class="hover:text-indigo-700">Корзина</a>
        </nav>

    </div>
</header>
