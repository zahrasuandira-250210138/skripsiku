<?php

namespace App\OOP;

use App\OOP\Traits\MencatatAktivitas;

class Mahasiswa extends User
{
    use MencatatAktivitas;

    public $nim;
    protected $jurusan;

    public function __construct($nama, $email, $password, $nim, $jurusan)
    {
        parent::__construct($nama, $email, $password);

        $this->nim = $nim;
        $this->jurusan = $jurusan;

        $this->catatAktivitas("Mahasiswa berhasil dibuat.");
    }

    public function tampilkanData()
    {
        $this->catatAktivitas("Data mahasiswa ditampilkan.");

        return [
            'nama' => $this->nama,
            'email' => $this->getEmail(),
            'nim' => $this->nim,
            'jurusan' => $this->jurusan
        ];
    }
}