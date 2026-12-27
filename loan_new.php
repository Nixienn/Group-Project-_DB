<?php include 'database.php'; ?>
<html>
<head><title>New Loan</title>
<link rel="stylesheet" href="Theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<h2>Create New Loan</h2>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $items = isset($_POST['equipment']) ? $_POST['equipment'] : array();
    $due   = $_POST['due'] == "" ? null : $_POST['due'];   // empty = use standard loan days

    if (count($items) == 0) {
        echo "<p><b>Please tick at least one equipment item.</b></p>";
    } else {
        sort($items);
        try {
            $conn->query("SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED");
            $conn->begin_transaction();                         // START TRANSACTION

            $id = next_id($conn, "Loan", "LoanID", "L", 3);
            $stmt = $conn->prepare("INSERT INTO Loan (LoanID, LoanDate, BorrowerID, OfficerID) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $id, $_POST['date'], $_POST['borrower'], $_POST['officer']);
            $stmt->execute();

            // for each item: lock the equipment row, check it is available, insert Loan_Item
            foreach ($items as $equipment_id) {
                $stmt = $conn->prepare("CALL sp_add_loan_item(?, ?, ?)");
                $stmt->bind_param("sss", $id, $equipment_id, $due);
                $stmt->execute();
            }

            $conn->commit();                                     // COMMIT
            echo "<p><b>Loan $id saved with " . count($items) . " item(s). (COMMIT)</b></p>";
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();                                   // ROLLBACK: loan + items undone
            echo "<p><b>Loan NOT saved (ROLLBACK): " . $e->getMessage() . "</b></p>";
        }
    }
}

$borrowers = $conn->query("SELECT BorrowerID, BorrowerName, BorrowerType FROM Borrower ORDER BY BorrowerName");
$officers  = $conn->query("SELECT OfficerID, OfficerName FROM Officer ORDER BY OfficerName");
$equipment = $conn->query("SELECT * FROM v_equipment_status ORDER BY EquipmentID");
?>

<form method="post">
  Loan date: <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required><br><br>

  Borrower:
  <select name="borrower" required>
    <option value="">-- select --</option>
    <?php while ($b = $borrowers->fetch_assoc()) { ?>
      <option value="<?php echo $b['BorrowerID']; ?>"><?php echo $b['BorrowerName'] . " (" . $b['BorrowerType'] . ")"; ?></option>
    <?php } ?>
  </select><br><br>

  Officer:
  <select name="officer" required>
    <option value="">-- select --</option>
    <?php while ($o = $officers->fetch_assoc()) { ?>
      <option value="<?php echo $o['OfficerID']; ?>"><?php echo $o['OfficerName']; ?></option>
    <?php } ?>
  </select><br><br>

  Due date (leave empty to use the standard loan days): <input type="date" name="due"><br><br>

  Equipment (tick one or more):<br>
  <?php while ($e = $equipment->fetch_assoc()) { ?>
    <input type="checkbox" name="equipment[]" value="<?php echo $e['EquipmentID']; ?>">
    <?php echo $e['EquipmentID'] . " - " . $e['Model'] . " (" . $e['TypeName'] . ") - " . $e['AvailabilityStatus']; ?><br>
  <?php } ?>
  <p>Note: if you tick an item that is not available, the whole loan is rolled back.</p>

  <input type="submit" value="Save loan">
</form>
</body>
</html>
