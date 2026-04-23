<?php include 'db.php'; ?>
<?php include 'navbar.php'; ?>

<h2>Customers</h2>

<table border="1">
<tr>
    <th>ID</th><th>Name</th><th>Phone</th><th>Email</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM Customer");

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['CustomerID']}</td>
        <td>{$row['Name']}</td>
        <td>{$row['Phone']}</td>
        <td>{$row['Email']}</td>
    </tr>";
}
?>
</table>