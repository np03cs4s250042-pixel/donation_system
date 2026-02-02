<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' – ' : '' ?>Donation System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <?= isset($extraHead) ? $extraHead : '' ?>
</head>
<body>
<header class="site-header">
    <h1>Donation & Charity Management System</h1>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="donors.php">Donors</a>
        <a href="donations.php">Donations</a>
        <a href="search.php">Search</a>
    </nav>
</header>
<main class="container">
