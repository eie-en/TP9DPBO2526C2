<?php

class Jadwal
{
    private ?int $id;
    private int $kandidatId;
    private string $namaKandidat;
    private string $tanggal;
    private string $waktu;

    public function __construct(
        ?int $id,
        int $kandidatId,
        string $namaKandidat,
        string $tanggal,
        string $waktu
    ) {
        $this->id = $id;
        $this->kandidatId = $kandidatId;
        $this->namaKandidat = $namaKandidat;
        $this->tanggal = $tanggal;
        $this->waktu = $waktu;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getKandidatId(): int
    {
        return $this->kandidatId;
    }

    public function getNamaKandidat(): string
    {
        return $this->namaKandidat;
    }

    public function getTanggal(): string
    {
        return $this->tanggal;
    }

    public function getWaktu(): string
    {
        return $this->waktu;
    }

    public function setKandidatId(int $kandidatId): void
    {
        $this->kandidatId = $kandidatId;
    }

    public function setNamaKandidat(string $namaKandidat): void
    {
        $this->namaKandidat = $namaKandidat;
    }

    public function setTanggal(string $tanggal): void
    {
        $this->tanggal = $tanggal;
    }

    public function setWaktu(string $waktu): void
    {
        $this->waktu = $waktu;
    }
}
