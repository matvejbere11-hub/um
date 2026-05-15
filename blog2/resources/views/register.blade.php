{{-- resources/views/register.blade.php --}}

@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto bg-white rounded-[30px] shadow-2xl p-12 mt-10">

    <h2 class="text-5xl text-center font-semibold mb-16">
        Регистрация
    </h2>

    <form method="POST" action="/register">

        @csrf

        <div class="mb-8">

            <label class="block text-xl mb-3">
                Имя
            </label>

            <input
                type="text"
                name="name"
                placeholder="Введите имя"
                class="w-full border border-gray-300 rounded-2xl px-6 py-5 text-lg"
            >

        </div>

        <div class="mb-8">

            <label class="block text-xl mb-3">
                Email
            </label>

            <input
                type="email"
                name="email"
                placeholder="Введите Email"
                class="w-full border border-gray-300 rounded-2xl px-6 py-5 text-lg"
            >

        </div>

        <div class="mb-10">

            <label class="block text-xl mb-3">
                Пароль
            </label>

            <input
                type="password"
                name="password"
                placeholder="Введите пароль"
                class="w-full border border-gray-300 rounded-2xl px-6 py-5 text-lg"
            >

        </div>

        <button
            class="w-full bg-green-400 hover:bg-green-500 duration-300 text-black text-3xl py-5 rounded-2xl shadow-lg"
        >
            Зарегистрироваться
        </button>

    </form>

    <div class="text-center mt-8 text-lg">

        Уже есть аккаунт?

        <a href="/login" class="text-indigo-700 font-semibold">
            Войти
        </a>

    </div>

</div>

@endsection