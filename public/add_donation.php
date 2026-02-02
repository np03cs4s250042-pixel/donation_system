<?php
$pageTitle = 'Add Donation';
require "../includes/init.php";
require "../includes/header.php";

$donors = $pdo->query("SELECT id, name, email FROM donors ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donor_id = (int)($_POST['donor_id'] ?? 0);
    if (!$donor_id) {
        $err = 'Please select or add a donor.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO donations (donor_id, amount, donation_date, note) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $donor_id,
            (float)($_POST['amount'] ?? 0),
            $_POST['date'] ?? date('Y-m-d'),
            trim($_POST['note'] ?? '') ?: null
        ]);
        header("Location: donations.php");
        exit;
    }
}
?>

<h2>Add Donation</h2>
<p class="hint">Enter donor email and tab out to auto-fill, or select a donor below.</p>

<form method="post" class="crud-form" id="donationForm">
    <label>Donor email (tab to auto-fill)
        <input type="text" id="donor_email_lookup" placeholder="Type email and tab" autocomplete="off">
    </label>
    <div id="donor_autofill_fields" style="display:none;">
        <input type="hidden" name="donor_id" id="donor_id" value="">
        <p class="autofill-info">Filled: <span id="autofill_name"></span>, <span id="autofill_email"></span>, <span id="autofill_location"></span></p>
    </div>
    <label>Or select donor
        <select id="donor_select">
            <option value="">-- Select donor --</option>
            <?php foreach ($donors as $d): ?>
                <option value="<?= (int)$d['id'] ?>"><?= e($d['name']) ?> (<?= e($d['email']) ?>)</option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Amount ($) <input type="number" name="amount" step="0.01" min="0.01" required></label>
    <label>Date <input type="date" name="date" value="<?= e(date('Y-m-d')) ?>" required></label>
    <label>Note <input type="text" name="note" placeholder="Optional"></label>
    <button type="submit" class="btn btn-primary">Add Donation</button>
    <a href="donations.php" class="btn btn-secondary">Cancel</a>
</form>

<script>
(function() {
    var emailLookup = document.getElementById('donor_email_lookup');
    var donorSelect = document.getElementById('donor_select');
    var autofillBox = document.getElementById('donor_autofill_fields');
    var donorIdInput = document.getElementById('donor_id');

    function byId(id) { return document.getElementById(id); }

    emailLookup.addEventListener('blur', function() {
        var email = this.value.trim();
        if (!email) {
            autofillBox.style.display = 'none';
            donorIdInput.value = '';
            donorSelect.value = '';
            return;
        }
        fetch('ajax_get_donor.php?email=' + encodeURIComponent(email))
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.id) {
                    donorIdInput.value = data.id;
                    donorSelect.value = data.id;
                    byId('autofill_name').textContent = data.name || '';
                    byId('autofill_email').textContent = data.email || '';
                    byId('autofill_location').textContent = data.location || '–';
                    autofillBox.style.display = 'block';
                } else {
                    autofillBox.style.display = 'none';
                    donorIdInput.value = '';
                    donorSelect.value = '';
                }
            })
            .catch(function() {
                autofillBox.style.display = 'none';
                donorIdInput.value = '';
            });
    });

    donorSelect.addEventListener('change', function() {
        if (this.value) {
            donorIdInput.value = this.value;
            var opt = donorSelect.options[donorSelect.selectedIndex];
            var m = opt.text.match(/\(([^)]+)\)/);
            if (m) emailLookup.value = m[1];
            autofillBox.style.display = 'block';
            byId('autofill_name').textContent = opt.text.replace(/\s*\([^)]+\)$/, '');
            byId('autofill_email').textContent = m ? m[1] : '';
            byId('autofill_location').textContent = '–';
        } else {
            donorIdInput.value = '';
            autofillBox.style.display = 'none';
        }
    });

    document.getElementById('donationForm').addEventListener('submit', function() {
        var id = donorIdInput.value || donorSelect.value;
        if (!id) {
            alert('Please select a donor or enter a valid donor email.');
            return false;
        }
        if (!donorIdInput.value) donorIdInput.value = donorSelect.value;
        return true;
    });
})();
</script>
<?php require "../includes/footer.php"; ?>
