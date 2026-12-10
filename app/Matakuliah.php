<?php

class Matakuliah
{
    private $db;

    public function __construct()
    {
        $koneksi  = new Koneksi();
        $this->db = $koneksi->getKoneksi();
    }

    public function tampil()
    {
        $stmt = $this->db->query("SELECT * FROM tb_matakuliah ORDER BY matkul_id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function input($kode, $nama, $sks, $semester)
    {
        $stmt = $this->db->prepare("INSERT INTO tb_matakuliah (matkul_kode, matkul_nama, matkul_sks, matkul_semester) VALUES (?,?,?,?)");
        return $stmt->execute([$kode, $nama, $sks, $semester]);
    }

    public function edit($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM tb_matakuliah WHERE matkul_id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $kode, $nama, $sks, $semester)
    {
        $stmt = $this->db->prepare("UPDATE tb_matakuliah SET matkul_kode=?, matkul_nama=?, matkul_sks=?, matkul_semester=? WHERE matkul_id=?");
        return $stmt->execute([$kode, $nama, $sks, $semester, $id]);
    }

    public function hapus($id)
    {
        $stmt = $this->db->prepare("DELETE FROM tb_matakuliah WHERE matkul_id=?");
        return $stmt->execute([$id]);
    }
}