@extends('layouts.app')

@section('content')

<div class="bg-white rounded-[30px] shadow-2xl p-10">

    <div class="flex justify-between items-center mb-10">

        <h2 class="text-4xl font-semibold">
            Заявки
        </h2>

        <a
            href="/orders/create"
            class="bg-green-400 px-8 py-4 rounded-2xl text-xl"
        >
            Новая заявка
        </a>

    </div>

    <table class="w-full border border-gray-200">

        <thead class="bg-gray-100 text-lg">

            <tr>

                <th class="border p-5">Номер</th>
                <th class="border p-5">ФИО</th>
                <th class="border p-5">Телефон</th>
                <th class="border p-5">Дата</th>
                <th class="border p-5">Стоимость</th>
                <th class="border p-5">Статус</th>

            </tr>

        </thead>

        <tbody class="text-center text-lg">

            <tr>

                <td class="border p-5">№111</td>
                <td class="border p-5">Иванов И.И.</td>
                <td class="border p-5">+7 999 123-45-67</td>
                <td class="border p-5">20.05.2025</td>
                <td class="border p-5">5000 ₽</td>

                <td class="border p-5">

                    <span class="bg-blue-200 px-5 py-2 rounded-xl">
                        В работе
                    </span>

                </td>

            </tr>

        </tbody>

    </table>

</div>

@endsection
