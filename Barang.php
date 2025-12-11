<?php
require_once "config.php";

class Barang {
    private $koneksi;

    public function __construct() {
        $db = new Database();
        $this->koneksi = $db->conn;
    }

    public function getAll() {
        return $this->koneksi->query("SELECT * FROM barang");
    }

    public function getById($id) {
        return $this->koneksi->query("SELECT * FROM barang WHERE id=$id");
    }

    public function tambah($nama, $harga, $stok) {
        return $this->koneksi->query("INSERT INTO barang (nama_barang,harga,stok) VALUES ('$nama',$harga,$stok)");
    }

    public function ubah($id, $nama, $harga, $stok) {
        return $this->koneksi->query("UPDATE barang SET nama_barang='$nama', harga=$harga, stok=$stok WHERE id=$id");
    }

    public function hapus($id) {
        return $this->koneksi->query("DELETE FROM barang WHERE id=$id");
    }
}
?>