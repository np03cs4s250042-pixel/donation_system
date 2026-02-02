<?php
$pageTitle = 'Edit Donor';
require "../includes/init.php";
require "../includes/header.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header("Location: donors.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM donors WHERE id = ?");
$stmt->execute([$id]);
$donor = $stmt->fetch();
if (!$donor) { header("Location: donors.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE donors SET name=?, email=?, phone=?, location=? WHERE id=?");
    $stmt->execute([
        trim($_POST['name'] ?? ''),
        trim($_POST['email'] ?? ''),
        trim($_POST['phone'] ?? '') ?: null,
        trim($_POST['location'] ?? '') ?: null,
        $id
    ]);
    header("Location: donors.php");
    exit;
}
?>

<h2>Edit Donor</h2>
<form method="post" class="crud-form">
    <label>Name <input type="text" name="name" value="<?= e($donor['name']) ?>" required></label>
    <label>Email <input type="email" name="email" value="<?= e($donor['email']) ?>" required></label>
    <label>Phone <input type="text" name="phone" value="<?= e($donor['phone'] ?? '') ?>"></label>
    <label>Location <input type="text" name="location" value="<?= e($donor['location'] ?? '') ?>"></label>
    <button type="submit" class="btn btn-primary">Update Donor</button>
    <a href="donors.php" class="btn btn-secondary">Cancel</a>
</form>
<?php require "../includes/footer.php"; ?>
