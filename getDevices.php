<?php
include 'db.php';

$customerID = $_GET['customer'];
$selectedDevice = isset($_GET['selected']) ? $_GET['selected'] : null;

$result = $conn->query("SELECT * FROM Device WHERE CustomerID = $customerID");

while($row = $result->fetch_assoc()){
    $selected = ($selectedDevice == $row['DeviceID']) ? "selected" : "";
    echo "<option value='{$row['DeviceID']}' $selected>{$row['Model']}</option>";
}
?>