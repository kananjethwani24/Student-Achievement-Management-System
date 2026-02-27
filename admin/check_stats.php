<?php
include 'db.php';

echo "--- STUDENT SCHEMA ---\n";
$r = $conn->query("DESCRIBE student");
while($row = $r->fetch_assoc()) {
    echo "{$row['Field']} ({$row['Type']})\n";
}

echo "\n--- YEAR-WISE COUNT ---\n";
$r = $conn->query("SELECT year, COUNT(*) as count FROM student GROUP BY year");
while($row = $r->fetch_assoc()) {
    echo "Year {$row['year']}: {$row['count']}\n";
}

$conn->close();
?>
