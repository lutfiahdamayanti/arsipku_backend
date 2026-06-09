<?php
include 'koneksi.php';
header('Content-Type: application/json');

$judul = $_POST['judul'] ?? '';
$kategori = $_POST['kategori'] ?? '';
$tanggal = $_POST['tanggal'] ?? '';
$deskripsi = $_POST['deskripsi'] ?? '';

if ($judul == '' || $kategori == '' || $tanggal == '') {
    echo json_encode([
        "success" => false,
        "message" => "data kosong"
    ]);
    exit;
}

$query = mysqli_query($conn,
"INSERT INTO arsips (judul,kategori,tanggal,deskripsi)
VALUES ('$judul','$kategori','$tanggal','$deskripsi')"
);

if ($query) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
}
?>