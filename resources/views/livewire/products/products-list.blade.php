<div class="space-y-6">
    <div>
        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Search products..."
            class="w-full max-w-sm rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"
        >
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($products as $product)

                <div class="rounded-lg bg-gray-200 p-4 shadow dark:bg-zinc-900">
                    <a href="{{ route('products.show', $product->slug) }}">
                    @if ($product->image)
                        <img
                            src="{{ asset($product->image) }}"
                            alt="{{ $product->name }}"
                            class="mb-4 h-product-list rounded object-cover"
                        >
                    @endif

                    <h3 class="text-lg font-semibold text-black dark:text-white">
                        {{ $product->name }}
                    </h3>
                    </a>

                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        ${{ number_format($product->price, 2) }}
                    </p>

                    <p class="mt-2 text-xs text-gray-500">
                        Stock: {{ $product->stock }}
                    </p>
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

        @empty
            <p class="text-gray-500">No products found.</p>
        @endforelse
    </div>

    <div>
        {{ $products->links() }}
    </div>
</div>
