<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Book Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex justify-end mb-4">
                        <a href="{{ route('admin.books.create') }}">
                            <x-primary-button>
                                {{ __('Add New Book') }}
                            </x-primary-button>
                        </a>
                    </div>

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="py-2 px-4 border-b text-left">Title</th>
                                    <th class="py-2 px-4 border-b text-left">Author</th>
                                    <th class="py-2 px-4 border-b text-left">Category</th>
                                    <th class="py-2 px-4 border-b text-left">Price</th>
                                    <th class="py-2 px-4 border-b text-left">Stock</th>
                                    <th class="py-2 px-4 border-b text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($books as $book)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-2 px-4 border-b">{{ $book->title }}</td>
                                        <td class="py-2 px-4 border-b">{{ $book->author }}</td>
                                        <td class="py-2 px-4 border-b">{{ $book->category->name ?? 'Uncategorized' }}</td>
                                        <td class="py-2 px-4 border-b">${{ number_format($book->price, 2) }}</td>
                                        <td class="py-2 px-4 border-b">{{ $book->stock }}</td>
                                        <td class="py-2 px-4 border-b">
                                            <a href="{{ route('admin.books.edit', $book->id) }}" 
                                               class="text-indigo-600 hover:text-indigo-900 mr-2">Edit</a>

                                            <form action="{{ route('admin.books.destroy', $book->id) }}" 
                                                  method="POST" 
                                                  class="inline-block" 
                                                  onsubmit="return confirm('Are you sure you want to delete this book?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-4 px-4 border-b text-center">No books found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $books->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>