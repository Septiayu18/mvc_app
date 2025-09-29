<?php
class Mahasiswa_model {
    private $mhs = [
        [
            "nama" => "Budi Santoso",
            "nim" => "210101001",
            "email" => "budi@gmail.com",
            "jurusan" => "Teknik Informatika"
        ],
        [
            "nama" => "Siti Aminah",
            "nim" => "210101002",
            "email" => "siti@gmail.com",
            "jurusan" => "Sistem Informasi"
        ],
        [
            "nama" => "Andi Wijaya",
            "nim" => "210101003",
            "email" => "andi@gmail.com",
            "jurusan" => "Teknik Komputer"
        ]
    ];

    public function getAllMahasiswa() {
        return $this->mhs;
    }
}