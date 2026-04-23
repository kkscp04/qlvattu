<?php
require_once __DIR__ . '/../../bootstrap.php';

$id = $_GET['id'];

$conn->query("DELETE FROM vat_tu WHERE id = $id");

header("Location: index.php");
exit();
