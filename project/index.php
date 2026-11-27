<?php
require_once __DIR__.'/models/TabelKandidat.php';
require_once __DIR__.'/views/ViewKandidat.php';
require_once __DIR__.'/presenters/PresenterKandidat.php';

$model = new TabelKandidat('localhost', 'mvp_kandidat_db', 'root', '');
$view = new ViewKandidat();
$presenter = new PresenterKandidat($model, $view);

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // post kayak set, dia ngambil dan submit new data
    $action = $_POST['action'] ?? ''; // set action

    // set post untuk update sama add
    $id = (int) ($_POST['id'] ?? 0);

    $nama = $_POST['nama'] ?? '';
    $posisi = $_POST['posisi'] ?? '';
    $domisili = $_POST['domisili'] ?? '';
    $skor = (int) ($_POST['skorTes'] ?? 0);
    $pengalaman = (int) ($_POST['pengalamanTahun'] ?? 0);

    // action
    if ($action === 'tambah') {
        $presenter->tambahKandidat($nama, $posisi, $domisili, $skor, $pengalaman);
    } elseif ($action === 'ubah') {
        $presenter->ubahKandidat($id, $nama, $posisi, $domisili, $skor, $pengalaman);
    } elseif ($action === 'hapus') {
        $presenter->hapusKandidat($id);
    }

    header('Location: index.php');
    exit;
} else { // get, basically ngambil data yang udah ada di db
    $screen = $_GET['screen'] ?? 'list';
    // tombol add dan edit bakal direct ke screen form pengisian kandidat
    if ($screen === 'add') {
        echo $presenter->tampilkanFormKandidat();
    } elseif ($screen === 'edit' && isset($_GET['id'])) {
        echo $presenter->tampilkanFormKandidat((int) $_GET['id']);
    } else {
        // defaultnya nunjukkin tabel
        echo $presenter->tampilkanKandidat();
    }
}
?>

