<?php

namespace App\Controllers;

use App\Services\LibraryService;

class BookController extends BaseController
{
    protected LibraryService $library;

    public function __construct()
    {
        $this->library = new LibraryService();
    }

    // 1. Tampilkan daftar buku
    public function index(): string
    {
        $search = $this->request->getGet('search');
        $params = $search ? ['search' => $search] : [];
        
        $result = $this->library->getBooks($params);

        return view('books/index', [
            'title' => 'Daftar Buku Perpustakaan',
            'books' => $result['data'] ?? [],
            'error' => $result['error'] ?? null,
            'search' => $search
        ]);
    }

    // 2. Form Tambah Buku
    public function create(): string
    {
        return view('books/create', [
            'title' => 'Tambah Buku Baru'
        ]);
    }

    // 3. Simpan Buku Baru
    public function store()
    {
        $data = $this->request->getPost();
        $result = $this->library->createBook($data);

        if (isset($result['error'])) {
            return redirect()->back()->withInput()->with('error', $result['error']);
        }

        return redirect()->to('/books')->with('success', 'Buku berhasil ditambahkan.');
    }

    // 4. Detail buku
    public function detail(int $id): string
    {
        $result = $this->library->getBook($id);

        if (!$result['data']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Buku dengan ID $id tidak ditemukan.");
        }

        return view('books/detail', [
            'title' => 'Detail Buku',
            'book'  => $result['data'] ?? null,
            'error' => $result['error'] ?? null,
        ]);
    }

    // 5. Form Edit Buku
    public function edit(int $id): string
    {
        $result = $this->library->getBook($id);

        return view('books/edit', [
            'title' => 'Edit Buku',
            'book'  => $result['data'] ?? null,
            'error' => $result['error'] ?? null,
        ]);
    }

    // 6. Update Data Buku
    public function update(int $id)
    {
        $data = $this->request->getPost();
        $result = $this->library->updateBook($id, $data);

        if (isset($result['error'])) {
            return redirect()->back()->withInput()->with('error', $result['error']);
        }

        return redirect()->to("/books/detail/$id")->with('success', 'Data buku berhasil diperbarui.');
    }

    // 7. Hapus Buku
    public function delete(int $id)
    {
        $result = $this->library->deleteBook($id);

        if (isset($result['error'])) {
            return redirect()->back()->with('error', $result['error']);
        }

        return redirect()->to('/books')->with('success', 'Buku berhasil dihapus.');
    }
}