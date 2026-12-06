<?php
include_once "koneksi.php";

$sql = "SELECT * FROM nama_kelas";
$result = mysqli_query($link, $sql);
?>
<!DOCTYPE html>
<html>
<head><title>Tampil Modify</title></head>
<body>

<h3>Tampil_modify</h3>

<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>no</th>
        <th>kode</th>
        <th>kompetensi</th>
        <th>nis</th>
        <th>nama</th>
        <th>tahun_angkatan</th>
        <th>file_foto</th>
        <th>Modify</th>
    </tr>
    <?php
    while ($row = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['no']) . "</td>";
        echo "<td>" . htmlspecialchars($row['kode']) . "</td>";
        echo "<td>" . htmlspecialchars($row['kompeten']) . "</td>";
        echo "<td>" . htmlspecialchars($row['nis']) . "</td>";
        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
        echo "<td>" . htmlspecialchars($row['tahun_angkatan']) . "</td>";
        echo "<td><img src='uploads/" . rawurlencode($row['file_foto']) . "' width='80' height='80'></td>";
        echo "<td><a href='delete.php?no=" . urlencode($row['no']) . "'>delete</a></td>";
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>