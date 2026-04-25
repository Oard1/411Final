<?php include 'db.php'; include 'navbar.php'; ?>

<?php
// ADD DEVICE
if(isset($_POST['add'])){
$conn->query("INSERT INTO Device(CustomerID,Type,Brand,Model,SerialNumber,`Condition`)
VALUES($_POST[customer],'$_POST[type]','$_POST[brand]','$_POST[model]',
'$_POST[serial]','$_POST[condition]')");
}

// DELETE DEVICE (WITH PROTECTION)
if(isset($_GET['delete'])){
$id = $_GET['delete'];

$check = $conn->query("SELECT * FROM ServiceRequest WHERE DeviceID=$id");

if($check->num_rows > 0){
    echo "<p style='color:red;'>Cannot delete: Device is used in Service Requests</p>";
} else {
    $conn->query("DELETE FROM Device WHERE DeviceID=$id");
}
}

// GET DATA FOR EDIT
$edit = null;
if(isset($_GET['edit'])){
$edit = $conn->query("SELECT * FROM Device WHERE DeviceID={$_GET['edit']}")->fetch_assoc();
}

// UPDATE DEVICE
if(isset($_POST['update'])){
$conn->query("UPDATE Device SET
Type='$_POST[type]',
Brand='$_POST[brand]',
Model='$_POST[model]',
SerialNumber='$_POST[serial]',
`Condition`='$_POST[condition]'
WHERE DeviceID=$_POST[id]");
}
?>

<h2>Devices</h2>

<!-- FORM -->
<form method="POST">

<input type="hidden" name="id" value="<?= $edit['DeviceID'] ?? '' ?>">

<select name="customer" required>
<?php
$c=$conn->query("SELECT * FROM Customer");
while($row=$c->fetch_assoc()){
$selected = ($edit && $edit['CustomerID'] == $row['CustomerID']) ? "selected" : "";
echo "<option value='{$row['CustomerID']}' $selected>{$row['Name']}</option>";
}
?>
</select>

<input name="type" placeholder="Type" value="<?= $edit['Type'] ?? '' ?>" required>
<input name="brand" placeholder="Brand" value="<?= $edit['Brand'] ?? '' ?>" required>
<input name="model" placeholder="Model" value="<?= $edit['Model'] ?? '' ?>" required>
<input name="serial" placeholder="Serial Number" value="<?= $edit['SerialNumber'] ?? '' ?>" required>
<input name="condition" placeholder="Condition" value="<?= $edit['Condition'] ?? '' ?>" required>

<?php if($edit): ?>
<button name="update">Update</button>
<?php else: ?>
<button name="add">Add</button>
<?php endif; ?>

</form>

<br>

<!-- TABLE -->
<table border="1">
<tr>
<th>ID</th>
<th>Customer</th>
<th>Type</th>
<th>Brand</th>
<th>Model</th>
<th>Serial</th>
<th>Condition</th>
<th>Actions</th>
</tr>

<?php
$q="SELECT d.DeviceID, d.CustomerID, d.Type, d.Brand, d.Model, d.SerialNumber, d.`Condition`, c.Name
FROM Device d
JOIN Customer c ON d.CustomerID=c.CustomerID";

$r=$conn->query($q);

while($row=$r->fetch_assoc()){
echo "<tr>
<td>{$row['DeviceID']}</td>
<td>{$row['Name']}</td>
<td>{$row['Type']}</td>
<td>{$row['Brand']}</td>
<td>{$row['Model']}</td>
<td>{$row['SerialNumber']}</td>
<td>{$row['Condition']}</td>
<td>
<a href='?edit={$row['DeviceID']}'>Edit</a> |
<a href='?delete={$row['DeviceID']}' onclick=\"return confirm('Delete this device?')\">Delete</a>
</td>
</tr>";
}
?>
</table>