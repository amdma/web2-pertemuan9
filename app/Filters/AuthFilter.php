<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logged_in')) {
            // Simpan halaman tujuan (hanya GET) supaya setelah login kembali ke sana
            if (strtolower($request->getMethod()) === 'get') {
                session()->set('url_tujuan', current_url());
            }

            return redirect()->to('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak ada proses setelah controller
    }
}