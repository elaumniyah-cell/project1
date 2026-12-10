<?php

class Dosen
{
    private $db;

    public function __construct()
    {
        $koneksi  = new Koneksi();
        $this->db = $koneksi->getKoneksi();
    }

    public function tampil()
    {
        $stmt = $this->db->query("SELECT * FROM tb_dosen ORDER BY dosen_id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function input($nip, $nama, $golongan)
    {
        $stmt = $this->db->prepare("INSERT INTO tb_dosen (dosen_nip, dosen_nama, dosen_golongan) VALUES (?,?,?)");
        return $stmt->execute([$nip, $nama, $golongan]);
    }

    public function edit($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM tb_dosen WHERE dosen_id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $nip, $nama, $golongan)
    {
        $stmt = $this->db->prepare("UPDATE tb_dosen SET dosen_nip=?, dosen_nama=?, dosen_golongan=? WHERE dosen_id=?");
        return $stmt->execute([$nip, $nama, $golongan, $id]);
    }

    public function hapus($id)
    {
        $stmt = $this->db->prepare("DELETE FROM tb_dosen WHERE dosen_id=?");
        return $stmt->execute([$id]);
    }
}