<?php
require_once "Barang.php";
$barang = new Barang();
$data = $barang->getAll();
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<script>
function konfirmasi(id){
    if(confirm('Yakin ingin menghapus data?')){
        window.location='hapus.php?id='+id;
    }
}
</script>
</head>
<body>
<h2>Data Barang</h2>
<a class='btn' href='tambah.php'>Tambah</a>
<table>
<tr><th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
<?php while($row=$data->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['nama_barang'] ?></td>
<td><?= $row['harga'] ?></td>
<td><?= $row['stok'] ?></td>
<td>
<a href='ubah.php?id=<?= $row['id'] ?>'>Ubah</a> |
<a href='#' onclick='konfirmasi(<?= $row['id'] ?>)'>Hapus</a>
</td>
</tr>
<?php } ?>
</table>
</body>
</html>