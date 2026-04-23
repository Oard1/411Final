<?php include 'db.php'; ?>
<?php include 'navbar.php'; ?>

<h2>TechFix Dashboard</h2>

<?php
$totalCustomers = $conn->query("SELECT COUNT(*) AS total FROM Customer")->fetch_assoc()['total'];
$totalRequests = $conn->query("SELECT COUNT(*) AS total FROM ServiceRequest")->fetch_assoc()['total'];
$totalRevenue = $conn->query("SELECT SUM(TotalAmount) AS total FROM Invoice")->fetch_assoc()['total'];
?>

<p>Total Customers: <?= $totalCustomers ?></p>
<p>Total Service Requests: <?= $totalRequests ?></p>
<p>Total Revenue: $<?= number_format($totalRevenue, 2) ?></p>