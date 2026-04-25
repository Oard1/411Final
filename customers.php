<?php include 'db.php'; include 'navbar.php'; ?>

<?php
if(isset($_POST['add'])){
$conn->query("INSERT INTO Customer(Name,Phone,Email)
VALUES('$_POST[name]','$_POST[phone]','$_POST[email]')");
}

if(isset($_GET['delete'])){
$conn->query("DELETE FROM Customer WHERE CustomerID={$_GET['delete']}");
}

if(isset($_POST['update'])){
$conn->query("UPDATE Customer SET
Name='$_POST[name]', Phone='$_POST[phone]', Email='$_POST[email]'
WHERE CustomerID=$_POST[id]");
}

$edit=null;
if(isset($_GET['edit'])){
$edit=$conn->query("SELECT * FROM Customer WHERE CustomerID={$_GET['edit']}")->fetch_assoc();
}
?>

<h2>Customers</h2>

<form method="POST">
<input type="hidden" name="id" value="<?= $edit['CustomerID'] ?? '' ?>">
<input name="name" placeholder="Name" value="<?= $edit['Name'] ?? '' ?>">
<input name="phone" placeholder="Phone" value="<?= $edit['Phone'] ?? '' ?>">
<input name="email" placeholder="Email" value="<?= $edit['Email'] ?? '' ?>">

<?php if($edit): ?>
<button name="update">Update</button>
<?php else: ?>
<button name="add">Add</button>
<?php endif; ?>
</form>

<table border="1">
<tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Actions</th></tr>

<?php
$res=$conn->query("SELECT * FROM Customer");
while($row=$res->fetch_assoc()){
echo "<tr>
<td>{$row['CustomerID']}</td>
<td>{$row['Name']}</td>
<td>{$row['Phone']}</td>
<td>{$row['Email']}</td>
<td>
<a href='?edit={$row['CustomerID']}'>Edit</a>
<a href='?delete={$row['CustomerID']}'>Delete</a>
</td></tr>";
}
?>
</table>