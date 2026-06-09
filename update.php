<?php

include "koneksi.php";

$id = $_POST['id'];
$judul = $_POST['judul'];
$kategori = $_POST['kategori'];
$deskripsi = $_POST['deskripsi'];

$query = mysqli_query(
    $conn,
    "UPDATE arsips
    SET judul='$judul',
        kategori='$kategori',
        deskripsi='$deskripsi'
    WHERE id='$id'"
);

echo json_encode([
    "success" => $query
]);