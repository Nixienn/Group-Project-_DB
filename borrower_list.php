
<?php include 'database.php'; ?>

<html>
<head>
    <title>Borrowers</title>
    <link rel="stylesheet" href="Theme.css">
</head>
<body>

<?php include 'menu.php'; ?>

<h2>Borrowers (grouped by type)</h2>

<p><a href="borrower.php">Add New Borrower</a></p>

<?php

// Borrower types
$types = array("Student", "Staff");

// Display each borrower type
foreach ($types as $type) {

    echo "<h3>" . $type . "</h3>";

    // Get borrowers
    $stmt = $conn->prepare(
        "SELECT * FROM BORROWER
         WHERE BorrowerType = ?
         ORDER BY BorrowerID"
    );

    $stmt->bind_param("s", $type);
    $stmt->execute();

    $result = $stmt->get_result();

    // Display table
    echo "<table border='1' cellpadding='4'>";

    echo "<tr>
            <th>Borrower ID</th>
            <th>Name</th>
            <th>Total Loans</th>
            <th>Active Loans</th>
            <th>Items Currently Borrowed</th>
            <th>Action</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {

        echo "<tr>";

        echo "<td>" . $row['BorrowerID'] . "</td>";
        echo "<td>" . $row['BorrowerName'] . "</td>";
        echo "<td>" . $row['TotalLoans'] . "</td>";
        echo "<td>" . $row['ActiveLoans'] . "</td>";
        echo "<td>" . $row['ItemsCurrentlyBorrowed'] . "</td>";

echo "<td>
        <a href='borrower_update.php?id=" . $row['BorrowerID'] . "'>Update</a> |
        <a href='borrower_delete.php?id=" . $row['BorrowerID'] . "'>Delete</a>
      </td>";
        echo "</tr>";
    }

    echo "</table>";

    $stmt->close();
}

?>

</body>
</html>
