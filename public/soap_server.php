<?php

require __DIR__ . '/../vendor/autoload.php';

class BukuTamuService
{
    private $db;

    public function __construct()
    {
        $this->db = new PDO(
            "mysql:host=localhost;dbname=db_buku_tamu",
            "root",
            ""
        );
    }

    public function tambahTamu($nama, $instansi, $keperluan, $tanggal, $jam)
    {
        $stmt = $this->db->prepare("
            INSERT INTO buku_tamu 
            (nama_tamu, instansi, keperluan, tanggal_kunjungan, jam_kunjungan)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([$nama, $instansi, $keperluan, $tanggal, $jam]);

        return "SUCCESS: Data masuk database";
    }
}

$server = new SoapServer(null, [
    'uri' => 'http://localhost/soap'
]);

$server->setClass('BukuTamuService');
$server->handle();