<?php
session_start();
include_once __DIR__ . '/../../Fungsi PHP/dosen_functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { 
    header('Location: ../../index.php?tab=dosen'); 
    exit; 
}

$old_id = isset($_POST['old_id_dosen']) ? (int)$_POST['old_id_dosen'] : 0;
$new_id = isset($_POST['id_dosen']) ? (int)$_POST['id_dosen'] : 0;
$nama = trim($_POST['nama_dosen'] ?? '');
$tab = $_POST['tab'] ?? 'dosen';

if ($old_id <= 0 || $new_id <= 0 || empty($nama)) {
    $_SESSION['error'] = 'ID Dosen dan Nama Dosen harus diisi!';
    header('Location: ../../forms/form_dosen.php?action=edit&id=' . urlencode($old_id) . '&tab=' . urlencode($tab));
    exit;
}

$result = updateDosen($old_id, $new_id, $nama);

if ($result) {
    $_SESSION['success'] = 'Data dosen berhasil diperbarui!';
} else {
    $_SESSION['error'] = 'Gagal memperbarui data dosen.';
}

header('Location: ../../index.php?tab=' . urlencode($tab)); 
exit;
?>
