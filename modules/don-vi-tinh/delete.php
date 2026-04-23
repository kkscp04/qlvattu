<?php
require_once __DIR__ . '/../../bootstrap.php';

$id = $_GET['id'];
$conn->query("DELETE FROM don_vi_tinh WHERE id=$id");

header("Location: index.php");
?>
