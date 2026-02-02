<?php
$pageTitle = 'Edit Donation';
require "../includes/init.php";
require "../includes/header.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header("Location: donations.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM donations WHERE id = ?");
$stmt->execute([$id]);
$donation = $stmt->fetch();
if (!$donation) { header("Location: donations.php"); exit; }

$donors = $pdo->query("SELECT id, name, email FROM donors ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE donations SET donor_id=?, amount=?, donation_date=?, note=? WHERE id=?");
    $stmt->execute([
        (int)($_POST['donor_id'] ?? 0),
        (float)($_POST['amount'] ?? 0),
        $_POST['date'] ?? date('Y-m-d'),
        trim($_POST['note'] ?? '') ?: null,
        $id
    ]);
    header("Location: donations.php");
    exit;
}
?>

<h2>Edit Donation</h2>
<form method="post" class="crud-form">
    <label>Donor
        <select name="donor_id" required>
            <?php foreach ($donors as $d): ?>
                <option value="<?= (int)$d['id'] ?>" <?= $d['id'] == $donation['donor_id'] ? 'selected' : '' ?>><?= e($d['name']) ?> (<?= e($d['email']) ?>)</option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Amount ($) <input type="number" name="amount" step="0.01" min="0.01" value="<?= e($donation['amount']) ?>" required></label>
    <label>Date <input type="date" name="date" value="<?= e($donation['donation_date']) ?>" required></label>
    <label>Note <input type="text" name="note" value="<?= e($donation['note'] ?? '') ?>"></label>
    <button type="submit" class="btn btn-primary">Update Donation</button>
    <a href="donations.php" class="btn btn-secondary">Cancel</a>
</form>
<?php require "../includes/footer.php"; ?>
