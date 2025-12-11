<?php
require_once "Barang.php";
$barang = new Barang();
$id = $_GET['id'];
$data = $barang->getById($id)->fetch_assoc();

if(isset($_POST['submit'])){
    $barang->ubah($id, $_POST['nama'], $_POST['harga'], $_POST['stok']);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<h2>Ubah Barang</h2>
<form method='POST'>
Nama: <input type='text' name='nama' value='<?= $data['nama_barang'] ?>'><br>
Harga: <input type='number' name='harga' value='<?= $data['harga'] ?>'><br>
Stok: <input type='number' name='stok' value='<?= $data['stok'] ?>'><br>
<button type='submit' name='submit'>Update</button>
</form>
</body>
</html>