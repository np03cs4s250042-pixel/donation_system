<?php
$pageTitle = 'Donations';
require "../includes/init.php";
require "../includes/header.php";

$donations = $pdo->query("
    SELECT dn.*, dr.name AS donor_name, dr.email AS donor_email, dr.location AS donor_location
    FROM donations dn
    JOIN donors dr ON dn.donor_id = dr.id
    ORDER BY dn.donation_date DESC, dn.id DESC
")->fetchAll();
?>

<h2>Donations</h2>
<p><a href="add_donation.php" class="btn btn-primary">+ Add Donation</a></p>

<table class="data-table">
    <thead>
        <tr>
            <th>Donor</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Note</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($donations as $d): ?>
        <tr>
            <td><?= e($d['donor_name']) ?> <small>(<?= e($d['donor_email']) ?>)</small></td>
            <td>$<?= e(number_format($d['amount'], 2)) ?></td>
            <td><?= e($d['donation_date']) ?></td>
            <td><?= e($d['note'] ?? '–') ?></td>
            <td>
                <a href="edit_donation.php?id=<?= (int)$d['id'] ?>">Edit</a>
                |
                <a href="delete_donation.php?id=<?= (int)$d['id'] ?>" onclick="return confirm('Delete this donation?');">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require "../includes/footer.php"; ?>
