<?php include 'database.php'; ?>
<html>
<head><title>Overdue</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Overdue Equipment</h2>
<p>Due date has passed and the item has not been returned (today: <?php echo date('Y-m-d'); ?>).</p>

<?php
$result = $conn->query("SELECT * FROM v_overdue ORDER BY DaysOverdue DESC, LoanID");
show_table($result);
?>
</body>
</html>
