<div class="mt-2">
    @if ($this->quantity === 0)
        <button
            wire:click="add"
            class="rounded-md bg-red-600 px-4 py-2 text-white hover:bg-red-700 transition"
        >
            Add to cart
        </button>
    @else
        <div class="flex items-center gap-3">
            <button
                wire:click="remove"
                class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-300 hover:bg-gray-100 px-1"
            >
                −
            </button>

            <span class="font-medium">
                {{ $this->quantity }}
            </span>

            <button
                wire:click="add"
                class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-300 hover:bg-gray-100 px-1 {{ !$this->canIncrement() ? 'disabled:opacity-25' : '' }}"
                @disabled(!$this->canIncrement())
            >
                +
            </button>

            <span class="ml-2 text-sm text-green-600">
                In the cart
            </span>
        </div>
    @endif
</div>
