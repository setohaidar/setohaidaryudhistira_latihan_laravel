<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Menampilkan daftar semua buku.
     */
    public function index()
    {
        $books = Book::all();
        // Mengirim data ke view 'resources/views/books/index.blade.php'
        return view('books.index', compact('books'));
    }

    /**
     * Menampilkan form untuk membuat buku baru.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Menyimpan buku baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Book::create($request->all());

        return redirect()->route('books.index')->with('success', 'Book added successfully.');
    }

    /**
     * >> LOGIKA UNTUK EDIT - BAGIAN 1 <<
     * Menampilkan form edit dengan data buku yang sudah ada.
     */
    public function edit(Book $book)
    {
        // Fungsi ini menerima objek $book yang secara otomatis ditemukan oleh Laravel
        // berdasarkan ID di URL.
        // Kemudian, data $book dikirim ke view 'books.edit' untuk ditampilkan di form.
        return view('books.edit', compact('book'));
    }

    /**
     * >> LOGIKA UNTUK EDIT - BAGIAN 2 <<
     * Mengupdate data buku di database.
     */
    public function update(Request $request, Book $book)
    {
        // 1. Validasi data baru yang dikirim dari form edit.
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // 2. Mengupdate record buku di database dengan data yang baru.
        $book->update($request->all());

        // 3. Mengarahkan pengguna kembali ke halaman daftar buku dengan pesan sukses.
        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    /**
     * Menghapus buku dari database.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}
