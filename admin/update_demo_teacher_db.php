<?php
include 'db.php';

$old_email = 'ramesh@sams.com';
$new_first = 'Demo';
$new_last = 'Teacher';
$new_email = 'teacher@sams.com';

$stmt = $conn->prepare("UPDATE teacher SET first_name = ?, last_name = ?, email = ? WHERE email = ?");
$stmt->bind_param("ssss", $new_first, $new_last, $new_email, $old_email);

if ($stmt->execute()) {
    echo "Teacher updated successfully.\n";
    
    // Also update corresponding user if it exists
    $stmt_u = $conn->prepare("UPDATE user SET mail = ? WHERE mail = ?");
    $stmt_u->bind_param("ss", $new_email, $old_email);
    $stmt_u->execute();
    echo "User login updated if existed.\n";
} else {
    echo "Error updating teacher: " . $conn->error . "\n";
}

$conn->close();
?>
