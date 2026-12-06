<?php
include_once "koneksi.php";

$no = $_GET['no'] ?? '';

if ($no !== "") {
    $stmt = mysqli_prepare($link, "DELETE FROM nama_kelas WHERE no = ?");
    mysqli_stmt_bind_param($stmt, "s", $no);
    mysqli_stmt_execute($stmt);
}

header("Location: tampil_modi_database.php");
exit;
?>