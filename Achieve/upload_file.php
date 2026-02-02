<?php
session_start();
include "dbconnect.php";

if (!isset($_SESSION["user"])) {
    header("Location: signin.php");
    exit();
}

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['uploadedFile'])) {
    $userid = $_SESSION["user"]["userid"];
    $file = $_FILES['uploadedFile'];
    
    // File properties
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    // Allowed file types
    $allowed = ['jpg', 'jpeg', 'pdf'];
    
    if ($fileError === 0) {
        if (in_array($fileType, $allowed)) {
            // Max file size: 5MB
            if ($fileSize < 5000000) {
                // Create uploads directory if it doesn't exist
                $uploadDir = 'uploads/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                // Generate unique filename
                $newFileName = uniqid('', true) . '.' . $fileType;
                $fileDestination = $uploadDir . $newFileName;
                
                // Move uploaded file
                if (move_uploaded_file($fileTmpName, $fileDestination)) {
                    // Store file info in database
                    try {
                        $stmt = $conn->prepare("INSERT INTO uploads (userid, filename, filepath, filetype, uploaded_at) VALUES (?, ?, ?, ?, NOW())");
                        $stmt->execute([$userid, $fileName, $newFileName, $fileType]);
                        
                        $_SESSION['upload_success'] = 'File uploaded successfully!';
                        header("Location: main.php");
                        exit();
                    } catch (PDOException $e) {
                        $_SESSION['upload_error'] = 'File uploaded but database error: ' . $e->getMessage();
                    }
                } else {
                    $_SESSION['upload_error'] = 'Failed to move uploaded file.';
                }
            } else {
                $_SESSION['upload_error'] = 'File is too large. Max size: 5MB';
            }
        } else {
            $_SESSION['upload_error'] = 'Invalid file type. Only JPEG and PDF allowed.';
        }
    } else {
        $_SESSION['upload_error'] = 'Error uploading file.';
    }
}

header("Location: main.php");
exit();
?>
