<x-guest-layout>
    <div style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
        <h1 style="font-size: 2rem; font-weight: bold; margin-bottom: 1.5rem; color: #1f2937;">Your Shopping Cart</h1>

        @if (session('success'))
            <div style="margin-bottom: 1rem; padding: 1rem; background: #dcfce7; color: #166534; border-radius: 0.5rem; border: 1px solid #bbf7d0;">
                {{ session('success') }}
            </div>
        @endif

        @if ($cartCount > 0)
            <!-- Desktop Table -->
            <div style="background: white; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-radius: 0.5rem; overflow: hidden; border: 1px solid #e5e7eb; margin-bottom: 2rem;">
                <table style="width: 100%; table-layout: fixed;">
                    <thead style="background: #f9fafb;">
                        <tr>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-weight: 600; color: #374151; width: 40%;">Book Details</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-weight: 600; color: #374151; width: 15%;">Price</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-weight: 600; color: #374151; width: 10%;">Qty</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-weight: 600; color: #374151; width: 15%;">Subtotal</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-weight: 600; color: #374151; width: 20%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cart as $item)
                            <tr style="border-bottom: 1px solid #e5e7eb;">
                                <td style="padding: 1rem 1.5rem; vertical-align: top;">
                                    <div style="word-wrap: break-word;">
                                        <div style="font-weight: 600; color: #111827; font-size: 1.125rem; line-height: 1.25;">{{ $item['title'] }}</div>
                                        <div style="font-size: 0.875rem; color: #4b5563; margin-top: 0.25rem;">by {{ $item['author'] }}</div>
                                    </div>
                                </td>
                                <td style="padding: 1rem 1.5rem; color: #374151; vertical-align: top;">${{ number_format($item['price'], 2) }}</td>
                                <td style="padding: 1rem 1.5rem; color: #374151; vertical-align: top;">{{ $item['quantity'] }}</td>
                                <td style="padding: 1rem 1.5rem; font-weight: 600; color: #111827; vertical-align: top;">${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                <td style="padding: 1rem 1.5rem; vertical-align: top;">
                                    <form action="{{ route('cart.destroy', $item['id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                style="background: #7b1103; color: white; padding: 0.5rem 1rem; border-radius: 0.375rem; font-weight: 500; font-size: 0.875rem; border: none; cursor: pointer; width: 100%; max-width: 120px;"
                                                onmouseover="this.style.backgroundColor='#550d08'" 
                                                onmouseout="this.style.backgroundColor='#7b1103'"
                                                onclick="return confirm('Remove {{ $item['title'] }} from cart?');">
                                            Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot style="background: #f9fafb; border-top: 2px solid #e5e7eb;">
                        <tr>
                            <td colspan="3" style="padding: 1rem 1.5rem; text-align: right; font-weight: bold; color: #374151; font-size: 1.125rem;">Total</td>
                            <td style="padding: 1rem 1.5rem; font-weight: bold; color: #111827; font-size: 1.125rem;">${{ number_format($cartTotal, 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; flex-direction: column; gap: 1rem; align-items: center; margin-top: 2rem;">
                <div style="display: flex; flex-direction: column; gap: 1rem; width: 100%; max-width: 400px;">
                    <a href="{{ route('shop.index') }}" 
                       style="background: #777777; color: white; padding: 0.75rem 2rem; border-radius: 0.5rem; font-weight: 600; text-align: center; text-decoration: none; display: block;"
                       onmouseover="this.style.backgroundColor='#4a4a4a'" 
                       onmouseout="this.style.backgroundColor='#777777'">
                        Continue Shopping
                    </a>
                    <form action="{{ route('cart.clear') }}" method="POST" style="width: 100%;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                style="background: #7b1103; color: white; padding: 0.75rem 2rem; border-radius: 0.5rem; font-weight: 600; width: 100%; border: none; cursor: pointer; display: block;"
                                onmouseover="this.style.backgroundColor='#550d08'" 
                                onmouseout="this.style.backgroundColor='#7b1103'"
                                onclick="return confirm('Clear entire cart?');">
                            Clear Cart
                        </button>
                    </form>
                </div>
                <a href="{{ route('checkout.index') }}" 
                    style="background: #477023; color: white; padding: 0.75rem 2rem; border-radius: 0.5rem; font-weight: 600; text-decoration: none; display: inline-block; text-align: center; margin-top: 1rem;"
                    onmouseover="this.style.backgroundColor='#0d330e'" 
                    onmouseout="this.style.backgroundColor='#477023'">
                    Proceed to Checkout
                </a>
            </div>
        @else
            <div style="text-align: center; padding: 4rem 0;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">🛒</div>
                <p style="font-size: 1.5rem; color: #4b5563; margin-bottom: 2rem;">Your cart is empty</p>
                <a href="{{ route('shop.index') }}" 
                   style="background: #2563eb; color: white; padding: 1rem 2rem; border-radius: 0.5rem; font-weight: 600; text-decoration: none; display: inline-block;"
                   onmouseover="this.style.backgroundColor='#1d4ed8'" 
                   onmouseout="this.style.backgroundColor='#2563eb'">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
</x-guest-layout>