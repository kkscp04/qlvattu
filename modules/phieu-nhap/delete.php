<?php
require_once __DIR__ . '/../../bootstrap.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $sql_ct = "SELECT vat_tu_id, so_luong FROM chi_tiet_phieu_nhap WHERE phieu_nhap_id = $id";
    $rs = $conn->query($sql_ct);

    $conn->begin_transaction();
    try {
        while ($row = $rs->fetch_assoc()) {
            $vt_id = (int) $row['vat_tu_id'];
            $sl = (int) $row['so_luong'];
            $conn->query("UPDATE vat_tu SET so_luong = so_luong - $sl WHERE id = $vt_id");
        }

        $conn->query("DELETE FROM phieu_nhap WHERE id = $id");
        $conn->commit();
    } catch (Exception $e) {
        $conn->rollback();
    }
}

header('Location: index.php');
exit;
?>
