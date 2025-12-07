<!DOCTYPE html>
<html lang="ru">
@include('head')

<body class="bg-gray-50 font-sans text-gray-900 min-h-screen flex flex-col">

@include('header')

<main class="container mx-auto max-w-7xl px-4 py-8 flex-grow">
    @yield('content')
</main>

@include('footer')

</body>
</html>
