<?php
require_once "Barang.php";
$barang = new Barang();
$id = $_GET['id'];
$barang->hapus($id);
header("Location: index.php");
?>