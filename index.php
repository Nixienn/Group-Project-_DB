<?php include 'database.php'; ?>
<?php include 'Theme.css'; ?>
<html>
<head><title>Campus Equipment Loan</title></head>
<body>
<h1>Campus Equipment Loan Management System</h1>
<?php include 'menu.php'; ?>

<h3>Summary</h3>
<ul>
  <li>Borrowers: <?php echo $conn->query("SELECT COUNT(*) FROM BORROWER")->fetch_row()[0]; ?></li>
  <li>Equipment items: <?php echo $conn->query("SELECT COUNT(*) FROM EQUIPMENT")->fetch_row()[0]; ?></li>
  <li>Total loans: <?php echo $conn->query("SELECT COUNT(*) FROM LOAN")->fetch_row()[0]; ?></li>
</ul>
</body>
</html>
