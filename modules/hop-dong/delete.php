<?php
require_once __DIR__ . '/../../bootstrap.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $conn->begin_transaction();
    try {
        $conn->query("DELETE FROM chi_tiet_hop_dong WHERE hop_dong_id = $id");
        $conn->query("DELETE FROM hop_dong WHERE id = $id");
        $conn->commit();
    } catch (Exception $e) {
        $conn->rollback();
    }
}

header("Location: index.php");
exit;
?>