<?php include 'database.php'; ?>
<link rel="stylesheet" href="Theme.css">
<html>
<head><title>Update Equipment</title></head>
<body>
<?php include 'menu.php'; ?>
<h2>Update Equipment</h2>

<?php
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // the database trigger saves the OLD values into Equipment_Hist automatically
        $stmt = $conn->prepare("UPDATE Equipment SET SerialNumber=?, Model=?, ConditionStatus=?, TypeID=? WHERE EquipmentID=?");
        $stmt->bind_param("sssss", $_POST['serial'], $_POST['model'], $_POST['condition'], $_POST['type'], $id);
        $stmt->execute();
        echo "<p><b>Equipment $id updated.</b></p>";
    } catch (mysqli_sql_exception $e) {
        echo "<p><b>Error: " . $e->getMessage() . "</b></p>";
    }
}

$stmt = $conn->prepare("SELECT * FROM Equipment WHERE EquipmentID = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$types = $conn->query("SELECT TypeID, TypeName FROM Equipment_Type ORDER BY TypeName");
$conditions = array("New", "Good", "Fair", "Damaged", "Under Repair");

if (!$row) {
    echo "<p>Equipment not found.</p>";
} else {
?>
<form method="post">
  <input type="hidden" name="id" value="<?php echo $row['EquipmentID']; ?>">
  Equipment ID: <b><?php echo $row['EquipmentID']; ?></b><br><br>
  Serial number: <input type="text" name="serial" value="<?php echo $row['SerialNumber']; ?>" required><br><br>
  Model: <input type="text" name="model" value="<?php echo $row['Model']; ?>" required><br><br>
  Type:
  <select name="type">
    <?php while ($t = $types->fetch_assoc()) { ?>
      <option value="<?php echo $t['TypeID']; ?>" <?php if ($t['TypeID'] == $row['TypeID']) echo "selected"; ?>>
        <?php echo $t['TypeName']; ?>
      </option>
    <?php } ?>
  </select><br><br>
  Condition:
  <select name="condition">
    <?php foreach ($conditions as $c) { ?>
      <option <?php if ($c == $row['ConditionStatus']) echo "selected"; ?>><?php echo $c; ?></option>
    <?php } ?>
  </select><br><br>
  <input type="submit" value="Update">
</form>
<?php } ?>
<p><a href="equipment_list.php">Back to list</a></p>
</body>
</html>
