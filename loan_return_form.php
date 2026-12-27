<?php include 'database.php'; ?>
<html>
<head><title>Return Item</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Return Item</h2>

<?php
$loan      = isset($_REQUEST['loan']) ? $_REQUEST['loan'] : "";
$equipment = isset($_REQUEST['equipment']) ? $_REQUEST['equipment'] : "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $conn->begin_transaction();
        $stmt = $conn->prepare("CALL sp_return_item(?, ?, ?, ?)");
        $stmt->bind_param("ssss", $loan, $equipment, $_POST['date'], $_POST['condition']);
        $stmt->execute();
        $conn->commit();
        echo "<p><b>Item $equipment returned from loan $loan. Other items in the loan are not affected.</b></p>";
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        echo "<p><b>Error: " . $e->getMessage() . "</b></p>";
    }
    echo "<p><a href='loan_return.php'>Back</a></p>";
} else {
?>
<p>Loan: <b><?php echo $loan; ?></b> &nbsp; Equipment: <b><?php echo $equipment; ?></b></p>
<form method="post">
  <input type="hidden" name="loan" value="<?php echo $loan; ?>">
  <input type="hidden" name="equipment" value="<?php echo $equipment; ?>">
  Return date: <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required><br><br>
  Condition:
  <select name="condition">
    <option>Good</option>
    <option>Fair</option>
    <option>Damaged</option>
  </select><br><br>
  <input type="submit" value="Return item">
  <a href="loan_return.php">Cancel</a>
</form>
<?php } ?>
</body>
</html>
