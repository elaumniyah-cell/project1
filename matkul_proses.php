<?php

require_once 'app/Koneksi.php';
require_once 'app/Matakuliah.php';

$matkul = new Matakuliah();

if (isset($_POST['btn_simpan'])) {
    $matkul->input($_POST['matkul_kode'], $_POST['matkul_nama'], $_POST['matkul_sks'], $_POST['matkul_semester']);
}

if (isset($_POST['btn_update'])) {
    $matkul->update($_POST['matkul_id'], $_POST['matkul_kode'], $_POST['matkul_nama'], $_POST['matkul_sks'], $_POST['matkul_semester']);
}

if (isset($_GET['hapus'])) {
    $matkul->hapus($_GET['hapus']);
}

header("Location: index.php?page=matkul");
exit;