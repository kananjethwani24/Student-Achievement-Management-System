<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Use prepared statements to prevent SQL Injection
    $stmt = $conn->prepare("SELECT id, username, mail, password, role FROM user WHERE mail = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        // Verify password hash
        if (password_verify($password, $row['password'])) {
            session_start();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = strtolower($row['role']);

            // Compatible session for Achieve module
            $_SESSION['user'] = [
                'userid' => $row['id'],
                'fname' => $row['username'],
                'lname' => '',
                'mail' => $row['mail']
            ];

            // Check the role and redirect accordingly
            if ($_SESSION['role'] == 'admin') {
                header("Location: admin_dashboard.php");
                exit();
            } elseif ($_SESSION['role'] == 'teacher') {
                header("Location: ../teacher/teacher_dashboard.php");
                exit();
            } elseif ($_SESSION['role'] == 'student') {
                header("Location: ../student/student_dashboard.php");
                exit();
            }
        } else {
            echo "<script>alert('Invalid email or password'); window.location.href='../login.html';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Invalid email or password'); window.location.href='../login.html';</script>";
        exit();
    }
    $stmt->close();
}

$conn->close();
?>
