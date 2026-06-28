<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class Auth implements FilterInterface
{
    /**
     * Dijalankan SEBELUM controller diakses.
     * Digunakan untuk menyaring hak akses login.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Jika di dalam session tidak ditemukan data 'isLoggedIn'
        if (!session()->has('isLoggedIn')) {
            // Tendang user kembali ke halaman login
            return redirect()->to(site_url('login'));
        }
    }

    /**
     * Dijalankan SESUDAH controller selesai memproses request.
     * Untuk kasus ini, kita biarkan kosong.
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak melakukan apa-apa
    }
}