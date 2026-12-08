<?php

namespace App\OOP;

use App\OOP\Traits\MencatatAktivitas;

class Dosen extends User
{
    use MencatatAktivitas;

    public $nidn;
    protected $bidangKeahlian;

    public function __construct($nama, $email, $password, $nidn, $bidangKeahlian)
    {
        parent::__construct($nama, $email, $password);

        $this->nidn = $nidn;
        $this->bidangKeahlian = $bidangKeahlian;

        $this->catatAktivitas("Dosen berhasil dibuat.");
    }

    public function periksaPengajuan($judul)
    {
        $this->catatAktivitas("Dosen memeriksa pengajuan judul: " . $judul);

        return "Dosen " . $this->nama .
               " sedang memeriksa judul: " . $judul;
    }
}