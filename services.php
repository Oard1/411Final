<?php include 'db.php'; include 'navbar.php'; ?>

<?php
// DELETE (with protection for Invoice)
if(isset($_GET['delete'])){
$id = $_GET['delete'];

// Check if invoice exists (1:1 relationship)
$check = $conn->query("SELECT * FROM Invoice WHERE RequestID=$id");

if($check->num_rows > 0){
    echo "<p style='color:red;'>Cannot delete: This service request has an invoice</p>";
} else {
    $conn->query("DELETE FROM ServiceRequest WHERE RequestID=$id");
}
}

// GET DATA FOR EDIT
$edit = null;
if(isset($_GET['edit'])){
$edit = $conn->query("SELECT * FROM ServiceRequest WHERE RequestID={$_GET['edit']}")->fetch_assoc();
}

// UPDATE
if(isset($_POST['update'])){
$tech = empty($_POST['tech']) ? "NULL" : $_POST['tech'];

$conn->query("UPDATE ServiceRequest SET
CustomerID=$_POST[customer],
DeviceID=$_POST[device],
TechnicianID=$tech,
Status='$_POST[status]',
ProblemDescription='$_POST[problem]',
RequestDate='$_POST[requestDate]',
CompletedDate=" . (empty($_POST['completedDate']) ? "NULL" : "'".$_POST['completedDate']."'") . ",
Priority='$_POST[priority]'
WHERE RequestID=$_POST[id]");
}

// CREATE
if(isset($_POST['add'])){
$tech = empty($_POST['tech']) ? "NULL" : $_POST['tech'];

$conn->query("INSERT INTO ServiceRequest
(CustomerID,DeviceID,TechnicianID,Status,ProblemDescription,RequestDate,CompletedDate,Priority)
VALUES (
$_POST[customer],
$_POST[device],
$tech,
'$_POST[status]',
'$_POST[problem]',
'$_POST[requestDate]',
" . (empty($_POST['completedDate']) ? "NULL" : "'".$_POST['completedDate']."'") . ",
'$_POST[priority]'
)");
}
?>

<h2>Service Requests</h2>

<!-- FORM -->
<form method="POST">

<input type="hidden" name="id" value="<?= $edit['RequestID'] ?? '' ?>">

<select name="customer" id="customer" required onchange="loadDevices()">
<?php
$c=$conn->query("SELECT * FROM Customer");
while($row=$c->fetch_assoc()){
$selected = ($edit && $edit['CustomerID']==$row['CustomerID']) ? "selected" : "";
echo "<option value='{$row['CustomerID']}' $selected>{$row['Name']}</option>";
}
?>
</select>

<select name="device" id="device" required>
<option>Loading...</option>
</select>

<select name="tech">
<option value="">None</option>
<?php
$t=$conn->query("SELECT * FROM Technician");
while($row=$t->fetch_assoc()){
$selected = ($edit && $edit['TechnicianID']==$row['TechnicianID']) ? "selected" : "";
echo "<option value='{$row['TechnicianID']}' $selected>{$row['Name']}</option>";
}
?>
</select>

<br><br>

<input name="status" value="<?= $edit['Status'] ?? '' ?>" placeholder="Status" required>
<input name="problem" value="<?= $edit['ProblemDescription'] ?? '' ?>" placeholder="Problem" required>
<input type="date" name="requestDate" value="<?= $edit['RequestDate'] ?? '' ?>" required>
<input type="date" name="completedDate" value="<?= $edit['CompletedDate'] ?? '' ?>">
<input name="priority" value="<?= $edit['Priority'] ?? '' ?>" placeholder="Priority" required>

<br><br>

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
<th>Device</th>
<th>Technician</th>
<th>Status</th>
<th>Problem</th>
<th>Date</th>
<th>Priority</th>
<th>Actions</th>
</tr>

<?php
$q="SELECT sr.RequestID, c.Name AS Customer, d.Model AS Device, t.Name AS Technician,
sr.Status, sr.ProblemDescription, sr.RequestDate, sr.Priority
FROM ServiceRequest sr
JOIN Customer c ON sr.CustomerID=c.CustomerID
JOIN Device d ON sr.DeviceID=d.DeviceID
LEFT JOIN Technician t ON sr.TechnicianID=t.TechnicianID";

$r=$conn->query($q);

while($row=$r->fetch_assoc()){
echo "<tr>
<td>{$row['RequestID']}</td>
<td>{$row['Customer']}</td>
<td>{$row['Device']}</td>
<td>{$row['Technician']}</td>
<td>{$row['Status']}</td>
<td>{$row['ProblemDescription']}</td>
<td>{$row['RequestDate']}</td>
<td>{$row['Priority']}</td>
<td>
<a href='?edit={$row['RequestID']}'>Edit</a> |
<a href='?delete={$row['RequestID']}' onclick=\"return confirm('Delete this request?')\">Delete</a>
</td>
</tr>";
}
?>
</table>

<script>
function loadDevices(selectedDevice = null){
    var customerID = document.getElementById("customer").value;

    let url = "getDevices.php?customer=" + customerID;

    if(selectedDevice){
        url += "&selected=" + selectedDevice;
    }

    fetch(url)
    .then(response => response.text())
    .then(data => {
        document.getElementById("device").innerHTML = data;
    });
}

// 🔥 THIS is the key for EDIT MODE
window.onload = function(){
    <?php if($edit): ?>
        loadDevices(<?= $edit['DeviceID'] ?>);
    <?php else: ?>
        loadDevices();
    <?php endif; ?>
}
</script>