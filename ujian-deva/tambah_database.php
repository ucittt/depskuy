<?php
include "koneksi.php";
$data = mysqli_query($link, "SELECT * FROM kategori_kelompok");
?>
<html>
<head><title>Tambah Data</title></head>
<body>

<form action="proses_simpan.php" method="post" enctype="multipart/form-data">
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <td>Masukan kompetensi</td>
            <td>
                <select name="kode">
                    <option value="">-- Pilih --</option>
                    <?php
                    while ($row = mysqli_fetch_array($data)) {
                        echo "<option value='" . $row['kode'] . "'>" . $row['kompetensi'] . "</option>";
                    }
                    ?>
                </select>
            </td>
        </tr>
        <tr><td>Masukan Nis</td><td><input type="text" name="nis"></td></tr>
        <tr><td>Masukan Nama</td><td><input type="text" name="nama"></td></tr>
        <tr><td>Masukan Tahun angkatan</td><td><input type="text" name="tahun_angkatan"></td></tr>
        <tr><td>Upload File foto</td><td><input type="file" name="file_foto"></td></tr>
        <tr><td></td><td><input type="submit" value="Simpan"></td></tr>
    </table>
</form>

</body>
</html>