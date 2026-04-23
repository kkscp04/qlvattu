<?php
require_once __DIR__ . '/../../bootstrap.php';
if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
    
    // Check if customer exists
    $check = $conn->query("SELECT id FROM phieu_nhap WHERE khach_hang_id = $id");
    if($check->num_rows > 0){
        echo "<script>alert('Không thể xoá! Khách hàng này đã có phát sinh phiếu nhập.'); window.location='index.php';</script>";
        exit;
    }

    $conn->query("DELETE FROM khach_hang WHERE id = $id");
}
header("Location: index.php");
exit();
?>

