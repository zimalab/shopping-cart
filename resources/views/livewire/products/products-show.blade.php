<div class="max-w-6xl mx-auto px-4 py-4 bg-gray-100">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <div class="bg-white rounded-lg shadow p-4">
            @if($product->image)
                <img
                    src="{{ asset($product->image) }}"
                    alt="{{ $product->name }}"
                    class="w-full h-96 object-contain"
                >
            @else
                <div class="h-96 flex items-center justify-center text-gray-400">
                    No image
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <h1 class="text-3xl font-semibold text-gray-900">
                {{ $product->name }}
            </h1>


            <div class="text-2xl font-bold text-red-600">
                ${{ number_format($product->price, 2) }}
            </div>

            @if($product->stock > 0)
                <span class="inline-flex items-center py-1 rounded-full text-sm
                    text-green-600">
                    In stock: {{ $product->stock }}
                </span>
            @else
                <span class="inline-flex items-center py-1 rounded-full text-sm
                    bg-red-100 text-red-600">
                    Out of stock
                </span>
            @endif

            <div class="prose max-w-none text-gray-700">
                {{ $product->description ?? 'No description provided.' }}
            </div>

            @auth
                <livewire:cart.add-to-cart
                    :product="$product"
                    :key="$product->id"
                />
            @else
                <div class="mt-2">
                    <a href="{{ route('login') }}"
                       class="rounded-md bg-red-600 px-4 py-2 text-white hover:bg-red-700 transition">
                        Login to add
                    </a>
                </div>
            @endauth
        </div>
    </div>
</div>
