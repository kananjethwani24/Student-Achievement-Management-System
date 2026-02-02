<?php
include 'db.php';
$student_id = (int)$_GET['student_id'];

$stmt = $conn->prepare("SELECT * FROM student WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    ?>
    <div class="content" id="detailsModal" style="display:block;">
        <button class="close" onclick="closeDetailsModal()">&times;</button>
        <h2>Student Details</h2>
        <table class="student-details-table">
            <tr><td>Name:</td><td><?php echo htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?></td></tr>
            <tr><td>Register No:</td><td><?php echo htmlspecialchars($row['register_no']); ?></td></tr>
            <tr><td>Roll No:</td><td><?php echo htmlspecialchars($row['roll_no']); ?></td></tr>
            <tr><td>Email:</td><td><?php echo htmlspecialchars($row['email']); ?></td></tr>
            <tr><td>Phone:</td><td><?php echo htmlspecialchars($row['phone']); ?></td></tr>
            <tr><td>Address:</td><td><?php echo htmlspecialchars($row['address']); ?></td></tr>
            <tr><td>Father's Name:</td><td><?php echo htmlspecialchars($row['father']); ?></td></tr>
            <tr><td>Mother's Name:</td><td><?php echo htmlspecialchars($row['mother']); ?></td></tr>
            <tr><td>Aadhar:</td><td><?php echo htmlspecialchars($row['aadhar']); ?></td></tr>
            <tr><td>Date of Birth:</td><td><?php echo htmlspecialchars($row['dob']); ?></td></tr>
            <tr><td>Gender:</td><td><?php echo htmlspecialchars($row['gender']); ?></td></tr>
            <tr><td>District:</td><td><?php echo htmlspecialchars($row['dist']); ?></td></tr>
            <tr><td>Pincode:</td><td><?php echo htmlspecialchars($row['pincode']); ?></td></tr>
            <tr><td>Image:</td><td><img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Student Image" style="max-width:200px;"></td></tr>
            <tr><td>Uploaded:</td><td><?php echo htmlspecialchars($row['uploaded']); ?></td></tr>
        </table>
    </div>
    <?php
} else {
    echo 'No student found';
}

$conn->close();
?>

