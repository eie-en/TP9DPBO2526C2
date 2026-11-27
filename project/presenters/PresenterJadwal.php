<?php

require_once __DIR__.'/KontrakPresenterJadwal.php';
require_once __DIR__.'/../models/KontrakModelJadwal.php';
require_once __DIR__.'/../views/KontrakView.php';

class PresenterJadwal implements KontrakPresenterJadwal
{
    private KontrakModelJadwal $model;
    private KontrakView $view;

    public function __construct(KontrakModelJadwal $model, KontrakView $view)
    {
        $this->model = $model;
        $this->view = $view;
    }

    private function buildRowHtml(int $no, Jadwal $jadwal): string
    {
        $id = (int) $jadwal->getId();
        $namaKandidat = htmlspecialchars($jadwal->getNamaKandidat());
        $tanggal = htmlspecialchars($jadwal->getTanggal());
        $waktu = htmlspecialchars($jadwal->getWaktu());

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$namaKandidat}</strong></td>
            <td>{$tanggal}</td>
            <td>{$waktu}</td>
            <td class='col-actions'>
                <a href='indexJadwal.php?screen=edit&id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='indexJadwal.php' style='display:inline;' onsubmit=\"return confirm('Hapus jadwal ini?')\">
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanJadwal(): string
    {
        $listJadwal = $this->model->getAllJadwal();
        $totalJadwal = count($listJadwal);

        $rowsHtml = '';
        if (empty($listJadwal)) {
            $rowsHtml = '<tr><td colspan="5" style="text-align:center;color:#6b7280;padding:24px;">Belum ada jadwal interview.</td></tr>';
        } else {
            $no = 1;
            foreach ($listJadwal as $jadwal) {
                $rowsHtml .= $this->buildRowHtml($no, $jadwal);
                ++$no;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalJadwal);
    }

    public function tampilkanFormJadwal(?int $id = null): string
    {
        $listKandidat = $this->model->getListKandidat();
        $selectedId = null;
        $formData = [];
        $title = 'Tambah Jadwal Interview';
        $action = 'tambah';

        if ($id !== null) {
            $jadwal = $this->model->getJadwalById($id);
            if ($jadwal === null) {
                header('Location: indexJadwal.php');
                exit;
            }

            $selectedId = $jadwal->getKandidatId();
            $title = 'Ubah Jadwal Interview';
            $action = 'ubah';
            $formData = [
                'id' => $jadwal->getId(),
                'tanggal' => $jadwal->getTanggal(),
                'waktu' => $jadwal->getWaktu(),
            ];
        }

        $optionsHtml = '<option value="">-- Pilih Kandidat --</option>';
        foreach ($listKandidat as $k) {
            $kId = (int) $k['id'];
            $kNama = htmlspecialchars($k['nama']);
            $selected = ($selectedId === $kId) ? 'selected' : '';
            $optionsHtml .= "<option value='{$kId}' {$selected}>{$kNama}</option>";
        }
        $formData['kandidatOptions'] = $optionsHtml;

        return $this->view->renderForm($title, $action, $formData);
    }

    public function tambahJadwal(int $kandidatId, string $tanggal, string $waktu): void
    {
        $this->model->addJadwal($kandidatId, $tanggal, $waktu);
    }

    public function ubahJadwal(int $id, int $kandidatId, string $tanggal, string $waktu): void
    {
        $this->model->updateJadwal($id, $kandidatId, $tanggal, $waktu);
    }

    public function hapusJadwal(int $id): void
    {
        $this->model->deleteJadwal($id);
    }
}
