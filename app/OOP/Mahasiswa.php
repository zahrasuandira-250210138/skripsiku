<?php

namespace App\OOP;

class Mahasiswa extends User
{
    public $nim;
    protected $jurusan;

    public function __construct($nama, $email, $password, $nim, $jurusan)
    {
        parent::__construct($nama, $email, $password);

        $this->nim = $nim;
        $this->jurusan = $jurusan;
    }

    public function tampilkanData()
    {
        return [
            'nama' => $this->nama,
            'email' => $this->getEmail(),
            'nim' => $this->nim,
            'jurusan' => $this->jurusan
        ];
    }
}
