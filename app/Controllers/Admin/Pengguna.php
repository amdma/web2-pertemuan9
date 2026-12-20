<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Pengguna extends BaseController
{
    public function index()
    {
        return view('admin/pengguna/index', [
            'pengguna' => (new UserModel())->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function ubahRole(int $id)
    {
        $role = $this->request->getPost('role');

        $model  = new UserModel();
        $target = $model->find($id);

        if ($target === null) {
        return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        // Akun admin dikunci: tidak boleh diturunkan lewat halaman ini
        if ($target['role'] === 'admin') {
            return redirect()->back()->with('error', 'Role admin tidak bisa diubah dari halaman ini.');
        }

        $model->update($id, ['role' => $role]);

        // // Whitelist: hanya nilai yang dikenal yang boleh masuk
        // if (! in_array($role, ['admin', 'user'], true)) {
        //     return redirect()->back()->with('error', 'Role tidak valid.');
        // }

        // Admin tidak boleh mengubah role dirinya sendiri (agar tidak terkunci)
        if ($id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak bisa mengubah role akun sendiri.');
        }

        $model = new UserModel();

        if ($model->find($id) === null) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $model->update($id, ['role' => $role]);

        return redirect()->back()->with('success', 'Role diperbarui.');
    }
}