<?php
// Koneksi database
$conn = mysqli_connect("localhost", "root", "", "undangan_db");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset untuk mencegah SQL injection dan encoding issue
mysqli_set_charset($conn, "utf8");
?>