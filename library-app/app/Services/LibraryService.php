<?php

namespace App\Services;

use Config\LibraryApi;

class LibraryService
{
    protected $config;

    public function __construct()
    {
        // Mengambil konfigurasi dari App\Config\LibraryApi.php
        $this->config = config('LibraryApi');
    }

    // Ambil semua buku (dengan filter opsional)
    public function getBooks(array $params = []): array
    {
        $url = $this->config->baseUrl . '/books';
        
        // PERBAIKAN: Menambahkan http_build_query untuk parameter search/filter
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        
        return $this->fetch($url);
    }

    // Ambil detail satu buku
    public function getBook(int $id): array
    {
        $url = $this->config->baseUrl . '/books/' . $id;
        return $this->fetch($url);
    }

    // Simpan buku baru (POST)
    public function createBook(array $data): array
    {
        return $this->fetch($this->config->baseUrl . '/books', 'POST', $data);
    }

    // Update buku (PUT) - Tambahan agar CRUD lengkap
    public function updateBook(int $id, array $data): array
    {
        return $this->fetch($this->config->baseUrl . '/books/' . $id, 'PUT', $data);
    }

    // Hapus buku (DELETE) - Tambahan agar CRUD lengkap
    public function deleteBook(int $id): array
    {
        return $this->fetch($this->config->baseUrl . '/books/' . $id, 'DELETE');
    }

    // Ambil semua member
    public function getMembers(array $params = []): array
    {
        $url = $this->config->baseUrl . '/members';
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        return $this->fetch($url);
    }

    // ---- Private Helper ----
    private function fetch(string $url, string $method = 'GET', array $body = []): array
    {
        $ch = curl_init();
        
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json'
        ];

        $options = [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_CUSTOMREQUEST  => strtoupper($method), // Menangani GET, POST, PUT, DELETE secara dinamis
        ];

        // Jika ada data yang dikirim (untuk POST atau PUT)
        if (in_array(strtoupper($method), ['POST', 'PUT'])) {
            $options[CURLOPT_POSTFIELDS] = json_encode($body);
        }

        curl_setopt_array($ch, $options);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);
        
        curl_close($ch);

        if ($error) {
            return ['error' => 'Gagal terhubung ke API: ' . $error];
        }

        $data = json_decode($response, true);

        // Jika API mengembalikan kode error (4xx atau 5xx)
        if ($httpCode >= 400) {
            return [
                'error' => $data['message'] ?? $data['error'] ?? 'Terjadi kesalahan pada server (HTTP ' . $httpCode . ').',
                'data'  => null
            ];
        }

        // Jika berhasil, pastikan format return konsisten
        return [
            'data'  => $data['data'] ?? $data, // Menangani jika API membungkus response dalam key 'data'
            'error' => null
        ];
    }
}