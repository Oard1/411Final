<?php include 'db.php'; include 'navbar.php'; ?>

<h2>TechFix Dashboard</h2>

<?php
$c = $conn->query("SELECT COUNT(*) AS total FROM Customer")->fetch_assoc();
$s = $conn->query("SELECT COUNT(*) AS total FROM ServiceRequest")->fetch_assoc();
$r = $conn->query("SELECT SUM(TotalAmount) AS total FROM Invoice")->fetch_assoc();
?>

<p>Total Customers: <?= $c['total'] ?></p>
<p>Total Requests: <?= $s['total'] ?></p>
<p>Total Revenue: $<?= number_format($r['total'],2) ?></p>