<?php
include 'config.php';

echo "<h2>Debug Database Connection</h2>";

// Cek koneksi
if ($conn) {
    echo "<p style='color: green;'>✓ Database connected successfully</p>";
    
    // Cek tabel messages
    $check_table = mysqli_query($conn, "SHOW TABLES LIKE 'messages'");
    if (mysqli_num_rows($check_table) > 0) {
        echo "<p style='color: green;'>✓ Table 'messages' exists</p>";
        
        // Tampilkan struktur tabel
        $structure = mysqli_query($conn, "DESCRIBE messages");
        echo "<h3>Table Structure:</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        while($row = mysqli_fetch_assoc($structure)) {
            echo "<tr>";
            echo "<td>{$row['Field']}</td>";
            echo "<td>{$row['Type']}</td>";
            echo "<td>{$row['Null']}</td>";
            echo "<td>{$row['Key']}</td>";
            echo "<td>{$row['Default']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Tampilkan data yang ada
        $data = mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC");
        $count = mysqli_num_rows($data);
        echo "<h3>Data in table ($count records):</h3>";
        
        if ($count > 0) {
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>ID</th><th>Nama</th><th>Kehadiran</th><th>Pesan</th><th>Created At</th></tr>";
            
            mysqli_data_seek($data, 0);
            while($row = mysqli_fetch_assoc($data)) {
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td>{$row['nama']}</td>";
                echo "<td>{$row['kehadiran']}</td>";
                echo "<td>{$row['pesan']}</td>";
                echo "<td>{$row['created_at']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color: orange;'>No data found in messages table</p>";
        }
        
    } else {
        echo "<p style='color: red;'>✗ Table 'messages' does not exist</p>";
        
        // Coba buat tabel
        echo "<h3>Creating table...</h3>";
        $create_sql = "CREATE TABLE IF NOT EXISTS messages (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(100) NOT NULL,
            kehadiran ENUM('Hadir', 'Tidak Hadir') NOT NULL,
            pesan TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        if (mysqli_query($conn, $create_sql)) {
            echo "<p style='color: green;'>✓ Table created successfully</p>";
        } else {
            echo "<p style='color: red;'>✗ Error creating table: " . mysqli_error($conn) . "</p>";
        }
    }
    
} else {
    echo "<p style='color: red;'>✗ Database connection failed</p>";
    echo "<p>Error: " . mysqli_connect_error() . "</p>";
}

echo "<hr>";
echo "<h3>Test Insert Data:</h3>";
?>
<form method="POST" action="test_insert.php">
    <input type="text" name="nama" placeholder="Nama" value="Test User" required><br>
    <select name="kehadiran" required>
        <option value="Hadir">Hadir</option>
        <option value="Tidak Hadir">Tidak Hadir</option>
    </select><br>
    <textarea name="pesan" placeholder="Pesan">Test message</textarea><br>
    <button type="submit">Test Insert</button>
</form>