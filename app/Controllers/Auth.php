<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $helpers = ['form'];

    public function login()
    {
        return view('auth/login');
    }

    public function attempt()
    {
        // 1. Throttling: maksimal 5 percobaan per menit per IP
        $throttler = service('throttler');

        if ($throttler->check('login-' . md5($this->request->getIPAddress()), 5, MINUTE) === false) {
            return redirect()->to('/login')->withInput()
                ->with('error', 'Terlalu banyak percobaan. Coba lagi dalam '
                    . $throttler->getTokenTime() . ' menit.');
        }

        // 2. Validasi bentuk input
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/login')->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // 3. Cari user berdasarkan email, cocokkan password dengan hash
        $user = (new UserModel())
            ->where('email', $this->request->getPost('email'))
            ->first();

        if ($user === null
            || ! password_verify($this->request->getPost('password'), $user['password'])) {
            // Pesan SAMA untuk "email tidak ada" dan "password salah"
            return redirect()->to('/login')->withInput()
                ->with('error', 'Email atau password salah.');
        }

        // 4. Berhasil: ganti ID sesi, simpan data seperlunya (tanpa password)
        session()->regenerate();

        session()->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'nama'      => $user['nama'],
            'role'      => $user['role'],
        ]);

        $tujuan = session()->get('url_tujuan') ?? '/dashboard';
        session()->remove('url_tujuan');

        return redirect()->to($tujuan)
            ->with('success', 'Selamat datang, ' . $user['nama'] . '!');
    }
        public function register()
    {
        return view('auth/register');
    }

    public function store()
    {
        $rules = [
            'nama'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[120]|is_unique[users.email]',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role'     => 'user', // dipaksa 'user' di server
        ]);

        return redirect()->to('/login')->with('success', 'Akun dibuat. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}