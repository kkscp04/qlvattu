<?php
require_once __DIR__ . '/../../bootstrap.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("DELETE FROM chi_tiet_don_hang WHERE don_hang_id = $id");
    $conn->query("DELETE FROM don_hang WHERE id = $id");
}
header("Location: index.php");
exit;