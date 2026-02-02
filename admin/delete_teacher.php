<?php
include 'db.php'; // Make sure to include your database connection

if(isset($_GET['teacher_id'])) {
    $teacher_id = (int)$_GET['teacher_id'];
    $stmt = $conn->prepare("DELETE FROM teacher WHERE teacher_id = ?");
    $stmt->bind_param("i", $teacher_id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }
    $stmt->close();
}
?>
