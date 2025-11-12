<div>
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
            @if($book->image)
                <img src="{{ asset('storage/' . $book->image) }}" 
                    alt="{{ $book->title }}" 
                    class="w-full h-full object-cover">
            @else
                <span class="text-gray-500">Book Cover</span>
            @endif
        </div>
        <div class="p-4">
            <h3 class="text-lg font-semibold">{{ $book->title }}</h3>
            <p class="text-sm text-gray-600 mb-2">by {{ $book->author }}</p>
            <p class="text-sm text-gray-600 mb-2">{{ $book->category->name ?? 'Uncategorized' }}</p>
            <p class="text-xl font-bold text-gray-900">${{ number_format($book->price, 2) }}</p>
            <p class="text-sm text-gray-500">In Stock: {{ $book->stock }}</p>
            
            <!-- Add to Cart Form -->
            <form action="{{ route('cart.store') }}" method="POST" class="mt-4">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">
                @if($book->stock == 0)
                    <x-primary-button class="w-full justify-center" disabled>
                        Out of Stock
                    </x-primary-button>
                @else
                    <x-primary-button class="w-full justify-center">
                        Add to Cart
                    </x-primary-button>
                @endif
            </form>
        </div>
    </div>
</div>