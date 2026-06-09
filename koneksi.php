<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "arsipku"
);

if (!$conn) {
    die("Koneksi database gagal");
}