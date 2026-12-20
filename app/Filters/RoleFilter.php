<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    // Dipakai di route sebagai 'role:admin' atau 'role:admin,dosen'
    public function before(RequestInterface $request, $arguments = null)
    {
        $roleUser = session()->get('role');

        if (! in_array($roleUser, $arguments ?? [], true)) {
            return service('response')
                ->setStatusCode(403)
                ->setBody(view('errors/html/error_403'));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak ada proses setelah controller
    }
}