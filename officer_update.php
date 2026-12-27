<?php include 'database.php'; ?>
<html>
<head><title>Update Officer</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Update Officer</h2>

<?php
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stmt = $conn->prepare("UPDATE Officer SET OfficerName=?, OfficerEmail=? WHERE OfficerID=?");
        $stmt->bind_param("sss", $_POST['name'], $_POST['email'], $id);
        $stmt->execute();
        echo "<p><b>Officer $id updated.</b></p>";
    } catch (mysqli_sql_exception $e) {
        echo "<p><b>Error: " . $e->getMessage() . "</b></p>";
    }
}

$stmt = $conn->prepare("SELECT * FROM Officer WHERE OfficerID = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    echo "<p>Officer not found.</p>";
} else {
?>
<form method="post">
  <input type="hidden" name="id" value="<?php echo $row['OfficerID']; ?>">
  ID: <b><?php echo $row['OfficerID']; ?></b><br><br>
  Name: <input type="text" name="name" value="<?php echo $row['OfficerName']; ?>" required><br><br>
  Email: <input type="email" name="email" value="<?php echo $row['OfficerEmail']; ?>" required><br><br>
  <input type="submit" value="Update">
</form>
<?php } ?>
<p><a href="officer_list.php">Back to list</a></p>
</body>
</html>
