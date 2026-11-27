<?php

interface KontrakPresenterJadwal
{
    public function tampilkanJadwal(): string;

    public function tampilkanFormJadwal(?int $id = null): string;

    public function tambahJadwal(int $kandidatId, string $tanggal, string $waktu): void;

    public function ubahJadwal(int $id, int $kandidatId, string $tanggal, string $waktu): void;

    public function hapusJadwal(int $id): void;
}
