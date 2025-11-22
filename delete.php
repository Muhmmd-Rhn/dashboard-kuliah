<?php
// Handler delete dosen
include_once __DIR__ . '/../../Fungsi PHP/dosen_functions.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) deleteDosen($id);
header('Location: ../../index.php'); exit;
?>
