<?php

namespace App\OOP;

class PengajuanJudul
{
    private Mahasiswa $mahasiswa;
    private Dosen $dosen;
    private string $judul;
    private string $status;
    private ?string $catatan = null;
    private string $tanggalPengajuan;

    public function __construct(
        Mahasiswa $mahasiswa,
        Dosen $dosen,
        string $judul
    ) {
        $this->mahasiswa = $mahasiswa;
        $this->dosen = $dosen;
        $this->judul = $judul;
        $this->status = "Menunggu";
        $this->tanggalPengajuan = date('d-m-Y');
    }

    public function setujui()
    {
        $this->status = "Disetujui";
        $this->catatan = "Judul skripsi diterima.";

        return "Pengajuan judul berhasil disetujui.";
    }

    public function mintaRevisi($catatan)
    {
        $this->status = "Revisi";
        $this->catatan = $catatan;

        return "Mahasiswa diminta melakukan revisi.";
    }

    public function tampilkanDetail()
    {
        return [
            'nama' => $this->mahasiswa->getNama(),
            'nim' => $this->mahasiswa->nim,
            'judul' => $this->judul,
            'dosen' => $this->dosen->getNama(),
            'status' => $this->status,
            'catatan' => $this->catatan,
            'tanggal' => $this->tanggalPengajuan
        ];
    }
}
