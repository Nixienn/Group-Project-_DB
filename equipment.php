<?php include 'database.php'; ?>
<html>
<head><title>Add Equipment</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Add Equipment</h2>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $id = next_id($conn, "Equipment", "EquipmentID", "E", 3);
        $stmt = $conn->prepare("INSERT INTO Equipment VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $id, $_POST['serial'], $_POST['model'], $_POST['condition'], $_POST['type']);
        $stmt->execute();
        echo "<p><b>Equipment $id added.</b></p>";
    } catch (mysqli_sql_exception $e) {
        echo "<p><b>Error: " . $e->getMessage() . "</b></p>";
    }
}
$types = $conn->query("SELECT TypeID, TypeName FROM Equipment_Type ORDER BY TypeName");
?>

<form method="post">
  Serial number: <input type="text" name="serial" required><br><br>
  Model: <input type="text" name="model" required><br><br>
  Type:
  <select name="type">
    <?php while ($t = $types->fetch_assoc()) { ?>
      <option value="<?php echo $t['TypeID']; ?>"><?php echo $t['TypeName']; ?></option>
    <?php } ?>
  </select><br><br>
  Condition:
  <select name="condition">
    <option>New</option>
    <option selected>Good</option>
    <option>Fair</option>
    <option>Damaged</option>
    <option>Under Repair</option>
  </select><br><br>
  <input type="submit" value="Save">
</form>
</body>
</html>
