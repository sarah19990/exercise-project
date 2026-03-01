<x-layout>
    <x-slot:title>{{ $page->title }}</x-slot>

    <section class="py-16 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6">
                    {{ $page->title }}
                </h1>
                <div class="text-lg text-gray-600 leading-relaxed">
                    {!! $page->content !!}
                </div>
            </div>
        </div>
    </section>

    @isset($products)
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="flex flex-col sm:flex-row justify-between items-end sm:items-center gap-4 mb-10">
                    <h2 class="text-3xl font-bold text-gray-900 mb-0">
                        Featured Products
                    </h2>
                    <span class="px-4 py-1 bg-white border border-gray-200 rounded-full text-sm font-medium text-gray-500 shadow-sm">
                        {{ count($products) }} Available
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach($products as $product)
                        <div class="flex">
                            <x-product-grid-item :product="$product" />
                        </div>
                    @endforeach
                </div>

            </div>
        </section>
    @endisset
</x-layout>