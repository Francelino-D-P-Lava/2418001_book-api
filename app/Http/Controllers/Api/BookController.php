<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // GET /api/books - Menampilkan semua buku
    public function index()
    {
        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil diambil',
            'data' => Book::all()
        ]);
    }

    // GET /api/books/{id} - Menampilkan 1 buku
    public function show($id)
    {
        $book = Book::find($id);
        
        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
                'data' => null
            ], 404);
        }
        
        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil diambil',
            'data' => $book
        ]);
    }

    // POST /api/books - Menambah buku baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'required|integer|min:1900',
            'stock' => 'required|integer|min:0'
        ]);

        $book = Book::create($validated);
        
        return response()->json([
            'status' => true,
            'message' => 'Buku berhasil ditambahkan',
            'data' => $book
        ], 201);
    }

    // PUT /api/books/{id} - Mengupdate buku
    public function update(Request $request, $id)
    {
        $book = Book::find($id);
        
        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
                'data' => null
            ], 404);
        }
        
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'author' => 'sometimes|string|max:255',
            'year' => 'sometimes|integer|min:1900',
            'stock' => 'sometimes|integer|min:0'
        ]);

        $book->update($validated);
        
        return response()->json([
            'status' => true,
            'message' => 'Buku berhasil diupdate',
            'data' => $book
        ]);
    }

    // DELETE /api/books/{id} - Menghapus buku
    public function destroy($id)
    {
        $book = Book::find($id);
        
        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
                'data' => null
            ], 404);
        }
        
        $book->delete();
        
        return response()->json([
            'status' => true,
            'message' => 'Buku berhasil dihapus',
            'data' => null
        ]);
    }
}