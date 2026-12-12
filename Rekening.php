<?php

declare(strict_types=1);

class Rekening
{
    private float $saldo = 0.0;

    /** @var array<int, string> */
    private array $riwayatTransaksi = [];

    public function __construct(
        private string $nomor,
        private string $pemilik
    ) {
        $this->riwayatTransaksi[] = "Rekening {$this->nomor} atas nama {$this->pemilik} dibuat (Saldo awal: 0)";
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            $this->riwayatTransaksi[] = "Gagal setor {$jumlah}: jumlah harus lebih dari 0";
            return false;
        }

        $this->saldo += $jumlah;
        $this->riwayatTransaksi[] = "Setor tunai +{$jumlah} (Saldo: {$this->saldo})";

        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            $this->riwayatTransaksi[] = "Gagal tarik {$jumlah}: saldo tidak mencukupi atau jumlah tidak valid";
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayatTransaksi[] = "Tarik tunai -{$jumlah} (Saldo: {$this->saldo})";

        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            $this->riwayatTransaksi[] = "Gagal transfer {$jumlah} ke {$tujuan->nomor}";
            return false;
        }

        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;

        $this->riwayatTransaksi[] = "Transfer -{$jumlah} ke rekening {$tujuan->nomor} ({$tujuan->pemilik})";
        $tujuan->riwayatTransaksi[] = "Terima transfer +{$jumlah} dari rekening {$this->nomor} ({$this->pemilik})";

        return true;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    /** @return array<int, string> */
    public function getRiwayat(): array
    {
        return $this->riwayatTransaksi;
    }
}
