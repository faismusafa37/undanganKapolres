<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kehadiran = mysqli_real_escape_string($conn, $_POST['kehadiran']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    $query = "INSERT INTO messages (nama, kehadiran, pesan) VALUES ('$nama', '$kehadiran', '$pesan')";
    
    if (mysqli_query($conn, $query)) {
        echo "<p style='color: green;'>✓ Test insert successful!</p>";
        echo "<p>ID: " . mysqli_insert_id($conn) . "</p>";
    } else {
        echo "<p style='color: red;'>✗ Insert failed: " . mysqli_error($conn) . "</p>";
    }
    
    echo "<a href='debug.php'>Back to debug</a> | ";
    echo "<a href='index.php'>Go to main page</a>";
}
?>