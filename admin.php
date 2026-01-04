<?php
include 'config.php';
$data = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");
?>

<h2>Data RSVP</h2>
<table border="1" cellpadding="10">
<tr>
  <th>Nama</th>
  <th>Kehadiran</th>
  <th>Pesan</th>
  <th>Waktu</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($data)) : ?>
<tr>
  <td><?= $row['nama'] ?></td>
  <td><?= $row['kehadiran'] ?></td>
  <td><?= $row['pesan'] ?></td>
  <td><?= $row['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>
