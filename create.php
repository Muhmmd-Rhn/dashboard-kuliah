<?php
// Handler create dosen
session_start();
include_once __DIR__ . '/../../Fungsi PHP/dosen_functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { 
    header('Location: ../../index.php?tab=dosen'); 
    exit; 
}

$id_dosen = isset($_POST['id_dosen']) ? (int)$_POST['id_dosen'] : 0;
$nama = trim($_POST['nama_dosen'] ?? '');
$tab = $_POST['tab'] ?? 'dosen';

if ($id_dosen <= 0 || empty($nama)) {
    $_SESSION['error'] = 'ID Dosen dan Nama Dosen harus diisi!';
    header('Location: ../../forms/form_dosen.php?action=add&tab=' . urlencode($tab));
    exit;
}

$result = createDosen($id_dosen, $nama);

if (is_array($result) && !$result['success']) {
    $_SESSION['error'] = $result['error'];
    header('Location: ../../forms/form_dosen.php?action=add&tab=' . urlencode($tab));
    exit;
} else if ($result === false) {
    $_SESSION['error'] = 'Gagal menambahkan dosen. ID Dosen mungkin sudah digunakan.';
    header('Location: ../../forms/form_dosen.php?action=add&tab=' . urlencode($tab));
    exit;
}

$_SESSION['success'] = 'Dosen berhasil ditambahkan!';
header('Location: ../../index.php?tab=' . urlencode($tab));
exit;
?>
