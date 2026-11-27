<?php

interface KontrakModelJadwal
{
    /**
     * Mengambil seluruh data jadwal interview sebagai array objek Jadwal.
     *
     * @return Jadwal[]
     */
    public function getAllJadwal(): array;

    /**
     * Mengambil satu data jadwal berdasarkan ID.
     */
    public function getJadwalById(int $id): ?Jadwal;

    /**
     * Mengambil daftar kandidat (id & nama) untuk pilihan di form.
     */
    public function getListKandidat(): array;

    public function addJadwal(int $kandidatId, string $tanggal, string $waktu): void;

    public function updateJadwal(int $id, int $kandidatId, string $tanggal, string $waktu): void;

    public function deleteJadwal(int $id): void;
}
