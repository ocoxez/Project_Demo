<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Редактировать заказ #{{ $order->id }}</title>
</head>
<body class="bg-gray-100 dark:bg-gray-900">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg w-full max-w-md">
            <h1 class="text-2xl font-bold mb-6 text-center text-gray-800 dark:text-gray-200">Редактирование заказа #{{$order->id}}</h1>
            <form action="{{ route('orders.update', $order->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('put')
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Дата</label>
                    <input type="date" name="date" id="date" value="{{ $order->date }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                </div>
                <div>
                    <label for="time" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Время</label>
                    <input type="time" name="time" id="time" value="{{ $order->time }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                </div>
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Тип</label>
                    <input placeholder="Например, Ремонт" name="type" id="type" value="{{ $order->type }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                </div>
                <div>
                    <label for="payment" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Система оплаты</label>
                    <input placeholder="Например, Онлайн" name="payment" id="payment" value="{{ $order->payment }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                </div>
                <div>
                    <label for="adress" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Адрес</label>
                    <input placeholder="Введите ваш адрес" name="adress" id="adress" value="{{ $order->adress }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                </div>
                <div class="flex items-center justify-between">
                    <a href="{{ route('orders.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Назад</a>
                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                        Обновить
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
