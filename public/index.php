<?php
$pageTitle = 'Dashboard';
require "../includes/init.php";
require "../includes/header.php";

$totalDonations = (int) $pdo->query("SELECT COUNT(*) FROM donations")->fetchColumn();
$totalAmount = (float) $pdo->query("SELECT COALESCE(SUM(amount), 0) FROM donations")->fetchColumn();
$totalDonors = (int) $pdo->query("SELECT COUNT(*) FROM donors")->fetchColumn();

$chartStmt = $pdo->query("
    SELECT DATE_FORMAT(donation_date, '%Y-%m') AS month, SUM(amount) AS total
    FROM donations
    WHERE donation_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(donation_date, '%Y-%m')
    ORDER BY month
");
$chartData = $chartStmt->fetchAll(PDO::FETCH_ASSOC);
if (!is_array($chartData)) {
    $chartData = [];
}

$recentDonors = $pdo->query("SELECT * FROM donors ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentDonations = $pdo->query("
    SELECT d.*, dr.name AS donor_name, dr.email AS donor_email
    FROM donations d
    JOIN donors dr ON d.donor_id = dr.id
    ORDER BY d.donation_date DESC, d.id DESC
    LIMIT 5
")->fetchAll();
?>

<section class="dashboard-stats">
    <div class="stat-card">
        <span class="stat-value"><?= e(number_format($totalDonors)) ?></span>
        <span class="stat-label">Donors</span>
    </div>
    <div class="stat-card">
        <span class="stat-value"><?= e(number_format($totalDonations)) ?></span>
        <span class="stat-label">Donations</span>
    </div>
    <div class="stat-card highlight">
        <span class="stat-value">$<?= e(number_format($totalAmount, 2)) ?></span>
        <span class="stat-label">Total Raised</span>
    </div>
</section>

<section class="chart-section">
    <h2>Total Donations by Month</h2>
    <div class="chart-wrapper">
        <canvas id="donationsChart" width="400" height="200"></canvas>
    </div>
</section>

<section class="recent-grid">
    <div class="recent-box">
        <h3>Recent Donors</h3>
        <table class="data-table">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Location</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($recentDonors)): ?>
                <tr><td colspan="4">No donors yet. <a href="add_donor.php">Add one</a>.</td></tr>
            <?php else: ?>
            <?php foreach ($recentDonors as $d): ?>
                <tr>
                    <td><?= e($d['name']) ?></td>
                    <td><?= e($d['email']) ?></td>
                    <td><?= e($d['location'] ?? '–') ?></td>
                    <td><a href="edit_donor.php?id=<?= (int)$d['id'] ?>">Edit</a></td>
                </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
        <a href="donors.php" class="btn-link">View all donors &raquo;</a>
    </div>
    <div class="recent-box">
        <h3>Recent Donations</h3>
        <table class="data-table">
            <thead>
                <tr><th>Donor</th><th>Amount</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($recentDonations)): ?>
                <tr><td colspan="4">No donations yet. <a href="add_donation.php">Add one</a>.</td></tr>
            <?php else: ?>
            <?php foreach ($recentDonations as $d): ?>
                <tr>
                    <td><?= e($d['donor_name']) ?></td>
                    <td>$<?= e(number_format($d['amount'], 2)) ?></td>
                    <td><?= e($d['donation_date']) ?></td>
                    <td><a href="edit_donation.php?id=<?= (int)$d['id'] ?>">Edit</a></td>
                </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
        <a href="donations.php" class="btn-link">View all donations &raquo;</a>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function() {
    var chartData = <?= json_encode($chartData ?? []) ?>;
    var labels = chartData.map(function(r) { return r.month; });
    var values = chartData.map(function(r) { return parseFloat(r.total) || 0; });
    var ctx = document.getElementById('donationsChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{ label: 'Total donations ($)', data: values, backgroundColor: 'rgba(40, 167, 69, 0.7)', borderColor: 'rgba(40, 167, 69, 1)', borderWidth: 1 }]
        },
        options: { responsive: true, maintainAspectRatio: true, scales: { y: { beginAtZero: true } } }
    });
})();
</script>
<?php require "../includes/footer.php"; ?>
