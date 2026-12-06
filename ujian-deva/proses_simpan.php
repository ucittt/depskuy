<?php
include_once "koneksi.php";

function cek_data($kode, $nis, $nama, $tahun) {
    if ($kode === "" || $nis === "" || $nama === "" || $tahun === "") {
        echo "Data harus diisi semua! <a href='tambah_database.php'>Kembali</a>";
        exit;
    }
}

$kode           = $_POST['kode'] ?? '';
$nis            = $_POST['nis'] ?? '';
$nama           = $_POST['nama'] ?? '';
$tahun_angkatan = $_POST['tahun_angkatan'] ?? '';

cek_data($kode, $nis, $nama, $tahun_angkatan);

$stmt_komp = mysqli_prepare($link, "SELECT kompetensi FROM kategori_kelompok WHERE kode = ?");
mysqli_stmt_bind_param($stmt_komp, "s", $kode);
mysqli_stmt_execute($stmt_komp);
$res_komp = mysqli_stmt_get_result($stmt_komp);
$row_komp = mysqli_fetch_array($res_komp);

if (!$row_komp) {
    echo "Kompetensi tidak ditemukan! <a href='tambah_database.php'>Kembali</a>";
    exit;
}
$kompeten = $row_komp['kompetensi'];

$nama_file = $_FILES['file_foto']['name'] ?? '';
$tmp_file  = $_FILES['file_foto']['tmp_name'] ?? '';
$err_file  = $_FILES['file_foto']['error'] ?? UPLOAD_ERR_NO_FILE;

if ($err_file !== UPLOAD_ERR_OK || $nama_file === "" || $tmp_file === "") {
    echo "Foto belum dipilih atau gagal upload! <a href='tambah_database.php'>Kembali</a>";
    exit;
}

$nama_aman = basename($nama_file);
if (!is_dir("uploads")) {
    mkdir("uploads", 0775, true);
}

if (!move_uploaded_file($tmp_file, "uploads/" . $nama_aman)) {
    echo "Gagal memindahkan file ke folder uploads! <a href='tambah_database.php'>Kembali</a>";
    exit;
}

$stmt_ins = mysqli_prepare(
    $link,
    "INSERT INTO nama_kelas (kode, kompeten, nis, nama, tahun_angkatan, file_foto) VALUES (?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt_ins, "ssssss", $kode, $kompeten, $nis, $nama, $tahun_angkatan, $nama_aman);

if (mysqli_stmt_execute($stmt_ins)) {
    echo "Data berhasil disimpan! <a href='main.php'>Lihat di Main</a>";
} else {
    echo "Gagal simpan: " . mysqli_error($link);
}
?>