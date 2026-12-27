<?php include 'database.php'; ?>
<html>
<head><title>Report</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Quarterly / Annual Loan Report</h2>

<?php
$from = isset($_GET['from']) ? $_GET['from'] : "2025-01-01";
$to   = isset($_GET['to'])   ? $_GET['to']   : date('Y-m-d');
$mode = isset($_GET['mode']) ? $_GET['mode'] : "quarterly";
?>

<form method="get">
  From: <input type="date" name="from" value="<?php echo $from; ?>">
  To: <input type="date" name="to" value="<?php echo $to; ?>">
  Report:
  <select name="mode">
    <option value="quarterly" <?php if ($mode == "quarterly") echo "selected"; ?>>Quarterly</option>
    <option value="annual" <?php if ($mode == "annual") echo "selected"; ?>>Annual</option>
  </select>
  <input type="submit" value="Show">
</form>

<?php
if ($mode == "annual") {
    $period = "CAST(YEAR(l.LoanDate) AS CHAR)";
} else {
    $period = "CONCAT(YEAR(l.LoanDate), '-Q', QUARTER(l.LoanDate))";
}

$sql = "SELECT $period AS Period, t.TypeName AS EquipmentType, b.BorrowerType,
               COUNT(DISTINCT l.LoanID) AS TotalLoans,
               COUNT(*) AS TotalItemsIssued
        FROM Loan l
        JOIN Loan_Item li     ON li.LoanID = l.LoanID
        JOIN Equipment e      ON e.EquipmentID = li.EquipmentID
        JOIN Equipment_Type t ON t.TypeID = e.TypeID
        JOIN Borrower b       ON b.BorrowerID = l.BorrowerID
        WHERE l.LoanDate BETWEEN ? AND ?
        GROUP BY Period, t.TypeName, b.BorrowerType
        ORDER BY Period, t.TypeName, b.BorrowerType";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $from, $to);
$stmt->execute();
$result = $stmt->get_result();
?>

<br>
<table border="1" cellpadding="4">
  <tr>
    <th>Period</th>
    <th>Equipment Type</th>
    <th>Borrower Type</th>
    <th>Total Loans</th>
    <th>Total Items Issued</th>
  </tr>
  <?php while ($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?php echo $row['Period']; ?></td>
    <td><?php echo $row['EquipmentType']; ?></td>
    <td><?php echo $row['BorrowerType']; ?></td>
    <td><?php echo $row['TotalLoans']; ?></td>
    <td><?php echo $row['TotalItemsIssued']; ?></td>
  </tr>
  <?php } ?>
</table>
</body>
</html>
