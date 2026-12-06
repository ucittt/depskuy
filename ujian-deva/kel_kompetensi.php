<?php
include_once "koneksi.php";
$hasil = mysqli_query($link, "SELECT * FROM kategori_kelompok");

echo "<div style='padding-left: 35px; padding-top: 10px; line-height: 1.8;'>";
while ($row = mysqli_fetch_array($hasil)) {
    echo "<a href='?kode=" . urlencode($row['kode']) . "'>" . htmlspecialchars($row['kompetensi']) . "</a><br>";
}
echo "</div>";
?>