<?php include 'database.php'; ?>
<html>
<head><title>Equipment Types</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Equipment Types</h2>
<p><a href="type.php">Add new equipment type</a></p>

<?php $result = $conn->query("SELECT * FROM EQUIPMENT_TYPE ORDER BY TypeID"); ?>
<table border="1" cellpadding="4">
  <tr><th>Type ID</th><th>Type name</th><th>Standard loan days</th><th>Action</th></tr>
  <?php while ($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?php echo $row['TypeID']; ?></td>
    <td><?php echo $row['TypeName']; ?></td>
    <td><?php echo $row['StandardLoanDays']; ?></td>
    <td>
      <a href="type_update.php?id=<?php echo $row['TypeID']; ?>">Update</a> |
      <a href="type_delete.php?id=<?php echo $row['TypeID']; ?>">Delete</a>
    </td>
  </tr>
  <?php } ?>
</table>
</body>
</html>
