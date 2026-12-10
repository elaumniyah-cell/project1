<?php

class Koneksi
{

    public object $db;

    public function __construct()
    {
        $this->db = new PDO("mysql:host=localhost;dbname=dbpbwl_project1", "root", "");
    }

    public function getKoneksi()
    {
        return $this->db;
    }
}
