
<?php
include 'database.php';

// Generate Borrower ID
function next_id($conn, $table, $column, $prefix, $length) {

    $sql = "SELECT MAX(CAST(SUBSTRING($column, 2) AS UNSIGNED)) AS last_id
            FROM $table";

    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $number = (int)$row['last_id'] + 1;

    return $prefix . str_pad($number, $length, "0", STR_PAD_LEFT);
}

?>

<html>
<head>
    <title>Add Borrower</title>
    <link rel="stylesheet" href="Theme.css">
</head>

<body>

<?php include 'menu.php'; ?>

<h2>Add Borrower</h2>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $type = $_POST['type'];

    try {

        // Start transaction
        $conn->begin_transaction();

        // Generate new ID
        $id = next_id($conn, "BORROWER", "BorrowerID", "B", 3);

        // Insert borrower
        $sql = "INSERT INTO BORROWER
                (BorrowerID, BorrowerName, BorrowerEmail, BorrowerPhone, BorrowerType)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("sssss",
            $id, $name, $email, $phone, $type
        );

        $stmt->execute();

        // Check borrower type
        if ($type == "Student") {

            $programme = $_POST['programme'];
            $year = (int)$_POST['year'];

            // Insert student
            $sql = "INSERT INTO STUDENT
                    (BorrowerID, Programme, YearOfStudy)
                    VALUES (?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param("ssi",
                $id, $programme, $year
            );

            $stmt->execute();

        } else {

            $department = $_POST['department'];
            $extension = $_POST['extension'];

            if ($extension == "") {
                $extension = null;
            }

            // Insert staff
            $sql = "INSERT INTO STAFF
                    (BorrowerID, Department, OfficeExtension)
                    VALUES (?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param("sss",
                $id, $department, $extension
            );

            $stmt->execute();
        }

        // Save changes
        $conn->commit();

        echo "<p><b>Borrower $id added successfully!</b></p>";

    } catch (mysqli_sql_exception $e) {

        // Undo changes if error occurs
        $conn->rollback();

        echo "<p><b>Error: " .
        htmlspecialchars($e->getMessage()) .
        "</b></p>";
    }
}

?>

<form method="post">

    <label>Type:</label>

    <select name="type">
        <option value="Student">Student</option>
        <option value="Staff">Staff</option>
    </select>

    <br><br>
    <label>Name:</label>
    <input type="text" name="name" required>
    <br><br>
    <label>Email:</label>
    <input type="email" name="email" required>
    <br><br>
    <label>Phone:</label>
    <input type="text" name="phone" required>
    <br><br>
    <b>If Student, fill in:</b>
    <br>
    Programme:
    <input type="text" name="programme">

    <br>
    Year of Study:
    <input type="number" name="year" min="1" max="6">
    <br><br>
    <b>If Staff, fill in:</b>
    <br>
    Department:
    <input type="text" name="department">
    <br>
    Office Extension:
    <input type="text" name="extension">
    <br><br>
    <input type="submit" value="Save">

</form>

</body>
</html>
