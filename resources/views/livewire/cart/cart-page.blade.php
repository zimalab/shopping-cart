<div class="max-w-5xl mx-auto px-4 py-4 bg-white">
    <h1 class="text-2xl font-semibold mb-6">Shopping Cart</h1>

    @if ($items->isEmpty())
        <div class="text-gray-500">
            Your cart is empty.
        </div>
    @else
        <div>
            @foreach ($items as $item)
                <livewire:cart.cart-item-row
                    :item="$item"
                    :key="$item->id"
                />
            @endforeach
        </div>

        <div class="mt-4 flex justify-end">
            <div class="text-xl font-semibold">
                Total: ${{ number_format($total, 2) }}
            </div>
        </div>

        <div class="mt-4 flex justify-center">
            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf
                <button
                    type="submit"
                    class="flex h-8 w-full items-center justify-center rounded-full border border-gray-300 hover:bg-gray-100 px-1"
                >
                    Confirm order
                </button>
            </form>
        </div>
    @endif
</div>
