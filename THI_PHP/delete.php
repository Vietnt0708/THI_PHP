<?php
require 'db.php';

$id = $_GET['id'] ?? 0;
$id = (int)$id;

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM item_sale WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

header("Location: index.php");
exit;
