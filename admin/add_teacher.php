<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = validateInput($_POST["first_name"], "/^[a-zA-Z ]+$/");
    $last_name = validateInput($_POST["last_name"], "/^[a-zA-Z ]+$/");
    $reg_no = validateInput($_POST["reg_no"], "/^[a-zA-Z0-9]{4}$/");
    $email = validateInput($_POST["email"], "/^\S+@\S+\.\S+$/");
    $phone_number = validateInput($_POST["phone_number"], "/^\d{10}$/");
    $address = validateInput($_POST["address"], "/^.+$/");

    // Use phone to match schema (instead of phone_number)
    $phone = validateInput($_POST["phone_number"], "/^\d{10}$/");
    $address = validateInput($_POST["address"], "/^.+$/");

    // Prepare statement without reg_no as it's not in the current schema
    $stmt = $conn->prepare("INSERT INTO teacher (first_name, last_name, email, phone, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $first_name, $last_name, $email, $phone, $address);

    if ($stmt->execute()) {
        echo '<script>alert("New teacher record created successfully");</script>';
        echo '<script>window.location.href = "view_teachers.php";</script>';
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

function validateInput($input, $pattern) {
    if (preg_match($pattern, $input)) {
        return $input;
    } else {
        die("Invalid input");
    }
}


?>
