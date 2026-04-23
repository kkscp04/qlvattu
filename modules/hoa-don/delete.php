<?php
require_once __DIR__ . '/../../bootstrap.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) $conn->query("DELETE FROM hoadon WHERE maHDon = '$id'");

header("Location: index.php");
exit;