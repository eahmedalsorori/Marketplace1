<div> <x-app-layout>
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-orange-600 dark:text-orange-400 leading-tight">
                {{ __('مركز إدارة التاجر') }}
            </h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                @if($shop)
                    <div class="bg-emerald-50 dark:bg-emerald-950 border-r-4 border-emerald-500 p-6 rounded-lg mb-6 shadow-sm">
                        <h3 class="text-lg font-bold text-emerald-700 dark:text-emerald-300">🏪 متجرك النشط حالياً: {{ $shop->name }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">📍 موقع المتجر: <span class="font-semibold">{{ $shop->location }}</span></p>
                    </div>
                @endif

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-2">مرحباً بك في لوحة تحكم متجرك الذكي</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">هنا يمكنك إدارة منتجاتك ومبيعاتك من مكان واحد.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        </div>

                    <div class="mt-8">
                        @livewire('trader.add-product') </div>
                </div>

            </div>
        </div>
    </x-app-layout>

</div>
    