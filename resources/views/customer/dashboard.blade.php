<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('لوحة تحكم العميل') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">
                <h3 class="text-lg font-bold mb-4">أهلاً بك يا {{ Auth::user()->name }} في حسابك الشخصي 👋</h3>
                <p class="text-gray-600 dark:text-gray-400">هنا يمكنك إدارة طلبات الشراء الخاصة بك، تتبع الشحنات، وتعديل بياناتك.</p>
                
                <div class="mt-6 p-4 bg-gray-100 dark:bg-gray-700 rounded-lg text-center text-sm text-gray-500">
                    ليس لديك أي طلبات شراء حالياً.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
