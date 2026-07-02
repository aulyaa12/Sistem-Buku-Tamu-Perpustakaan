<?php
namespace App\Models;
use CodeIgniter\Model;

class BukuTamuModel extends Model
{
    protected $table = "buku_tamu"; //model ini terhubung ke tabel buku_tamu.
    protected $primaryKey = "id";   //kolom utama tabel adalah id

    protected $allowedFields = [   //daftar kolom yang boleh diisi melalui aplikasi.
        'nama_tamu',
        'instansi',
        'keperluan',
        'tanggal_kunjungan',
        'jam_kunjungan'
    ];
}