<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class Produk extends BaseController
{
    private array $rules = [
        'nama'  => 'required|min_length[3]|max_length[100]',
        'harga' => 'required|is_natural_no_zero',
    ];

    // Boleh: user dan admin
    public function index()
    {
        return view('produk/index', [
            'produk' => (new ProdukModel())->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    // ---- Di bawah ini hanya admin (dijaga filter di Routes.php) ----

    public function tambah()
    {
        return view('produk/form', ['judul' => 'Tambah Produk', 'aksi' => '/produk/simpan', 'p' => null]);
    }

    public function simpan()
    {
        if (! $this->validate($this->rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new ProdukModel())->insert([
            'nama'  => $this->request->getPost('nama'),
            'harga' => (int) $this->request->getPost('harga'),
        ]);

        return redirect()->to('/produk')->with('success', 'Produk ditambahkan.');
    }

    public function ubah(int $id)
    {
        $p = (new ProdukModel())->find($id);

        if ($p === null) {
            return redirect()->to('/produk')->with('error', 'Produk tidak ditemukan.');
        }

        return view('produk/form', ['judul' => 'Ubah Produk', 'aksi' => '/produk/update/' . $id, 'p' => $p]);
    }

    public function update(int $id)
    {
        if (! $this->validate($this->rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new ProdukModel())->update($id, [
            'nama'  => $this->request->getPost('nama'),
            'harga' => (int) $this->request->getPost('harga'),
        ]);

        return redirect()->to('/produk')->with('success', 'Produk diperbarui.');
    }

    public function hapus(int $id)
    {
        (new ProdukModel())->delete($id);

        return redirect()->to('/produk')->with('success', 'Produk dihapus.');
    }
}