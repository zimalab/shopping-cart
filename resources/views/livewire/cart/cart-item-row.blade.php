<div class="flex items-center justify-between border rounded-lg p-4 mb-2">
    <div class="w-250">
        <div class="font-medium">
            {{ $item->getBuyable()->getName() }}
        </div>
        <div class="text-sm text-gray-500">
            ${{ number_format($item->price, 2) }} each
        </div>
    </div>

    <div class="flex items-center gap-2">
        <button
            wire:click="decrement"
            class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-300 hover:bg-gray-100 px-1"
        >
            −
        </button>

        <span class="w-8 text-center">
            {{ $item->quantity }}
        </span>

        <button
            wire:click="increment"
            class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-300 hover:bg-gray-100 px-1 {{ !$this->canIncrement() ? 'disabled:opacity-25' : '' }}"
            @disabled(!$this->canIncrement())
        >
            +
        </button>
    </div>

    <div class="flex items-center justify-end gap-4 w-48">
        <div class="font-medium">
            ${{ number_format($item->total, 2) }}
        </div>

        <button
            wire:click="remove"
            class="text-red-500 hover:text-red-700"
            title="Remove"
        >
            ✕
        </button>
    </div>
</div>
