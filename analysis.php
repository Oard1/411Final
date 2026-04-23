<?php include 'db.php'; ?>
<?php include 'navbar.php'; ?>

<h2>Data Analysis</h2>

<h3>1. Total Revenue</h3>
<?php
$res = $conn->query("SELECT SUM(TotalAmount) AS total FROM Invoice")->fetch_assoc();
echo "$" . number_format($res['total'], 2);
?>

<h3>2. Repairs Per Day</h3>
<?php
$result = $conn->query("
SELECT RequestDate, COUNT(*) AS count
FROM ServiceRequest
GROUP BY RequestDate
");

while($row = $result->fetch_assoc()) {
    echo $row['RequestDate'] . " : " . $row['count'] . "<br>";
}
?>

<h3>3. Most Common Device Type</h3>
<?php
$result = $conn->query("
SELECT Type, COUNT(*) AS count
FROM Device
GROUP BY Type
ORDER BY count DESC
");

while($row = $result->fetch_assoc()) {
    echo $row['Type'] . " : " . $row['count'] . "<br>";
}
?>

<h3>4. Top Customers by Requests</h3>
<?php
$result = $conn->query("
SELECT c.Name, COUNT(*) AS total
FROM ServiceRequest sr
JOIN Customer c ON sr.CustomerID = c.CustomerID
GROUP BY c.Name
ORDER BY total DESC
");

while($row = $result->fetch_assoc()) {
    echo $row['Name'] . " : " . $row['total'] . "<br>";
}
?>

<h3>5. Inventory Usage</h3>
<?php
$result = $conn->query("
SELECT i.Name, SUM(sp.Quantity) AS used
FROM ServicePart sp
JOIN InventoryItem i ON sp.ItemID = i.ItemID
GROUP BY i.Name
");

while($row = $result->fetch_assoc()) {
    echo $row['Name'] . " : " . $row['used'] . "<br>";
}
?>