@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto bg-white rounded-[30px] shadow-2xl p-12">

    <h2 class="text-5xl font-semibold mb-12">
        Новая заявка
    </h2>

    <form class="space-y-8">

        <input
            type="text"
            placeholder="ФИО"
            class="w-full border border-gray-300 rounded-2xl px-6 py-5 text-lg"
        >

        <input
            type="text"
            placeholder="Тип устройства"
            class="w-full border border-gray-300 rounded-2xl px-6 py-5 text-lg"
        >

        <input
            type="text"
            placeholder="Серийный номер"
            class="w-full border border-gray-300 rounded-2xl px-6 py-5 text-lg"
        >

        <textarea
            rows="5"
            placeholder="Описание неисправности"
            class="w-full border border-gray-300 rounded-2xl px-6 py-5 text-lg"
        ></textarea>

        <button
            class="bg-green-400 px-10 py-5 rounded-2xl text-2xl"
        >
            Оставить заявку
        </button>

    </form>

</div>

@endsection
