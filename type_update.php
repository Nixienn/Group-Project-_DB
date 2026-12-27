<?php include 'database.php'; ?>
<html>
<head><title>Update Equipment Type</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Update Equipment Type</h2>

<?php
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stmt = $conn->prepare("UPDATE EQUIPMENT_TYPE SET TypeName=?, StandardLoanDays=? WHERE TypeID=?");
        $stmt->bind_param("sss", $_POST['name'], $_POST['days'], $id);
        $stmt->execute();
        echo "<p><b>Equipment Type $id updated.</b></p>";
    } catch (mysqli_sql_exception $e) {
        echo "<p><b>Error: " . $e->getMessage() . "</b></p>";
    }
}

$stmt = $conn->prepare("SELECT * FROM EQUIPMENT_TYPE WHERE TypeID = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    echo "<p>Equipment Type not found.</p>";
} else {
?>
<form method="post">
  <input type="hidden" name="id" value="<?php echo $row['TypeID']; ?>">
  ID: <b><?php echo $row['TypeID']; ?></b><br><br>
  Type name: <input type="text" name="name" value="<?php echo $row['TypeName']; ?>" required><br><br>
  Standard loan days: <input type="number" name="days" min="1" value="<?php echo $row['StandardLoanDays']; ?>" required><br><br>
  <input type="submit" value="Update">
</form>
<?php } ?>
<p><a href="type_list.php">Back to list</a></p>
</body>
</html>
