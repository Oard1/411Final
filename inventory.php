<?php include 'db.php'; include 'navbar.php'; ?>

<?php
if(isset($_POST['add'])){
$conn->query("INSERT INTO InventoryItem(Name,Category,Stock)
VALUES('$_POST[name]','$_POST[category]',$_POST[stock])");
}
?>

<h2>Inventory</h2>

<form method="POST">
<input name="name" placeholder="Item">
<input name="category" placeholder="Category">
<input name="stock" placeholder="Stock">
<button name="add">Add</button>
</form>

<?php
$r=$conn->query("SELECT * FROM InventoryItem");
while($row=$r->fetch_assoc()){
echo "{$row['Name']} ({$row['Stock']})<br>";
}
?>