<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Book;

class CheckoutController extends Controller
{
    public function index()
    {
        // Get cart from session
        $cart = session()->get('cart', []);
        
        // If cart is empty, redirect back to shop
        if (count($cart) == 0) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        // Calculate cart total
        $cartTotal = 0;
        foreach ($cart as $item) {
            $cartTotal += $item['price'] * $item['quantity'];
        }

        return view('checkout.index', compact('cartTotal', 'cart'));
    }

    public function store(Request $request)
    {
        // 1. Validate the form data
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_address' => 'required|string|max:255',
            'shipping_city' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
        ]);

        // Get cart from session
        $cart = session()->get('cart', []);

        // 2. Check stock one last time and start a database transaction
        try {
            DB::beginTransaction();

            // Check stock for every item in cart
            foreach ($cart as $item) {
                $book = Book::findOrFail($item['id']);
                if ($book->stock < $item['quantity']) {
                    // If not enough stock, roll back and redirect
                    DB::rollBack();
                    return redirect()->route('cart.index')->with('error', 'The book "' . $book->title . '" does not have enough stock.');
                }
            }

            // Calculate total price
            $totalPrice = 0;
            foreach ($cart as $item) {
                $totalPrice += $item['price'] * $item['quantity'];
            }

            // 3. Create the Order
            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => 'pending',
                'total_price' => $totalPrice,
                'shipping_name' => $request->shipping_name,
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_phone' => $request->shipping_phone,
            ]);

            // 4. Create the Order Items (pivot table) and update stock
            foreach ($cart as $item) {
                // Attach the book to the order
                $order->books()->attach($item['id'], [
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                // Update the book's stock
                $book = Book::findOrFail($item['id']);
                $book->stock -= $item['quantity'];
                $book->save();
            }

            // 5. Commit the transaction
            DB::commit();

            // 6. Clear the cart
            session()->forget('cart');

            // 7. Redirect to dashboard with success message
            return redirect()->route('dashboard')->with('success', 'Order placed successfully! Thank you for your purchase.');

        } catch (\Exception $e) {
            // If anything goes wrong, roll back
            DB::rollBack();
            return redirect()->route('checkout.index')->with('error', 'An error occurred while placing your order. Please try again.');
        }
    }
}