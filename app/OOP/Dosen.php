<?php

namespace App\OOP;

class Dosen extends User
{
    public $nidn;
    protected $bidangKeahlian;

    public function __construct($nama, $email, $password, $nidn, $bidangKeahlian)
    {
        parent::__construct($nama, $email, $password);

        $this->nidn = $nidn;
        $this->bidangKeahlian = $bidangKeahlian;
    }

    public function periksaPengajuan($judul)
    {
        return "Dosen " . $this->nama .
               " sedang memeriksa judul: " . $judul;
    }
}
