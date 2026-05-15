<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Сервисный центр</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<nav class="bg-[#2D2D2D] text-white px-8 py-5 flex justify-between items-center shadow-lg">

    <h1 class="text-2xl font-bold">
        Сервисный центр
    </h1>

    <div class="flex gap-8 text-lg">

        <a href="/" class="hover:text-green-400 duration-300">
            Главная
        </a>

        <a href="/orders" class="hover:text-green-400 duration-300">
            Заявки
        </a>

        <a href="/login" class="hover:text-green-400 duration-300">
            Вход
        </a>

    </div>

</nav>

<div class="p-10">
    @yield('content')
</div>

</body>
</html>
