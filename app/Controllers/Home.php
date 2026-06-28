<?php

namespace App\Controllers;

// 1. Mengimpor ProductModel di bagian awal controller
use App\Models\ProductModel;

class Home extends BaseController
{
    // 2. Deklarasi variabel dengan access modifier protected untuk menyimpan objek model
    protected $productModel;

    // 3. Membuat special method __construct untuk inisialisasi awal
    public function __construct()
    {
        // Instansiasi objek baru dari ProductModel ke variabel class menggunakan keyword $this
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        // 4. Mengambil data dari ProductModel melalui properti class yang sudah diinstansiasi
        $totalProduk = $this->productModel->countAllResults(); // Menghitung total produk untuk dashboard
        $allProducts = $this->productModel->findAll();         // Mengambil semua data produk

        // 5. Siapkan data untuk dikirim ke view Home
        $data = [
            'hlm'         => 'Dashboard',      // Judul halaman dinamis untuk template layout
            'totalProduk' => $totalProduk,     // Menampilkan jumlah produk di dashboard
            'products'    => $allProducts      // Data produk jika ingin ditampilkan di menu Home
        ];

        // 6. Merender tampilan halaman home dengan membawa array $data (disesuaikan ke v_home)
        return view('v_home', $data);
    }
}