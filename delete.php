<?php

include "koneksi.php";

$id = $_POST['id'];

$query = mysqli_query(
    $conn,
    "DELETE FROM arsips WHERE id='$id'"
);

echo json_encode([
    "success" => $query
]);