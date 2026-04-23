<?php
require_once __DIR__ . '/../../bootstrap.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $check = $conn->query("SELECT id FROM phieu_nhap WHERE nha_cung_cap_id = $id LIMIT 1");

    if ($check && $check->num_rows > 0) {
        echo "<script>alert('Khong the xoa nha cung cap nay vi dang duoc lien ket voi phieu nhap.'); window.location.href='index.php';</script>";
        exit;
    }

    $conn->query("DELETE FROM nha_cung_cap WHERE id = $id");
}

header('Location: index.php');
exit;
?>
