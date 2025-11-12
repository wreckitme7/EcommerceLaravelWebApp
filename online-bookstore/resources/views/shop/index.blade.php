<x-guest-layout>
    <!-- Simple Cart Link for now -->
    <div class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="{{ route('shop.index') }}" class="text-lg font-semibold text-gray-900">Our Bookstore</a>
                <a href="{{ route('cart.index') }}" class="text-lg font-semibold text-indigo-600 hover:text-indigo-900">
                    🛒 Cart 
                    @php
                        $cartCount = count(session('cart', []));
                    @endphp
                    @if($cartCount > 0)
                        <span class="bg-indigo-600 text-white rounded-full px-2 py-1 text-xs">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </div>
    <!-- Success/Error Messages -->
    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg text-center">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg text-center">
            {{ session('error') }}
        </div>
    @endif
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold text-center mb-8">Our Bookstore</h1>

        <!-- Book cards using the component -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse ($books as $book)
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                    <!-- Book Cover Image -->
                    <div class="h-48 bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center overflow-hidden">
                        @if($book->image)
                            <img src="{{ asset('storage/' . $book->image) }}" 
                                alt="{{ $book->title }}" 
                                class="w-full h-full object-cover">
                        @else
                            <!-- Beautiful placeholder with book icon -->
                            <div class="text-center text-gray-600">
                                <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                                </svg>
                                <p class="text-sm font-medium">{{ $book->title }}</p>
                                <p class="text-xs mt-1">by {{ $book->author }}</p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="p-4">
                        <h3 class="text-lg font-semibold line-clamp-1">{{ $book->title }}</h3>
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
            @empty
                <p class="col-span-full text-center text-gray-500">No books found.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $books->links() }}
        </div>
    </div>
</x-guest-layout>