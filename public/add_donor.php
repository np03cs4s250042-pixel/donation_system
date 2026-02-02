<?php
$pageTitle = 'Add Donor';
require "../includes/init.php";
require "../includes/header.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO donors (name, email, phone, location) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        trim($_POST['name'] ?? ''),
        trim($_POST['email'] ?? ''),
        trim($_POST['phone'] ?? '') ?: null,
        trim($_POST['location'] ?? '') ?: null
    ]);
    header("Location: donors.php");
    exit;
}
?>

<h2>Add Donor</h2>
<form method="post" class="crud-form">
    <label>Name <input type="text" name="name" required></label>
    <label>Email <input type="email" name="email" required></label>
    <label>Phone <input type="text" name="phone" placeholder="Optional"></label>
    <label>Location <input type="text" name="location" placeholder="City, State/Country"></label>
    <button type="submit" class="btn btn-primary">Save Donor</button>
    <a href="donors.php" class="btn btn-secondary">Cancel</a>
</form>
<?php require "../includes/footer.php"; ?>
