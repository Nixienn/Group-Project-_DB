<?php include 'database.php'; ?>

<html>
<head>
    <title>Update Borrower</title>
    <link rel="stylesheet" href="Theme.css">
</head>
<body>

<?php include 'menu.php'; ?>

<h2>Update Borrower</h2>

<?php

$id = $_GET['id'] ?? $_POST['id'] ?? "";

// Update borrower
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    try {

        $conn->begin_transaction();

        // Update BORROWER
        $stmt = $conn->prepare(
            "UPDATE BORROWER
             SET BorrowerName=?, BorrowerEmail=?, BorrowerPhone=?
             WHERE BorrowerID=?"
        );

        $stmt->bind_param("ssss",
            $_POST['name'],
            $_POST['email'],
            $_POST['phone'],
            $id
        );

        $stmt->execute();
        $stmt->close();

        // Update STUDENT or STAFF
        if (strtoupper($_POST['type']) == "STUDENT") {

            $year = (int)$_POST['year'];

            $stmt = $conn->prepare(
                "UPDATE STUDENT
                 SET Programme=?, YearOfStudy=?
                 WHERE BorrowerID=?"
            );

            $stmt->bind_param("sis",
                $_POST['programme'],
                $year,
                $id
            );

            $stmt->execute();
            $stmt->close();

        } else {

            $extension = $_POST['extension'];

            if ($extension == "") {
                $extension = null;
            }

            $stmt = $conn->prepare(
                "UPDATE STAFF
                 SET Department=?, OfficeExtension=?
                 WHERE BorrowerID=?"
            );

            $stmt->bind_param("sss",
                $_POST['department'],
                $extension,
                $id
            );

            $stmt->execute();
            $stmt->close();
        }

        $conn->commit();

        echo "<p><b>Borrower $id updated successfully!</b></p>";

    } catch (mysqli_sql_exception $e) {

        $conn->rollback();

        echo "<p>Error: " . $e->getMessage() . "</p>";
    }
}

// Get borrower details
$sql = "SELECT b.*, s.Programme, s.YearOfStudy,
               f.Department, f.OfficeExtension
        FROM BORROWER b
        LEFT JOIN STUDENT s ON b.BorrowerID = s.BorrowerID
        LEFT JOIN STAFF f ON b.BorrowerID = f.BorrowerID
        WHERE b.BorrowerID = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();

$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Display borrower information
if (!$row) {

    echo "<p>Borrower not found.</p>";

} else {

?>

<form method="post">

    <input type="hidden" name="id"
           value="<?php echo $row['BorrowerID']; ?>">

    <input type="hidden" name="type"
           value="<?php echo $row['BorrowerType']; ?>">

    Borrower ID:
    <b><?php echo $row['BorrowerID']; ?></b>

    (<?php echo $row['BorrowerType']; ?>)

    <br><br>

    Name:
    <input type="text" name="name"
           value="<?php echo $row['BorrowerName']; ?>" required>

    <br><br>

    Email:
    <input type="email" name="email"
           value="<?php echo $row['BorrowerEmail']; ?>" required>

    <br><br>

    Phone:
    <input type="text" name="phone"
           value="<?php echo $row['BorrowerPhone']; ?>" required>

    <br><br>

    <?php if (strtoupper($row['BorrowerType']) == "STUDENT") { ?>

        Programme:
        <input type="text" name="programme"
               value="<?php echo $row['Programme']; ?>" required>

        <br><br>

        Year of Study:
        <input type="number" name="year" min="1" max="6"
               value="<?php echo $row['YearOfStudy']; ?>" required>

    <?php } else { ?>

        Department:
        <input type="text" name="department"
               value="<?php echo $row['Department']; ?>" required>

        <br><br>

        Office Extension:
        <input type="text" name="extension"
               value="<?php echo $row['OfficeExtension']; ?>">

    <?php } ?>

    <br><br>

    <input type="submit" value="Update">

</form>

<?php } ?>

<br>

<a href="borrower_list.php">Back to list</a>

</body>
</html>
