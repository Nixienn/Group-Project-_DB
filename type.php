<?php include 'database.php'; ?>
<link rel="stylesheet" href="Theme.css">
<html>
<head><title>Add Equipment Type</title></head>
<body>
<?php include 'menu.php'; ?>
<h2>Add Equipment Type</h2>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $res = $conn->query("SELECT TypeID FROM EQUIPMENT_TYPE WHERE TypeID LIKE 'T%' ORDER BY CAST(SUBSTRING(TypeID, 2) AS UNSIGNED) DESC LIMIT 1");
        $row = $res->fetch_assoc();
        $nextNum = $row ? ((int) substr($row['TypeID'], 1)) + 1 : 1;
        $id = "T" . str_pad($nextNum, 2, "0", STR_PAD_LEFT);

        $stmt = $conn->prepare("INSERT INTO EQUIPMENT_TYPE VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $id, $_POST['name'], $_POST['days']);
        $stmt->execute();
        echo "<p><b>Equipment Type $id added.</b></p>";
    } catch (mysqli_sql_exception $e) {
        echo "<p><b>Error: " . $e->getMessage() . "</b></p>";
    }
}
?>

<form method="post">
  Type name: <input type="text" name="name" required><br><br>
  Standard loan days: <input type="number" name="days" min="1" required><br><br>
  <input type="submit" value="Save">
</form>
</body>
</html>
