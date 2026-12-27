<?php include 'database.php'; ?>
<html>
<head><title>Delete Loan</title>
</head><link rel="stylesheet" href="Theme.css">
<body>
<?php include 'menu.php'; ?>
<h2>Delete Loan</h2>

<?php
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // all items of this loan are deleted too (ON DELETE CASCADE)
    try {
        $stmt = $conn->prepare("DELETE FROM Loan WHERE LoanID = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        echo "<p><b>Loan $id deleted.</b></p>";
    } catch (mysqli_sql_exception $e) {
        echo "<p><b>Cannot delete: " . $e->getMessage() . "</b></p>";
    }
    echo "<p><a href='loan_list.php'>Back to list</a></p>";
} else {
?>
<p>Are you sure you want to delete loan <b><?php echo $id; ?></b> and all its items?</p>
<form method="post">
  <input type="hidden" name="id" value="<?php echo $id; ?>">
  <input type="submit" value="Yes, delete">
  <a href="loan_list.php">No, go back</a>
</form>
<?php } ?>
</body>
</html>
