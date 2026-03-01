<x-layout>
    <div class="max-w-3xl mx-auto px-4 py-16">

        <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100">

            <div class="mb-6 text-center">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Enquiry Sent Successfully
                </h1>
                <p class="text-gray-600">
                    Here is a preview of your enquiry message.
                </p>
            </div>

            <div class="space-y-6">

                <div>
                    <span class="text-sm font-semibold text-gray-500 uppercase">Product</span>
                    <p class="text-lg font-medium text-indigo-600 mt-1">
                        {{ $product->name }}
                    </p>
                </div>

                <div>
                    <span class="text-sm font-semibold text-gray-500 uppercase">From</span>
                    <p class="text-lg text-gray-800 mt-1">
                        {{ $data['name'] }}
                    </p>
                </div>

                <div>
                    <span class="text-sm font-semibold text-gray-500 uppercase">Email</span>
                    <p class="text-lg text-gray-800 mt-1">
                        {{ $data['email'] }}
                    </p>
                </div>

                <div>
                    <span class="text-sm font-semibold text-gray-500 uppercase">Message</span>
                    <div class="mt-2 p-4 bg-gray-50 rounded-lg border text-gray-700 whitespace-pre-line">
                        {{ $data['message'] }}
                    </div>
                </div>

            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('product.show', $product) }}"
                   class="inline-block px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg shadow hover:bg-indigo-700 transition">
                    Back to Product
                </a>
            </div>

        </div>

    </div>
</x-layout>