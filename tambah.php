<?php
require_once "Barang.php";
$barang = new Barang();

if(isset($_POST['submit'])){
    $barang->tambah($_POST['nama'], $_POST['harga'], $_POST['stok']);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<h2>Tambah Barang</h2>
<form method='POST'>
Nama: <input type='text' name='nama'><br>
Harga: <input type='number' name='harga'><br>
Stok: <input type='number' name='stok'><br>
<button type='submit' name='submit'>Simpan</button>
</form>
</body>
</html>