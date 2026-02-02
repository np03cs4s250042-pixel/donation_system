<?php
$pageTitle = 'Donors';
require "../includes/init.php";
require "../includes/header.php";

$donors = $pdo->query("
    SELECT d.*, COALESCE(SUM(dn.amount), 0) AS total_donated, COUNT(dn.id) AS donation_count
    FROM donors d
    LEFT JOIN donations dn ON d.id = dn.donor_id
    GROUP BY d.id
    ORDER BY d.name
")->fetchAll();
?>

<h2>Donors</h2>
<p><a href="add_donor.php" class="btn btn-primary">+ Add Donor</a></p>

<table class="data-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Location</th>
            <th>Total Donated</th>
            <th>Donations</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($donors as $d): ?>
        <tr>
            <td><?= e($d['name']) ?></td>
            <td><?= e($d['email']) ?></td>
            <td><?= e($d['phone'] ?? '–') ?></td>
            <td><?= e($d['location'] ?? '–') ?></td>
            <td>$<?= e(number_format($d['total_donated'], 2)) ?></td>
            <td><?= (int)$d['donation_count'] ?></td>
            <td>
                <a href="edit_donor.php?id=<?= (int)$d['id'] ?>">Edit</a>
                |
                <a href="delete_donor.php?id=<?= (int)$d['id'] ?>" onclick="return confirm('Delete this donor and all their donations?');">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require "../includes/footer.php"; ?>
