<?php
include 'db.php';
$tables = ['student', 'teacher', 'user', 'student_activities', 'uploads'];
foreach ($tables as $table) {
    echo "--- $table ---\n";
    $r = $conn->query("DESCRIBE $table");
    if ($r) {
        while($row = $r->fetch_assoc()) {
            echo "{$row['Field']} ({$row['Type']})\n";
        }
    } else {
        echo "Error: " . $conn->error . "\n";
    }
}
$conn->close();
?>
