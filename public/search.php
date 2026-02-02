<?php
$pageTitle = 'Search Donors';
require "../includes/init.php";
require "../includes/header.php";

$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$amount_min = isset($_GET['amount_min']) ? (float)$_GET['amount_min'] : null;
$amount_max = isset($_GET['amount_max']) ? (float)$_GET['amount_max'] : null;
$date_from = isset($_GET['date_from']) ? trim($_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? trim($_GET['date_to']) : '';
$name_q = isset($_GET['name']) ? trim($_GET['name']) : '';

$results = [];
$searched = $location !== '' || (isset($_GET['amount_min']) && $_GET['amount_min'] !== '') || (isset($_GET['amount_max']) && $_GET['amount_max'] !== '') || $date_from !== '' || $date_to !== '' || $name_q !== '';

if ($searched) {
    $conditions = ["1=1"];
    $params = [];
    if ($name_q !== '') { $conditions[] = "dr.name LIKE ?"; $params[] = '%'.$name_q.'%'; }
    if ($location !== '') { $conditions[] = "dr.location LIKE ?"; $params[] = '%'.$location.'%'; }
    if ($date_from !== '') { $conditions[] = "dn.donation_date >= ?"; $params[] = $date_from; }
    if ($date_to !== '') { $conditions[] = "dn.donation_date <= ?"; $params[] = $date_to; }
    $where = implode(" AND ", $conditions);
    $sql = "SELECT dr.id, dr.name, dr.email, dr.phone, dr.location,
            COALESCE(SUM(dn.amount), 0) AS total_donated, COUNT(dn.id) AS donation_count
            FROM donors dr
            LEFT JOIN donations dn ON dr.id = dn.donor_id
            WHERE $where
            GROUP BY dr.id";
    $havings = [];
    if ($amount_min !== null && $amount_min > 0) { $havings[] = "total_donated >= ?"; $params[] = $amount_min; }
    if ($amount_max !== null && $amount_max > 0) { $havings[] = "total_donated <= ?"; $params[] = $amount_max; }
    if (!empty($havings)) $sql .= " HAVING " . implode(" AND ", $havings);
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<h2>Search Donors</h2>
<p>Search by name, location, amount range, or date range.</p>

<form method="get" class="search-form">
    <label>Name <input type="text" name="name" value="<?= e($name_q) ?>" placeholder="Donor name"></label>
    <label>Location <input type="text" name="location" value="<?= e($location) ?>" placeholder="City, region"></label>
    <label>Amount min ($) <input type="number" name="amount_min" step="0.01" min="0" value="<?= $amount_min !== null ? e($amount_min) : '' ?>" placeholder="0"></label>
    <label>Amount max ($) <input type="number" name="amount_max" step="0.01" min="0" value="<?= $amount_max !== null ? e($amount_max) : '' ?>" placeholder="Any"></label>
    <label>Date from <input type="date" name="date_from" value="<?= e($date_from) ?>"></label>
    <label>Date to <input type="date" name="date_to" value="<?= e($date_to) ?>"></label>
    <button type="submit" class="btn btn-primary">Search</button>
    <a href="search.php" class="btn btn-secondary">Clear</a>
</form>

<?php if ($searched): ?>
<h3>Results (<?= count($results) ?>)</h3>
<table class="data-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Location</th>
            <th>Total Donated</th>
            <th>Donations</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($results as $r): ?>
        <tr>
            <td><?= e($r['name']) ?></td>
            <td><?= e($r['email']) ?></td>
            <td><?= e($r['location'] ?? '–') ?></td>
            <td>$<?= e(number_format($r['total_donated'], 2)) ?></td>
            <td><?= (int)$r['donation_count'] ?></td>
            <td><a href="edit_donor.php?id=<?= (int)$r['id'] ?>">Edit</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<div class="live-search-box">
    <h3>Quick search by name</h3>
    <input type="text" id="liveSearchInput" placeholder="Type donor name..." onkeyup="liveSearch(this.value)">
    <div id="searchResult"></div>
</div>

<?php require "../includes/footer.php"; ?>
