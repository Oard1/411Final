<?php include 'db.php'; include 'navbar.php'; ?>

<h2>Analysis</h2>

<!-- 1. Total Revenue -->
<h3>1. Total Revenue</h3>
<?php
$r = $conn->query("SELECT SUM(TotalAmount) AS total FROM Invoice")->fetch_assoc();
echo "$" . number_format($r['total'], 2);
?>

<hr>

<!-- 2. Repairs Per Day -->
<h3>2. Repairs Per Day</h3>
<?php
$q = $conn->query("
SELECT RequestDate, COUNT(*) AS count 
FROM ServiceRequest 
GROUP BY RequestDate
");

while($row = $q->fetch_assoc()){
    echo $row['RequestDate'] . " : " . $row['count'] . "<br>";
}
?>

<hr>

<!-- 3. Most Common Device Type -->
<h3>3. Most Common Device Type</h3>
<?php
$q = $conn->query("
SELECT Type, COUNT(*) AS count 
FROM Device 
GROUP BY Type 
ORDER BY count DESC
");

while($row = $q->fetch_assoc()){
    echo $row['Type'] . " : " . $row['count'] . "<br>";
}
?>

<hr>

<!-- 4. Top Customers by Requests -->
<h3>4. Top Customers</h3>
<?php
$q = $conn->query("
SELECT c.Name, COUNT(*) AS total 
FROM ServiceRequest sr
JOIN Customer c ON sr.CustomerID = c.CustomerID
GROUP BY c.Name
ORDER BY total DESC
");

while($row = $q->fetch_assoc()){
    echo $row['Name'] . " : " . $row['total'] . "<br>";
}
?>

<hr>

<!-- 5. Inventory Usage -->
<h3>5. Inventory Usage</h3>
<?php
$q = $conn->query("
SELECT i.Name, SUM(sp.Quantity) AS used 
FROM ServicePart sp
JOIN InventoryItem i ON sp.ItemID = i.ItemID
GROUP BY i.Name
");

while($row = $q->fetch_assoc()){
    echo $row['Name'] . " : " . $row['used'] . "<br>";
}
?>