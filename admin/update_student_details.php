<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentId = (int)$_POST['studentId'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];

    $stmt = $conn->prepare("UPDATE student SET first_name = ?, last_name = ? WHERE student_id = ?");
    $stmt->bind_param("ssi", $firstName, $lastName, $studentId);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

    $conn->close();
} else {
    echo "Invalid request";
}
?>
