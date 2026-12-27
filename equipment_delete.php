<?php include 'database.php'; ?>
<link rel="stylesheet" href="Theme.css">
<html>
<head><title>Delete Equipment</title></head>
<body>
<?php include 'menu.php'; ?>
<h2>Delete Equipment</h2>

<?php
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Equipment that already appears in a loan cannot be deleted (foreign key)
    try {
        $stmt = $conn->prepare("DELETE FROM Equipment WHERE EquipmentID = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        echo "<p><b>Equipment $id deleted (old values kept in Equipment_Hist).</b></p>";
    } catch (mysqli_sql_exception $e) {
        echo "<p><b>Cannot delete: " . $e->getMessage() . "</b></p>";
    }
    echo "<p><a href='equipment_list.php'>Back to list</a></p>";
} else {
    $stmt = $conn->prepare("SELECT EquipmentID, Model, SerialNumber FROM Equipment WHERE EquipmentID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        echo "<p>Equipment not found.</p>";
    } else {
?>
<p>Are you sure you want to delete this equipment?</p>
<p><?php echo $row['EquipmentID'] . " - " . $row['Model'] . " (" . $row['SerialNumber'] . ")"; ?></p>
<form method="post">
  <input type="hidden" name="id" value="<?php echo $row['EquipmentID']; ?>">
  <input type="submit" value="Yes, delete">
  <a href="equipment_list.php">No, go back</a>
</form>
<?php } } ?>
</body>
</html>
