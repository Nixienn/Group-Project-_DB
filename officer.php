<?php include 'database.php'; ?>
<html>
<head><title>Add Officer</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Add Officer</h2>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $res = $conn->query("SELECT OfficerID FROM OFFICER WHERE OfficerID LIKE 'O%' ORDER BY CAST(SUBSTRING(OfficerID, 2) AS UNSIGNED) DESC LIMIT 1");
        $row = $res->fetch_assoc();
        $nextNum = $row ? ((int) substr($row['OfficerID'], 1)) + 1 : 1;
        $id = "O" . str_pad($nextNum, 3, "0", STR_PAD_LEFT);

        $stmt = $conn->prepare("INSERT INTO OFFICER VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $id, $_POST['name'], $_POST['email']);
        $stmt->execute();
        echo "<p><b>Officer $id added.</b></p>";
    } catch (mysqli_sql_exception $e) {
        echo "<p><b>Error: " . $e->getMessage() . "</b></p>";
    }
}
?>

<form method="post">
  Name: <input type="text" name="name" required><br><br>
  Email: <input type="email" name="email" required><br><br>
  <input type="submit" value="Save">
</form>
</body>
</html>
