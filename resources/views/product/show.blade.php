<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <div x-data="{ active: 0 }" class="relative">

                @if($product->images->count())

                    <div class="relative overflow-hidden rounded-lg shadow-md h-[400px]">
                        @foreach($product->images as $index => $image)
                            <img 
                                x-show="active === {{ $index }}"
                                src="{{ asset('images/product/' . $image->image) }}"
                                alt="{{ $product->name }}"
                                class="absolute inset-0 w-full h-full object-cover transition-all duration-500"
                                style="display: none;"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0 transform scale-95"
                                x-transition:enter-end="opacity-100 transform scale-100"
                                x-transition:leave="transition ease-in duration-500"
                                x-transition:leave-start="opacity-100 transform scale-100"
                                x-transition:leave-end="opacity-0 transform scale-95"
                            >
                        @endforeach
                    </div>

  
                    <button 
                        @click="active = active === 0 ? {{ $product->images->count() - 1 }} : active - 1"
                        class="absolute left-2 top-1/2 -translate-y-1/2 bg-white px-3 py-2 rounded-full shadow"
                    >
                        ‹
                    </button>


                    <button 
                        @click="active = active === {{ $product->images->count() - 1 }} ? 0 : active + 1"
                        class="absolute right-2 top-1/2 -translate-y-1/2 bg-white px-3 py-2 rounded-full shadow"
                    >
                        ›
                    </button>


                    <div class="flex justify-center mt-4 space-x-2">
                        @foreach($product->images as $index => $image)
                            <button 
                                @click="active = {{ $index }}"
                                :class="active === {{ $index }} ? 'bg-indigo-600' : 'bg-gray-300'"
                                class="w-3 h-3 rounded-full"
                            ></button>
                        @endforeach
                    </div>
                @else
                    <img 
                        src="{{ asset('images/product/' . $product->image) }}" 
                        alt="{{ $product->name }}" 
                        class="w-full rounded-lg shadow-md object-cover"
                    >
                @endif

            </div>

            <div class="flex flex-col justify-between">
                <div>
                    <h1 class="text-4xl font-extrabold text-gray-900 mb-4">{{ $product->name }}</h1>
                    <h2 class="text-2xl text-indigo-600 font-semibold mb-6">
                        &pound;{{ number_format($product->price, 2) }}
                    </h2>
                    <div class="prose max-w-none text-gray-700">
                        {!! $product->description !!}
                    </div>
                </div>

                <div class="mt-6">
                    <button class="px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg shadow hover:bg-indigo-700 transition">
                        Add to Cart
                    </button>
                </div>
            </div>

        </div>
        <div class="mt-12 p-6 bg-gray-50 rounded-lg shadow-md max-w-3xl mx-auto">
            <h3 class="text-xl font-bold mb-4">Enquire About This Product</h3>

            <form action="{{ route('product.enquiry', $product) }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block font-medium mb-1">Your Name</label>
                    <input type="text" name="name" id="name" required class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label for="email" class="block font-medium mb-1">Email</label>
                    <input type="email" name="email" id="email" required class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label for="message" class="block font-medium mb-1">Message</label>
                    <textarea name="message" id="message" rows="5" required class="w-full border rounded px-3 py-2"></textarea>
                </div>

                <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg shadow hover:bg-indigo-700 transition">
                    Send Enquiry
                </button>
            </form>
        </div>

    </div>


    <script src="//unpkg.com/alpinejs" defer></script>
</x-layout>