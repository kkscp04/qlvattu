<?php
require_once __DIR__ . '/../../bootstrap.php';

$id = $_GET['id'];

$check = $conn->query("SELECT * FROM loai_vat_tu WHERE danh_muc_id = $id");

if ($check->num_rows > 0) {
    echo "<script>
        alert('Không thể xóa! Danh mục đang chứa loại vật tư');
        window.location='index.php';
    </script>";
    exit;
}

$conn->query("DELETE FROM danh_muc WHERE id = $id");
header("Location: index.php");
exit;
