<?php

require_once __DIR__.'/models/TabelJadwal.php';
require_once __DIR__.'/views/ViewJadwal.php';
require_once __DIR__.'/presenters/PresenterJadwal.php';

$model = new TabelJadwal('localhost', 'mvp_kandidat_db', 'root', '');
$view = new ViewJadwal();
$presenter = new PresenterJadwal($model, $view);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    $id = (int) ($_POST['id'] ?? 0);
    $kandidatId = (int) ($_POST['kandidat'] ?? 0);
    $tanggal = $_POST['tanggal'] ?? '';
    $waktu = $_POST['waktu'] ?? '';

    if ($action === 'tambah') {
        $presenter->tambahJadwal($kandidatId, $tanggal, $waktu);
    } elseif ($action === 'ubah') {
        $presenter->ubahJadwal($id, $kandidatId, $tanggal, $waktu);
    } elseif ($action === 'hapus') {
        $presenter->hapusJadwal($id);
    }

    header('Location: indexJadwal.php');
    exit;
} else {
    $screen = $_GET['screen'] ?? 'list';
    if ($screen === 'add') {
        echo $presenter->tampilkanFormJadwal();
    } elseif ($screen === 'edit' && isset($_GET['id'])) {
        echo $presenter->tampilkanFormJadwal((int) $_GET['id']);
    } else {
        echo $presenter->tampilkanJadwal();
    }
}
