<?php include 'database.php'; ?>
<html>
<head><title>Delete Borrower</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Delete Borrower</h2>

<?php
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Student/Staff row is deleted automatically (ON DELETE CASCADE)
    // A borrower that already has loans cannot be deleted (foreign key)
    try {
        $stmt = $conn->prepare("DELETE FROM BORROWER WHERE BorrowerID = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        echo "<p><b>Borrower $id deleted.</b></p>";
    } catch (mysqli_sql_exception $e) {
        echo "<p><b>Cannot delete: " . $e->getMessage() . "</b></p>";
    }
    echo "<p><a href='borrower_list.php'>Back to list</a></p>";
} 
else {
    $stmt = $conn->prepare("SELECT BorrowerID, BorrowerName, BorrowerType FROM BORROWER WHERE BorrowerID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        echo "<p>Borrower not found.</p>";
    } else {
?>
<p>Are you sure you want to delete this borrower?</p>
<p><?php echo $row['BorrowerID'] . " - " . $row['BorrowerName'] . " (" . $row['BorrowerType'] . ")"; ?></p>
<form method="post">
  <input type="hidden" name="id" value="<?php echo $row['BorrowerID']; ?>">
  <input type="submit" value="Yes, delete">
  <input type="submit" value="No, go back">
</form>
<?php } } ?>
</body>
</html>
