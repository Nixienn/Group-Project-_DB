<?php include 'database.php'; ?>
<html>
<head><title>Delete Officer</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Delete Officer</h2>

<?php
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // An officer who already processed loans cannot be deleted (foreign key).
    try {
        $stmt = $conn->prepare("DELETE FROM Officer WHERE OfficerID = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        echo "<p><b>Officer $id deleted.</b></p>";
    } catch (mysqli_sql_exception $e) {
        echo "<p><b>Cannot delete: " . $e->getMessage() . "</b></p>";
    }
    echo "<p><a href='officer_list.php'>Back to list</a></p>";
} else {
    $stmt = $conn->prepare("SELECT * FROM Officer WHERE OfficerID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        echo "<p>Officer not found.</p>";
    } else {
?>
<p>Are you sure you want to delete this officer?</p>
<p><?php echo $row['OfficerID'] . " - " . $row['OfficerName']; ?></p>
<form method="post">
  <input type="hidden" name="id" value="<?php echo $row['OfficerID']; ?>">
  <input type="submit" value="Yes, delete">
  <a href="officer_list.php">No, go back</a>
</form>
<?php } } ?>
</body>
</html>
