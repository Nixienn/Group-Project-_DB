<?php include 'database.php'; ?>
<html>
<head><title>Equipment</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Equipment Items</h2>
<p><a href="equipment.php">Add new equipment</a></p>

<?php
$result = $conn->query("SELECT * FROM EQUIPMENT ORDER BY EquipmentID");
?>
<table border="1" cellpadding="4">
  <tr>
    <th>Equipment ID</th><th>Model</th><th>Type</th><th>Condition</th>
    <th>Standard Loan Days</th><th>Availability</th><th>Action</th>
  </tr>
  <?php while ($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?php echo $row['EquipmentID']; ?></td>
    <td><?php echo $row['Model']; ?></td>
    <td><?php echo $row['TypeName']; ?></td>
    <td><?php echo $row['ConditionStatus']; ?></td>
    <td><?php echo $row['StandardLoanDays']; ?></td>
    <td><?php echo $row['AvailabilityStatus']; ?></td>
    <td>
      <a href="equipment_update.php?id=<?php echo $row['EquipmentID']; ?>">Update</a> |
      <a href="equipment_delete.php?id=<?php echo $row['EquipmentID']; ?>">Delete</a>
    </td>
  </tr>
  <?php } ?>
</table>
</body>
</html>
