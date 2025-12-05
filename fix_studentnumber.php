<?php
include 'config.php';

echo "<h2>Fixing Student Number Data Type</h2>";

// Alter the tables to change studentnumber to VARCHAR
$tables = ['prelim', 'midterm', 'final'];

foreach ($tables as $table) {
    $sql = "ALTER TABLE $table MODIFY COLUMN studentnumber VARCHAR(20)";
    if ($conn->query($sql) === TRUE) {
        echo "Successfully altered $table table<br>";
    } else {
        echo "Error altering $table: " . $conn->error . "<br>";
    }
}

// Show the new structure
foreach ($tables as $table) {
    echo "<h3>New structure of $table:</h3>";
    $result = $conn->query("DESCRIBE $table");
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td></tr>";
    }
    echo "</table>";
}

echo "<p><strong>Database structure updated successfully! Now you can use proper student numbers.</strong></p>";
?>