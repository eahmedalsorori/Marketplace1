<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-red-600 dark:text-red-400 leading-tight">
            {{ __('لوحة التحكم العامة للإدارة (Admin)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">
                <h3 class="text-lg font-bold text-red-600 mb-4">نظام المراقبة والتحكم بالمنصة 🛡️</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
                        <span class="text-xs text-gray-500 block">إجمالي التجار</span>
                        <span class="text-xl font-bold">0</span>
                    </div>
                    <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
                        <span class="text-xs text-gray-500 block">إجمالي العملاء</span>
                        <span class="text-xl font-bold">0</span>
                    </div>
                    <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
                        <span class="text-xs text-gray-500 block">متاجر بانتظار الموافقة</span>
                        <span class="text-xl font-bold text-yellow-500">0</span>
                    </div>
                    <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
                        <span class="text-xs text-gray-500 block">أرباح المنصة وعمولات النظام</span>
                        <span class="text-xl font-bold text-green-600">0.00 $</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

