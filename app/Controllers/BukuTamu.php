<?php

namespace App\Controllers;

use App\Models\BukuTamuModel;

class BukuTamu extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new BukuTamuModel();
    }

    // READ
    public function index()
    {
        $data['buku_tamu'] = $this->model->findAll();
        return view('buku_tamu/index', $data);
    }

    // VIEW TAMBAH
    public function tambah()
    {
        return view('buku_tamu/tambah');
    }

    // CREATE + VALIDASI
    public function simpan()
    {
        if (!$this->validate([
            'nama_tamu' => 'required',
            'instansi' => 'required',
            'keperluan' => 'required',
            'tanggal_kunjungan' => 'required',
            'jam_kunjungan' => 'required'
        ])) {
            session()->setFlashdata('error', 'Semua field wajib diisi!');
            return redirect()->back()->withInput();
        }

        $this->model->insert([
            'nama_tamu' => $this->request->getPost('nama_tamu'),
            'instansi' => $this->request->getPost('instansi'),
            'keperluan' => $this->request->getPost('keperluan'),
            'tanggal_kunjungan' => $this->request->getPost('tanggal_kunjungan'),
            'jam_kunjungan' => $this->request->getPost('jam_kunjungan'),
        ]);

        session()->setFlashdata('success', 'Data berhasil ditambahkan');
        return redirect()->to('/');
    }

    // DELETE
    public function hapus($id)
    {
        $this->model->delete($id);
        session()->setFlashdata('success', 'Data berhasil dihapus');
        return redirect()->to('/');
    }

    // EDIT
    public function edit($id)
    {
        $data['tamu'] = $this->model->find($id);
        return view('buku_tamu/edit', $data);
    }

    // UPDATE + VALIDASI
    public function update($id)
    {
        if (!$this->validate([
            'nama_tamu' => 'required',
            'instansi' => 'required',
            'keperluan' => 'required',
            'tanggal_kunjungan' => 'required',
            'jam_kunjungan' => 'required'
        ])) {
            session()->setFlashdata('error', 'Semua field wajib diisi!');
            return redirect()->back()->withInput();
        }

        $this->model->update($id, [
            'nama_tamu' => $this->request->getPost('nama_tamu'),
            'instansi' => $this->request->getPost('instansi'),
            'keperluan' => $this->request->getPost('keperluan'),
            'tanggal_kunjungan' => $this->request->getPost('tanggal_kunjungan'),
            'jam_kunjungan' => $this->request->getPost('jam_kunjungan'),
        ]);

        session()->setFlashdata('success', 'Data berhasil diupdate');
        return redirect()->to('/');
    }
}