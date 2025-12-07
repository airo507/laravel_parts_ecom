<footer class="bg-neutral-100 px-4 py-8 text-gray-700 text-sm">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row gap-4 md:gap-8 justify-between">

        <!-- Блок бренда (без аккордеона) -->
        <div class="mb-4 md:mb-0">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-blue-500 text-xl">⬤</span>
                <span class="font-bold text-gray-800 text-lg">AutoParts</span>
            </div>
            <div>© 2025 AutoParts. Все права защищены.</div>
        </div>

        <!-- Аккордеон секция -->
        <div class="md:mb-0 w-full md:w-auto">
            <button type="button" class="w-full md:w-auto flex justify-between items-center py-2 font-bold text-gray-800 md:cursor-default group md:pointer-events-none"
                    onclick="toggleFooter('buyers')">
                Покупателям
            </button>
            <ul id="footer-buyers" class="mt-2 space-y-1 md:block hidden">
                <li><a href="#" class="hover:text-blue-600">Как заказать</a></li>
                <li><a href="#" class="hover:text-blue-600">Оплата и доставка</a></li>
                <li><a href="#" class="hover:text-blue-600">Возврат</a></li>
            </ul>
        </div>

        <div class="md:mb-0 w-full md:w-auto">
            <button type="button" class="w-full md:w-auto flex justify-between items-center py-2 font-bold text-gray-800 md:cursor-default group md:pointer-events-none" onclick="toggleFooter('contacts')">
                Контакты
            </button>
            <ul id="footer-contacts" class="mt-2 space-y-1 md:block hidden">
                <li>+7 (900) 000-00-00</li>
                <li>support@autoparts.ru</li>
                <li>Пн-Сб: 9:00–20:00</li>
            </ul>
        </div>

        <div class="md:mb-0 w-full md:w-auto">
            <button type="button" class="w-full md:w-auto flex justify-between items-center py-2 font-bold text-gray-800 md:cursor-default group md:pointer-events-none" onclick="toggleFooter('social')">
                Мы в соцсетях
            </button>
            <ul id="footer-social" class="mt-2 space-x-4 flex md:block hidden">
                <li><a href="#" class="hover:text-blue-600 underline">VK</a></li>
                <li><a href="#" class="hover:text-blue-600 underline">TG</a></li>
                <li><a href="#" class="hover:text-blue-600 underline">YT</a></li>
            </ul>
        </div>
    </div>

</footer>
