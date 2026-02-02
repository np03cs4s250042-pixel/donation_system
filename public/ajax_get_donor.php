<?php
require "../includes/init.php";
header('Content-Type: application/json');

$email = isset($_GET['email']) ? trim($_GET['email']) : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($email) {
    $stmt = $pdo->prepare("SELECT id, name, email, phone, location FROM donors WHERE email = ?");
    $stmt->execute([$email]);
} elseif ($id) {
    $stmt = $pdo->prepare("SELECT id, name, email, phone, location FROM donors WHERE id = ?");
    $stmt->execute([$id]);
} else {
    echo json_encode([]);
    exit;
}

$donor = $stmt->fetch(PDO::FETCH_ASSOC);
if ($donor) {
    echo json_encode([
        'id' => (int)$donor['id'],
        'name' => $donor['name'],
        'email' => $donor['email'],
        'phone' => $donor['phone'] ?? '',
        'location' => $donor['location'] ?? ''
    ]);
} else {
    echo json_encode([]);
}
