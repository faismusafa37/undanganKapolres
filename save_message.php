<?php
include 'config.php';

// Debug: tampilkan data POST
error_log("POST Data: " . print_r($_POST, true));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi required fields
    if (empty($_POST['nama']) || empty($_POST['kehadiran'])) {
        error_log("Validation failed: Required fields empty");
        header("Location: index.php?error=2");
        exit();
    }
    
    // Sanitize input
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $kehadiran = mysqli_real_escape_string($conn, $_POST['kehadiran']);
    $pesan = mysqli_real_escape_string($conn, trim($_POST['pesan'] ?? ''));
    
    error_log("Sanitized data - Nama: $nama, Kehadiran: $kehadiran");
    
    // Gunakan prepared statement untuk keamanan
    $stmt = mysqli_prepare($conn, "INSERT INTO messages (nama, kehadiran, pesan, created_at) VALUES (?, ?, ?, NOW())");
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $nama, $kehadiran, $pesan);
        
        if (mysqli_stmt_execute($stmt)) {
            error_log("Insert successful for: $nama");
            mysqli_stmt_close($stmt);
            header("Location: index.php?success=1");
            exit();
        } else {
            error_log("Insert failed: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            header("Location: index.php?error=1");
            exit();
        }
    } else {
        error_log("Statement preparation failed: " . mysqli_error($conn));
        header("Location: index.php?error=1");
        exit();
    }
} else {
    error_log("Invalid request method: " . $_SERVER["REQUEST_METHOD"]);
    header("Location: index.php");
    exit();
}

mysqli_close($conn);
?>