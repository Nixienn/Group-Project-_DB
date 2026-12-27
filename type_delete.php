<?php include 'database.php'; ?>
<html>
<head><title>Delete Equipment Type</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Delete Equipment Type</h2>

<?php
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // A type that still has equipment cannot be deleted (foreign key).
    try {
        $stmt = $conn->prepare("DELETE FROM EQUIPMENT_TYPE WHERE TypeID = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        echo "<p><b>Equipment Type $id deleted.</b></p>";
    } catch (mysqli_sql_exception $e) {
        echo "<p><b>Cannot delete: " . $e->getMessage() . "</b></p>";
    }
    echo "<p><a href='type_list.php'>Back to list</a></p>";
} else {
    $stmt = $conn->prepare("SELECT * FROM EQUIPMENT_TYPE WHERE TypeID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        echo "<p>Equipment Type not found.</p>";
    } else {
?>
<p>Are you sure you want to delete this equipment type?</p>
<p><?php echo $row['TypeID'] . " - " . $row['TypeName']; ?></p>
<form method="post">
  <input type="hidden" name="id" value="<?php echo $row['TypeID']; ?>">
  <input type="submit" value="Yes, delete">
  <a href="type_list.php">No, go back</a>
</form>
<?php } } ?>
</body>
</html>
