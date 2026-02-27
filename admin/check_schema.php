<?php
include 'db.php';
$r = $conn->query("DESCRIBE student");
echo "STUDENT TABLE:\n";
while($row = $r->fetch_assoc()) {
    print_r($row);
}

$r = $conn->query("SHOW TABLES");
echo "\nALL TABLES:\n";
while($row = $r->fetch_row()) {
    echo $row[0] . "\n";
}
$conn->close();
?>
