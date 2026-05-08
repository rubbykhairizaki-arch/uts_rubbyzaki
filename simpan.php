<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

$namaFile = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

if ($id == "") {

    // TAMBAH DATA (WAJIB FOTO)
    if ($namaFile == "") {
        echo "<script>alert('Foto wajib diupload!');history.back();</script>";
        exit;
    }

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if ($ext != "jpg" && $ext != "jpeg" && $ext != "png") {
        echo "<script>alert('Format harus jpg/png!');history.back();</script>";
        exit;
    }

    $newName = time() . "." . $ext;
    move_uploaded_file($tmp, "uploads/" . $newName);

    mysqli_query($conn, "INSERT INTO produk VALUES(NULL,'$nama','$harga','$stok','$newName')");

} else {

    // EDIT DATA
    if ($namaFile != "") {

        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        if ($ext != "jpg" && $ext != "jpeg" && $ext != "png") {
            echo "<script>alert('Format harus jpg/png!');history.back();</script>";
            exit;
        }

        $newName = time() . "." . $ext;
        move_uploaded_file($tmp, "uploads/" . $newName);

        mysqli_query($conn, "UPDATE produk SET 
            nama_produk='$nama',
            harga='$harga',
            stok='$stok',
            foto='$newName'
            WHERE id='$id'
        ");

    } else {

        mysqli_query($conn, "UPDATE produk SET 
            nama_produk='$nama',
            harga='$harga',
            stok='$stok'
            WHERE id='$id'
        ");
    }
}

echo "<script>alert('Data berhasil disimpan');window.location='index.php';</script>";