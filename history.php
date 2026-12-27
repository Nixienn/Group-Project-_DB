<?php include 'database.php'; ?>
<html>
<head><title>History</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Equipment History (Equipment_Hist)</h2>
<p>Every update or delete of an equipment saves its previous values here, with the date and time.</p>

<?php
$sql = "SELECT HistID, EquipmentID, SerialNumber, Model,
               ConditionStatus AS PreviousCondition, TypeID AS PreviousTypeID,
               ChangeType, ChangedAt, ChangedBy
        FROM Equipment_Hist ORDER BY HistID DESC";
$result = $conn->query($sql);
?>

<table border="1" cellpadding="4">
  <tr>
    <th>Hist ID</th>
    <th>Equipment ID</th>
    <th>Serial Number</th>
    <th>Model</th>
    <th>Previous Condition</th>
    <th>Previous Type ID</th>
    <th>Change Type</th>
    <th>Changed At</th>
    <th>Changed By</th>
  </tr>
  <?php while ($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?php echo $row['HistID']; ?></td>
    <td><?php echo $row['EquipmentID']; ?></td>
    <td><?php echo $row['SerialNumber']; ?></td>
    <td><?php echo $row['Model']; ?></td>
    <td><?php echo $row['PreviousCondition']; ?></td>
    <td><?php echo $row['PreviousTypeID']; ?></td>
    <td><?php echo $row['ChangeType']; ?></td>
    <td><?php echo $row['ChangedAt']; ?></td>
    <td><?php echo $row['ChangedBy']; ?></td>
  </tr>
  <?php } ?>
</table>

</body>
</html>
