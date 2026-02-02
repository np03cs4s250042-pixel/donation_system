<?php
require "../includes/init.php";
header('Content-Type: text/html; charset=utf-8');

if (!isset($_GET['q']) || trim($_GET['q']) === '') {
    exit;
}

$q = '%' . trim($_GET['q']) . '%';
$stmt = $pdo->prepare("SELECT id, name, email, location FROM donors WHERE name LIKE ? OR email LIKE ? OR location LIKE ? ORDER BY name LIMIT 10");
$stmt->execute([$q, $q, $q]);

foreach ($stmt as $donor) {
    $loc = isset($donor['location']) && $donor['location'] !== '' ? ' – ' . e($donor['location']) : '';
    echo '<p class="live-search-item"><a href="edit_donor.php?id=' . (int)$donor['id'] . '">' . e($donor['name']) . ' (' . e($donor['email']) . ')' . $loc . '</a></p>';
}
