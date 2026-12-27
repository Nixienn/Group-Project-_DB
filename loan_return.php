<?php include 'database.php'; ?>
<html>
<head><title>Return Item</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Items Currently On Loan</h2>
<p>Each item can be returned separately.</p>

<?php
$sql = "SELECT LoanID, BorrowerName, EquipmentID, Model, DueDate FROM v_loan_details
        WHERE ReturnDate IS NULL ORDER BY DueDate";
$result = $conn->query($sql);
?>
<table border="1" cellpadding="4">
  <tr><th>Loan ID</th><th>Borrower</th><th>Equipment ID</th><th>Model</th><th>Due Date</th><th>Action</th></tr>
  <?php while ($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?php echo $row['LoanID']; ?></td>
    <td><?php echo $row['BorrowerName']; ?></td>
    <td><?php echo $row['EquipmentID']; ?></td>
    <td><?php echo $row['Model']; ?></td>
    <td><?php echo $row['DueDate']; ?></td>
    <td><a href="loan_return_form.php?loan=<?php echo $row['LoanID']; ?>&equipment=<?php echo $row['EquipmentID']; ?>">Return</a></td>
  </tr>
  <?php } ?>
</table>
</body>
</html>
