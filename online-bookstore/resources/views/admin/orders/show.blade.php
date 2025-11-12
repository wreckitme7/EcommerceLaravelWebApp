<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Details') }} #{{ $order->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Order Summary -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <h3 class="text-lg font-semibold mb-2">Customer Information</h3>
                            <p><strong>Name:</strong> {{ $order->user->name }}</p>
                            <p><strong>Email:</strong> {{ $order->user->email }}</p>
                            <p><strong>Order Date:</strong> {{ $order->created_at->format('F d, Y') }}</p>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold mb-2">Shipping Information</h3>
                            <p><strong>Name:</strong> {{ $order->shipping_name }}</p>
                            <p><strong>Address:</strong> {{ $order->shipping_address }}</p>
                            <p><strong>City:</strong> {{ $order->shipping_city }}</p>
                            <p><strong>Phone:</strong> {{ $order->shipping_phone }}</p>
                        </div>
                    </div>

                    <!-- Order Status Update -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h3 class="text-lg font-semibold mb-2">Update Order Status</h3>
                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="flex items-center gap-4">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-black px-4 py-2 rounded-md">
                                Update Status
                            </button>
                        </form>
                    </div>

                    <!-- Order Items -->
                    <h3 class="text-lg font-semibold mb-4">Order Items</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="py-3 px-4 border-b text-left">Book</th>
                                    <th class="py-3 px-4 border-b text-left">Price</th>
                                    <th class="py-3 px-4 border-b text-left">Quantity</th>
                                    <th class="py-3 px-4 border-b text-left">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->books as $book)
                                    <tr class="border-b">
                                        <td class="py-3 px-4">
                                            <div class="font-semibold">{{ $book->title }}</div>
                                            <div class="text-sm text-gray-600">by {{ $book->author }}</div>
                                        </td>
                                        <td class="py-3 px-4">${{ number_format($book->pivot->price, 2) }}</td>
                                        <td class="py-3 px-4">{{ $book->pivot->quantity }}</td>
                                        <td class="py-3 px-4">${{ number_format($book->pivot->price * $book->pivot->quantity, 2) }}</td>
                                    </tr>
                                @endforeach
                                <tr class="font-bold bg-gray-50">
                                    <td colspan="3" class="py-3 px-4 text-right">Total</td>
                                    <td class="py-3 px-4">${{ number_format($order->total_price, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:text-blue-900">
                            ← Back to Orders
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>