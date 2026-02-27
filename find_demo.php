<?php
include 'db.php';
$res = $conn->query("SELECT * FROM student WHERE first_name LIKE '%Demo%' OR last_name LIKE '%Demo%'");
while($row = $res->fetch_assoc()) {
    echo "ID: " . $row['student_id'] . " | Name: " . $row['first_name'] . " " . $row['last_name'] . " | Email: " . $row['email'] . "\n";
}
?>
