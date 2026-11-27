<?php

require_once __DIR__.'/DB.php';
require_once __DIR__.'/KontrakModelJadwal.php';
require_once __DIR__.'/Jadwal.php';

class TabelJadwal extends DB implements KontrakModelJadwal
{
    public function __construct(
        string $host = 'localhost',
        string $db_name = 'mvp_kandidat_db',
        string $username = 'root',
        string $password = ''
    ) {
        parent::__construct($host, $db_name, $username, $password);
    }

    private function mapRowToJadwal(array $row): Jadwal
    {
        return new Jadwal(
            (int) $row['id'],
            (int) $row['kandidat'],
            $row['nama_kandidat'],
            $row['tanggal'],
            $row['waktu']
        );
    }

    public function getAllJadwal(): array
    {
        $query = 'SELECT j.id, j.kandidat, k.nama AS nama_kandidat, j.tanggal, j.waktu 
                  FROM `jadwal_interview` j 
                  JOIN `kandidat` k ON j.kandidat = k.id 
                  ORDER BY j.tanggal ASC, j.waktu ASC, j.id ASC';
        $this->executeQuery($query);
        $rows = $this->getAllResult();

        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->mapRowToJadwal($row);
        }

        return $list;
    }

    public function getJadwalById(int $id): ?Jadwal
    {
        $query = 'SELECT j.id, j.kandidat, k.nama AS nama_kandidat, j.tanggal, j.waktu 
                  FROM `jadwal_interview` j 
                  JOIN `kandidat` k ON j.kandidat = k.id 
                  WHERE j.id = :id LIMIT 1';
        $this->executeQuery($query, [':id' => $id]);
        $rows = $this->getAllResult();
        if (empty($rows)) {
            return null;
        }

        return $this->mapRowToJadwal($rows[0]);
    }

    public function getListKandidat(): array
    {
        $query = 'SELECT id, nama FROM `kandidat` ORDER BY nama ASC';
        $this->executeQuery($query);

        return $this->getAllResult();
    }

    public function addJadwal(int $kandidatId, string $tanggal, string $waktu): void
    {
        $query = 'INSERT INTO `jadwal_interview` (`kandidat`, `tanggal`, `waktu`) 
                  VALUES (:kandidat, :tanggal, :waktu)';
        $this->executeQuery($query, [
            ':kandidat' => $kandidatId,
            ':tanggal' => $tanggal,
            ':waktu' => $waktu,
        ]);
    }

    public function updateJadwal(int $id, int $kandidatId, string $tanggal, string $waktu): void
    {
        $query = 'UPDATE `jadwal_interview` 
                  SET `kandidat` = :kandidat, `tanggal` = :tanggal, `waktu` = :waktu 
                  WHERE `id` = :id';
        $this->executeQuery($query, [
            ':id' => $id,
            ':kandidat' => $kandidatId,
            ':tanggal' => $tanggal,
            ':waktu' => $waktu,
        ]);
    }

    public function deleteJadwal(int $id): void
    {
        $query = 'DELETE FROM `jadwal_interview` WHERE `id` = :id';
        $this->executeQuery($query, [':id' => $id]);
    }
}
