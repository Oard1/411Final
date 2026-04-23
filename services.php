<?php include 'db.php'; ?>
<?php include 'navbar.php'; ?>

<h2>Service Requests</h2>

<table border="1">
<tr>
    <th>ID</th><th>Customer</th><th>Technician</th><th>Status</th><th>Date</th>
</tr>

<?php
$query = "
SELECT sr.RequestID, c.Name AS Customer, t.Name AS Technician, sr.Status, sr.RequestDate
FROM ServiceRequest sr
JOIN Customer c ON sr.CustomerID = c.CustomerID
LEFT JOIN Technician t ON sr.TechnicianID = t.TechnicianID
";

$result = $conn->query($query);

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['RequestID']}</td>
        <td>{$row['Customer']}</td>
        <td>{$row['Technician']}</td>
        <td>{$row['Status']}</td>
        <td>{$row['RequestDate']}</td>
    </tr>";
}
?>
</table>