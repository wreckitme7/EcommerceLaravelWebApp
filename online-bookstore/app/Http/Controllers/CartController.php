<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Find the book by its ID
        $book = Book::findOrFail($request->input('book_id'));

        // Get the quantity from the form, default to 1
        $quantity = $request->input('quantity', 1);

        // Check if there is enough stock
        if ($book->stock < $quantity) {
            return redirect()->back()->with('error', 'Not enough stock available!');
        }

        // Get the current cart from session
        $cart = session()->get('cart', []);

        // Check if book already in cart
        if (isset($cart[$book->id])) {
            // Update quantity if book exists
            $cart[$book->id]['quantity'] += $quantity;
        } else {
            // Add new item to cart
            $cart[$book->id] = [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'price' => $book->price,
                'quantity' => $quantity,
                'image' => 'default.jpg'
            ];
        }

        // Save cart back to session
        session()->put('cart', $cart);

        // Redirect back to the shop page with a success message
        return redirect()->route('shop.index')->with('success', 'Book added to cart!');
    }

    public function index(): View
    {
        // Get cart from session
        $cart = session()->get('cart', []);
        
        // Debug: dump cart contents
        logger('Cart contents:', ['cart' => $cart]);
        
        // Calculate totals
        $cartTotal = 0;
        $cartCount = 0;
        
        foreach ($cart as $item) {
        $cartTotal += $item['price'] * $item['quantity'];
        $cartCount += $item['quantity'];
        }

         // Debug: dump totals
        logger('Cart totals:', ['count' => $cartCount, 'total' => $cartTotal]);

        return view('cart.index', compact('cart', 'cartTotal', 'cartCount'));
    }

    public function destroy($bookId)
    {
        // Get the current cart from session
        $cart = session()->get('cart', []);

        // Remove the item from the cart
        if (isset($cart[$bookId])) {
            unset($cart[$bookId]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Book removed from cart.');
    }

    public function clear()
    {
        // Clear the entire cart
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }
}