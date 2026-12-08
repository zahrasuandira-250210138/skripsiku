<?php

namespace App\OOP\Traits;

trait MencatatAktivitas
{
    private array $riwayatAktivitas = [];

    public function catatAktivitas(string $aktivitas): void
    {
        $this->riwayatAktivitas[] = [
            'aktivitas' => $aktivitas,
            'waktu' => date("Y-m-d H:i:s")
        ];
    }

    public function tampilkanRiwayatAktivitas(): array
    {
        return $this->riwayatAktivitas;
    }
}
