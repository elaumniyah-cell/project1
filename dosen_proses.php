<?php

require_once 'app/Koneksi.php';
require_once 'app/Dosen.php';

$dosen = new Dosen();

if (isset($_POST['btn_simpan'])) {
    $dosen->input($_POST['dosen_nip'], $_POST['dosen_nama'], $_POST['dosen_golongan']);
}

if (isset($_POST['btn_update'])) {
    $dosen->update($_POST['dosen_id'], $_POST['dosen_nip'], $_POST['dosen_nama'], $_POST['dosen_golongan']);
}

if (isset($_GET['hapus'])) {
    $dosen->hapus($_GET['hapus']);
}

header("Location: index.php?page=dosen");
exit;