{{-- resources/views/home.blade.php --}}

@extends('layouts.app')

@section('content')

{{-- HERO SECTION --}}

<div class="bg-white rounded-[35px] shadow-2xl p-16 mb-12">

    <div class="grid grid-cols-2 gap-12 items-center">

        <div>

            <h1 class="text-6xl font-bold leading-tight mb-8">

                Ремонт техники
                быстро и надежно

            </h1>

            <p class="text-2xl text-gray-600 mb-10 leading-relaxed">

                Профессиональный ремонт ноутбуков,
                телефонов, планшетов и компьютеров
                с гарантией качества.

            </p>

            <div class="flex gap-6">

                <a href="/orders/create"
                   class="bg-green-400 hover:bg-green-500 duration-300 px-10 py-5 rounded-2xl text-2xl font-semibold shadow-lg">

                    Оставить заявку

                </a>

                <a href="tel:+79991234567"
                   class="bg-indigo-700 hover:bg-indigo-800 duration-300 text-white px-10 py-5 rounded-2xl text-2xl font-semibold shadow-lg">

                    Позвонить

                </a>

            </div>

        </div>

        <div class="bg-gray-100 rounded-[30px] p-12 shadow-inner">

            <h2 class="text-4xl font-semibold mb-8">

                Бесплатная консультация

            </h2>

            <p class="text-xl text-gray-600 mb-8">

                Наш специалист ответит на все вопросы
                и поможет определить неисправность.

            </p>

            <div class="space-y-5 text-2xl">

                <div class="bg-white rounded-2xl p-5 shadow">
                    📞 +7 (999) 123-45-67
                </div>

                <div class="bg-white rounded-2xl p-5 shadow">
                    🕒 Ежедневно с 8:00 до 21:00
                </div>

                <div class="bg-white rounded-2xl p-5 shadow">
                    📍 Иркутск, ул. Ленина 5
                </div>

            </div>

        </div>

    </div>

</div>

{{-- WHY US --}}

<div class="mb-12">

    <h2 class="text-5xl font-bold text-center mb-14">

        Почему именно мы

    </h2>

    <div class="grid grid-cols-3 gap-10">

        <div class="bg-white rounded-[30px] p-10 shadow-xl">

            <div class="text-6xl mb-6">
                ⚡
            </div>

            <h3 class="text-3xl font-semibold mb-5">
                Быстрый ремонт
            </h3>

            <p class="text-xl text-gray-600 leading-relaxed">

                Выполняем большинство ремонтов
                в течение одного дня.

            </p>

        </div>

        <div class="bg-white rounded-[30px] p-10 shadow-xl">

            <div class="text-6xl mb-6">
                🛡
            </div>

            <h3 class="text-3xl font-semibold mb-5">
                Гарантия качества
            </h3>

            <p class="text-xl text-gray-600 leading-relaxed">

                Предоставляем официальную гарантию
                на все выполненные работы.

            </p>

        </div>

        <div class="bg-white rounded-[30px] p-10 shadow-xl">

            <div class="text-6xl mb-6">
                👨‍🔧
            </div>

            <h3 class="text-3xl font-semibold mb-5">
                Опытные мастера
            </h3>

            <p class="text-xl text-gray-600 leading-relaxed">

                Специалисты с большим опытом
                ремонта цифровой техники.

            </p>

        </div>

    </div>

</div>

{{-- SERVICES --}}

<div class="bg-white rounded-[35px] shadow-2xl p-14 mb-12">

    <h2 class="text-5xl font-bold text-center mb-14">

        Наши услуги

    </h2>

    <div class="grid grid-cols-4 gap-8">

        <div class="bg-gray-100 rounded-3xl p-8 text-center">

            <div class="text-6xl mb-5">
                💻
            </div>

            <h3 class="text-2xl font-semibold">
                Ноутбуки
            </h3>

        </div>

        <div class="bg-gray-100 rounded-3xl p-8 text-center">

            <div class="text-6xl mb-5">
                📱
            </div>

            <h3 class="text-2xl font-semibold">
                Смартфоны
            </h3>

        </div>

        <div class="bg-gray-100 rounded-3xl p-8 text-center">

            <div class="text-6xl mb-5">
                🖥
            </div>

            <h3 class="text-2xl font-semibold">
                Компьютеры
            </h3>

        </div>

        <div class="bg-gray-100 rounded-3xl p-8 text-center">

            <div class="text-6xl mb-5">
                🔧
            </div>

            <h3 class="text-2xl font-semibold">
                Диагностика
            </h3>

        </div>

    </div>

</div>

{{-- FOOTER --}}

<div class="bg-[#2D2D2D] text-white rounded-[35px] p-12">

    <div class="grid grid-cols-3 gap-10">

        <div>

            <h3 class="text-3xl font-semibold mb-6">
                Сервисный центр
            </h3>

            <p class="text-xl text-gray-300 leading-relaxed">

                Качественный ремонт техники
                по доступным ценам.

            </p>

        </div>

        <div>

            <h3 class="text-3xl font-semibold mb-6">
                Контакты
            </h3>

            <div class="space-y-4 text-xl text-gray-300">

                <p>📞 +7 (999) 123-45-67</p>
                <p>📍 Иркутск, ул. Ленина 5</p>
                <p>🕒 9:00 — 21:00</p>

            </div>

        </div>

        <div>

            <h3 class="text-3xl font-semibold mb-6">
                Навигация
            </h3>

            <div class="space-y-4 text-xl">

                <a href="/" class="block hover:text-green-400">
                    Главная
                </a>

                <a href="/orders" class="block hover:text-green-400">
                    Заявки
                </a>

                <a href="/login" class="block hover:text-green-400">
                    Вход
                </a>

            </div>

        </div>

    </div>

</div>

@endsection