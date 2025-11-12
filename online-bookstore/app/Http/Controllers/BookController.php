<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all books, get the latest ones first, and paginate
        $books = Book::with('category')->latest()->paginate(10);
        // Return the view and pass the $books variable to it
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Debug the file
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            \Log::info('=== FILE UPLOAD DEBUG STORE ===');
            \Log::info('File name: ' . $file->getClientOriginalName());
            \Log::info('File size: ' . $file->getSize());
            \Log::info('File mime type: ' . $file->getMimeType());
            \Log::info('File extension: ' . $file->getClientOriginalExtension());
            \Log::info('=== END DEBUG ===');
        }

        // Remove image validation COMPLETELY for testing
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'isbn' => 'nullable|string|max:20',
            'category_id' => 'nullable|exists:categories,id',
            // NO IMAGE VALIDATION AT ALL
        ]);

        $data = $request->except('image');

        // Handle file upload without any validation
        if ($request->hasFile('image')) {
            try {
                $path = $request->file('image')->store('books', 'public');
                $data['image'] = $path;
                \Log::info('SUCCESS: File stored at: ' . $path);
            } catch (\Exception $e) {
                \Log::error('ERROR: File upload failed: ' . $e->getMessage());
                return redirect()->back()->with('error', 'File upload failed: ' . $e->getMessage());
            }
        }

        // Create Book
        Book::create($data);

        return redirect()->route('admin.books.index')
                         ->with('success', 'Book created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        // 'Book $book' is Route-Model Binding.
        // Laravel automatically finds the Book with the ID from the URL.
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        // Route-Model Binding automatically fetches the book.
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        // Debug the file
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            \Log::info('=== FILE UPLOAD DEBUG UPDATE ===');
            \Log::info('File name: ' . $file->getClientOriginalName());
            \Log::info('File size: ' . $file->getSize());
            \Log::info('File mime type: ' . $file->getMimeType());
            \Log::info('File extension: ' . $file->getClientOriginalExtension());
            \Log::info('=== END DEBUG ===');
        }

        // Remove image validation COMPLETELY for testing
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'isbn' => 'nullable|string|max:20',
            'category_id' => 'nullable|exists:categories,id',
            // NO IMAGE VALIDATION AT ALL
        ]);

        $data = $request->except('image');

        // Handle file upload without any validation
        if ($request->hasFile('image')) {
            try {
                // Delete old image if it exists
                if ($book->image) {
                    Storage::disk('public')->delete($book->image);
                }
                
                $path = $request->file('image')->store('books', 'public');
                $data['image'] = $path;
                \Log::info('SUCCESS: File updated at: ' . $path);
            } catch (\Exception $e) {
                \Log::error('ERROR: File upload failed: ' . $e->getMessage());
                return redirect()->back()->with('error', 'File upload failed: ' . $e->getMessage());
            }
        }

        // Update Book
        $book->update($data);

        return redirect()->route('admin.books.index')
                        ->with('success', 'Book updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        // Delete the image from storage
        if ($book->image) {
            Storage::disk('public')->delete($book->image);
        }

        // Delete the book from the database
        $book->delete();

        return redirect()->route('admin.books.index')
                        ->with('success', 'Book deleted successfully.');
    }

    /**
     * Display the public shop page
     */
    public function shop()
    {
        // We eager load 'category' to show it on the shop page
        $books = Book::with('category')->latest()->paginate(12);

        return view('shop.index', compact('books'));
    }
}