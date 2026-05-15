@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto bg-white rounded-[30px] shadow-2xl p-12 mt-10">

    <h2 class="text-5xl text-center font-semibold mb-16">
        Вход в личный кабинет
    </h2>

    <form>

        <div class="mb-10">

            <label class="block text-xl mb-3">
                Телефон или Email
            </label>

            <input
                type="text"
                placeholder="Введите Email"
                class="w-full border border-gray-300 rounded-2xl px-6 py-5 text-lg"
            >

        </div>

        <div class="mb-14">

            <label class="block text-xl mb-3">
                Пароль
            </label>

            <input
                type="password"
                placeholder="Введите пароль"
                class="w-full border border-gray-300 rounded-2xl px-6 py-5 text-lg"
            >

        </div>

        <button
            class="w-full bg-indigo-700 text-white text-3xl py-5 rounded-2xl"
        >
            Войти
        </button>

    </form>

</div>

@endsection
