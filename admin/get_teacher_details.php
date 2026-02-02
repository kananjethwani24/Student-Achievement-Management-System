<?php
include 'db.php';
$teacher_id = (int)$_GET['teacher_id'];

$stmt = $conn->prepare("SELECT * FROM teacher WHERE teacher_id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    ?>
    <div class="content" id="detailsModal" style="display:block;">
        <button class="close" onclick="closeDetailsModal()">&times;</button>
        <h2>Teacher Details</h2>
        <table class="student-details-table">
            <tr><td>Name:</td><td><?php echo htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?></td></tr>
            <tr><td>Register No:</td><td><?php echo htmlspecialchars($row['reg_no'] ?? 'N/A'); ?></td></tr>
            <tr><td>Email:</td><td><?php echo htmlspecialchars($row['email']); ?></td></tr>
            <tr><td>Phone:</td><td><?php echo htmlspecialchars($row['phone'] ?? $row['phone_number'] ?? 'N/A'); ?></td></tr>
            <tr><td>Address:</td><td><?php echo htmlspecialchars($row['address']); ?></td></tr>                            
        </table>
    </div>
    <?php
} else {
    echo 'No teacher found';
}

$conn->close();
?>

