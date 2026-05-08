<?php
include 'koneksi.php';

$id = "";
$nama = "";
$harga = "";
$stok = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
    $d = mysqli_fetch_assoc($data);

    $nama = $d['nama_produk'];
    $harga = $d['harga'];
    $stok = $d['stok'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Produk</title>
    <script>
    function validasi() {
        let nama = document.forms["form"]["nama"].value;
        let harga = document.forms["form"]["harga"].value;
        let stok = document.forms["form"]["stok"].value;
        let foto = document.forms["form"]["foto"].files[0];

        if (nama == "" || harga == "" || stok == "") {
            alert("Semua field wajib diisi!");
            return false;
        }

        if (foto) {
            let ukuran = foto.size / 1024 / 1024;
            let tipe = foto.type;

            if (!tipe.includes("image")) {
                alert("Harus file gambar!");
                return false;
            }

            if (ukuran > 2) {
                alert("Max 2MB!");
                return false;
            }
        }
    }
    </script>
</head>
<body>

<h2>Form Produk</h2>

<form name="form" method="POST" action="simpan.php" enctype="multipart/form-data" onsubmit="return validasi()">
    
    <input type="hidden" name="id" value="<?= $id ?>">

    Nama:
    <input type="text" name="nama" value="<?= $nama ?>"><br><br>

    Harga:
    <input type="number" name="harga" value="<?= $harga ?>"><br><br>

    Stok:
    <input type="number" name="stok" value="<?= $stok ?>"><br><br>

    Foto:
    <input type="file" name="foto" <?= ($id == "") ? "required" : "" ?>><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>