<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Use prepared statements to prevent SQL Injection
    $stmt = $conn->prepare("SELECT id, username, mail, password, role, avatar FROM user WHERE mail = ?");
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
            $_SESSION['role'] = $row['role'];
            
            // Compatible session for Achieve module
            $_SESSION['user'] = [
                'userid' => $row['id'],
                'fname' => $row['username'],
                'lname' => '',
                'mail' => $row['mail'],
                'role' => $row['role'],
                'avatar' => $row['avatar']
            ];

            // Check the role and redirect accordingly
            $role = strtolower($row['role']);
            if ($role == 'admin') {
                echo "<script>alert('Login successful'); window.location.href='./admin/admin_dashboard.php';</script>";
                exit();
            } elseif ($role == 'teacher') {
                echo "<script>alert('Login successful'); window.location.href='./teacher/teacher_dashboard.php';</script>";
                exit();
            } elseif ($role == 'student') {
                echo "<script>alert('Login successful'); window.location.href='./student/student_dashboard.php';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Invalid email or password'); window.location.href='login.html';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Invalid email or password'); window.location.href='login.html';</script>";
        exit();
    }
    $stmt->close();
}

$conn->close();
?>
