<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel; 

class AuthController extends BaseController
{
    protected $userModel;

    // Memuat Form Helper secara global di dalam controller
    public function __construct()
    {
        helper('form');
        $this->userModel = new UserModel();
    }

    public function login()
    {
        // Mendeteksi data yang dikirim dengan metode POST
        if ($this->request->getPost()) {

            // 1. Definisikan Rules Validasi Sisi Server (Sesuai dengan Atribut di View)
            $rules = [
                'username' => [
                    'rules'  => 'required|min_length[6]',
                    'errors' => [
                        'required'   => 'Username wajib diisi.',
                        'min_length' => 'Username minimal harus 6 karakter.'
                    ]
                ],
                'password' => [
                    'rules'  => 'required|min_length[7]|numeric',
                    'errors' => [
                        'required'   => 'Password wajib diisi.',
                        'min_length' => 'Password minimal harus 7 karakter.',
                        'numeric'    => 'Password harus berupa kombinasi angka saja.'
                    ]
                ]
            ];

            // 2. Jalankan Pengecekan Validasi Library CI4
            if (!$this->validate($rules)) {
                // JIKA GAGAL: Ambil pesan error, lempar ke flashdata
                $validation = \Config\Services::validation();
                
                session()->setFlashdata('failed', $validation->listErrors());
                return redirect()->back()->withInput();
            }

            // JIKA LOLOS VALIDASI: Ambil input form
            $username = $this->request->getVar('username');
            $password = $this->request->getVar('password');

            // Mengambil data dari tabel user berdasarkan username yang diinput
            $dataUser = $this->userModel->where(['username' => $username])->first();
            
            // 3. Validasi Autentikasi: Apakah data user ditemukan di database?
            if ($dataUser) {
                // 4. Validasi Autentikasi: Verifikasi kecocokan password dengan password_verify
                if (password_verify($password, $dataUser['password'])) {
                    
                    // Set data ke Session utama menggunakan data asli dari database
                    session()->set([
                        'username'   => $dataUser['username'],
                        'role'       => $dataUser['role'],
                        'isLoggedIn' => TRUE
                    ]);

                    return redirect()->to(base_url('/'));
                } else {
                    // Jika password salah
                    session()->setFlashdata('failed', 'Username & Password Salah.');
                    return redirect()->back()->withInput();
                }
            } else {
                // Jika username tidak ditemukan di database (Pesan disamakan demi keamanan)
                session()->setFlashdata('failed', 'Username & Password Salah.');
                return redirect()->back()->withInput();
            }
        } else {
            // Menampilkan form login jika diakses dengan metode GET
            return view('v_login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}