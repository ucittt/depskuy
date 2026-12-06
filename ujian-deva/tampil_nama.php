<?php
include_once "koneksi.php";
$kode = $_GET['kode'] ?? '';

if ($kode !== '') {
    $stmt = mysqli_prepare($link, "SELECT * FROM nama_kelas WHERE kode = ?");
    mysqli_stmt_bind_param($stmt, "s", $kode);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($link, "SELECT * FROM nama_kelas");
}

echo "<table border='1' cellpadding='6' cellspacing='0' style='margin: 15px auto;'>";
echo "<tr><th>no</th><th>kode</th><th>kompetensi</th><th>nis</th><th>nama</th><th>tahun_angkatan</th><th>file_foto</th></tr>";

while ($row = mysqli_fetch_array($result)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['no']) . "</td>";
    echo "<td>" . htmlspecialchars($row['kode']) . "</td>";
    echo "<td>" . htmlspecialchars($row['kompeten']) . "</td>";
    echo "<td>" . htmlspecialchars($row['nis']) . "</td>";
    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
    echo "<td>" . htmlspecialchars($row['tahun_angkatan']) . "</td>";
    echo "<td><img src='uploads/" . rawurlencode($row['file_foto']) . "' width='80' height='80'></td>";
    echo "</tr>";
}
echo "</table>";
?>