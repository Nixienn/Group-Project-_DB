<?php include 'database.php'; ?>
<html>
<head><title>Loans</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Loan Records</h2>
<p><a href="loan_new.php">Create new loan</a></p>

<?php $result = $conn->query("SELECT * FROM LOAN ORDER BY LoanDate DESC, LoanID DESC, EquipmentID"); ?>
<table border="1" cellpadding="4">
  <tr>
    <th>Loan ID</th><th>Loan Date</th><th>Borrower</th><th>Officer</th>
    <th>Equipment ID</th><th>Model</th><th>Due Date</th><th>Return Date</th><th>Return Condition</th><th>Action</th>
  </tr>
  <?php while ($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?php echo $row['LoanID']; ?></td>
    <td><?php echo $row['LoanDate']; ?></td>
    <td><?php echo $row['BorrowerName']; ?></td>
    <td><?php echo $row['ProcessingOfficer']; ?></td>
    <td><?php echo $row['EquipmentID']; ?></td>
    <td><?php echo $row['Model']; ?></td>
    <td><?php echo $row['DueDate']; ?></td>
    <td><?php echo $row['ReturnDate'] === null ? "-" : $row['ReturnDate']; ?></td>
    <td><?php echo $row['ReturnCondition'] === null ? "-" : $row['ReturnCondition']; ?></td>
    <td><a href="loan_delete.php?id=<?php echo $row['LoanID']; ?>">Delete loan</a></td>
  </tr>
  <?php } ?>
</table>
</body>
</html>
