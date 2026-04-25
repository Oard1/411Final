<?php include 'db.php'; include 'navbar.php'; ?>

<?php
if(isset($_POST['add'])){
$conn->query("INSERT INTO Technician(Name,Specialty)
VALUES('$_POST[name]','$_POST[specialty]')");
}

if(isset($_GET['delete'])){
$conn->query("DELETE FROM Technician WHERE TechnicianID={$_GET['delete']}");
}
?>

<h2>Technicians</h2>

<form method="POST">
<input name="name" placeholder="Name">
<input name="specialty" placeholder="Specialty">
<button name="add">Add</button>
</form>

<table border="1">
<?php
$r=$conn->query("SELECT * FROM Technician");
while($row=$r->fetch_assoc()){
echo "<tr>
<td>{$row['Name']}</td>
<td>{$row['Specialty']}</td>
<td><a href='?delete={$row['TechnicianID']}'>Delete</a></td>
</tr>";
}
?>
</table>