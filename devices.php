<?php include 'db.php'; ?>
<?php include 'navbar.php'; ?>

<h2>Devices</h2>

<table border="1">
<tr>
    <th>ID</th><th>Type</th><th>Brand</th><th>Model</th><th>Customer</th>
</tr>

<?php
$query = "
SELECT Device.DeviceID, Device.Type, Device.Brand, Device.Model, Customer.Name
FROM Device
JOIN Customer ON Device.CustomerID = Customer.CustomerID
";

$result = $conn->query($query);

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['DeviceID']}</td>
        <td>{$row['Type']}</td>
        <td>{$row['Brand']}</td>
        <td>{$row['Model']}</td>
        <td>{$row['Name']}</td>
    </tr>";
}
?>
</table>