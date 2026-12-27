<?php include 'database.php'; ?>
<html>
<head><title>Officers</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Officers</h2>
<p><a href="officer.php">Add new officer</a></p>

<?php $result = $conn->query("SELECT * FROM OFFICER ORDER BY OfficerID"); ?>
<table border="1" cellpadding="4">
  <tr><th>Officer ID</th><th>Name</th><th>Email</th><th>Action</th></tr>
  <?php while ($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?php echo $row['OfficerID']; ?></td>
    <td><?php echo $row['OfficerName']; ?></td>
    <td><?php echo $row['OfficerEmail']; ?></td>
    <td>
      <a href="officer_update.php?id=<?php echo $row['OfficerID']; ?>">Update</a> |
      <a href="officer_delete.php?id=<?php echo $row['OfficerID']; ?>">Delete</a>
    </td>
  </tr>
  <?php } ?>
</table>
</body>
</html>
