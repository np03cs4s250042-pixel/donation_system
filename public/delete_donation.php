<?php
require "../includes/init.php";
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM donations WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: donations.php");
exit;
