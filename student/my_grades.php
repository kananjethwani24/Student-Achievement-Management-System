<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'student') {
    header("Location: ../login.html");
    exit();
}
include '../db.php';

// Get student ID from session
$student_id = $_SESSION['user_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_grade'])) {
    $subject = $_POST['subject_name'];
    $exam_marks = floatval($_POST['exam_marks']);
    $assignment_marks = floatval($_POST['assignment_marks']);
    
    // Calculate total
    $total_marks = $exam_marks + $assignment_marks;
    
    // Calculate grade
    if ($total_marks > 90) {
        $grade = 'A';
    } elseif ($total_marks >= 80) {
        $grade = 'B';
    } else {
        $grade = 'C';
    }
    
    // Insert into database
    $sql = "INSERT INTO student_grades (student_id, subject_name, exam_marks, assignment_marks, total_marks, grade) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isddds", $student_id, $subject, $exam_marks, $assignment_marks, $total_marks, $grade);
    
    if ($stmt->execute()) {
        $success_message = "Grade added successfully!";
    } else {
        $error_message = "Error adding grade: " . $conn->error;
    }
}

// Handle delete submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_grade'])) {
    $grade_id = $_POST['grade_id'];
    $sql_del = "DELETE FROM student_grades WHERE id = ? AND student_id = ?";
    $stmt_del = $conn->prepare($sql_del);
    $stmt_del->bind_param("ii", $grade_id, $student_id);
    
    if ($stmt_del->execute()) {
        $success_message = "Grade deleted successfully!";
    } else {
        $error_message = "Error deleting grade: " . $conn->error;
    }
}

// Fetch existing grades
$sql_grades = "SELECT * FROM student_grades WHERE student_id = ? ORDER BY created_at DESC";
$stmt_grades = $conn->prepare($sql_grades);
$stmt_grades->bind_param("i", $student_id);
$stmt_grades->execute();
$result_grades = $stmt_grades->get_result();

// Calculate overall average
$sql_avg = "SELECT AVG(total_marks) as average, COUNT(*) as total_records FROM student_grades WHERE student_id = ?";
$stmt_avg = $conn->prepare($sql_avg);
$stmt_avg->bind_param("i", $student_id);
$stmt_avg->execute();
$result_avg = $stmt_avg->get_result();
$avg_data = $result_avg->fetch_assoc();
$overall_average = $avg_data['average'] ? round($avg_data['average'], 1) : 0;
$total_records = $avg_data['total_records'];

// Calculate overall grade
if ($overall_average > 90) {
    $overall_grade = 'A';
} elseif ($overall_average >= 80) {
    $overall_grade = 'B';
} else {
    $overall_grade = 'C';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Grades</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="grades_style.css">
</head>
<body>
    <div class="header">
        <div class="header-title"><b>My Grades</b></div>
        <div class="logout">
            <a href="../logout.php" class="button">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="sidebar-toggle">
            <i class="fa fa-bars"></i>
        </div>
        <div class="sidebar">
            <div class="sidebar-header">
                <img src="avatar.png" alt="Avatar" class="sidebar-avatar">
                <h3 class="sidebar-username">Student</h3>
            </div>
            <div class="sidebar-item">
                <i class="fas fa-home count-icon"></i><a href="student_dashboard.php">Dashboard</a>
            </div>
            <div class="sidebar-item active">
                <i class="fas fa-graduation-cap count-icon"></i><a href="my_grades.php">My Grades</a>
            </div>
            <div class="sidebar-item">
                <i class="fas fa-clock count-icon"></i><a href="activity_log.php">Activity Log</a>
            </div>
            <div class="sidebar-item">
                <i class="far fa-calendar-alt count-icon"></i><a href="../Achieve/main.php">Achievement</a>
            </div>
        </div>

        <div class="content">
            <div class="grades-dashboard">
                <!-- Add Grade Form -->
                <div class="grade-form-container">
                    <h3>Add New Grade</h3>
                    <?php if (isset($success_message)): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-error"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" class="grade-form">
                        <div class="form-group">
                            <label>Subject Name:</label>
                            <input type="text" name="subject_name" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Total Exam Marks:</label>
                                <input type="number" name="exam_marks" step="0.01" min="0" max="100" required id="examMarks">
                            </div>
                            <div class="form-group">
                                <label>Total Assignment Marks:</label>
                                <input type="number" name="assignment_marks" step="0.01" min="0" max="100" required id="assignmentMarks">
                            </div>
                        </div>
                        <div class="grade-preview">
                            <span>Calculated Grade: <strong id="previewGrade">-</strong></span>
                            <span>Total: <strong id="previewTotal">0</strong></span>
                        </div>
                        <button type="submit" name="add_grade" class="btn-submit">Add Grade</button>
                    </form>
                </div>

                <!-- Performance Analysis -->
                <div class="performance-section">
                    <h2>Performance Analysis</h2>
                    
                    <div class="stats-row">
                        <div class="stats-card">
                            <h3>Grade Summary</h3>
                            <div class="overall-average"><?php echo $overall_average; ?></div>
                            <p>Overall Average</p>
                            <div class="overall-grade"><?php echo $overall_grade; ?></div>
                            <div class="stats-info">
                                <div class="stat-item">
                                    <span><?php echo $total_records; ?></span>
                                    <p>Total Records</p>
                                </div>
                                <div class="stat-item">
                                    <span><?php echo $total_records; ?></span>
                                    <p>Subjects</p>
                                </div>
                            </div>
                        </div>

                        <div class="grades-table-container">
                            <h3>Grade History</h3>
                            <table class="grades-table">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Exam</th>
                                        <th>Assignment</th>
                                        <th>Total</th>
                                        <th>Grade</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($grade = $result_grades->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                                        <td><?php echo $grade['exam_marks']; ?></td>
                                        <td><?php echo $grade['assignment_marks']; ?></td>
                                        <td><strong><?php echo $grade['total_marks']; ?></strong></td>
                                        <td><span class="grade-badge grade-<?php echo $grade['grade']; ?>"><?php echo $grade['grade']; ?></span></td>
                                        <td><?php echo date('M d, Y', strtotime($grade['created_at'])); ?></td>
                                        <td>
                                            <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this grade?');">
                                                <input type="hidden" name="grade_id" value="<?php echo $grade['id']; ?>">
                                                <button type="submit" name="delete_grade" style="background:none; border:none; color:red; cursor:pointer;" title="Delete Grade"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Real-time grade calculation
        const examInput = document.getElementById('examMarks');
        const assignmentInput = document.getElementById('assignmentMarks');
        const previewGrade = document.getElementById('previewGrade');
        const previewTotal = document.getElementById('previewTotal');

        function calculateGrade() {
            const exam = parseFloat(examInput.value) || 0;
            const assignment = parseFloat(assignmentInput.value) || 0;
            const total = exam + assignment;
            
            let grade = '-';
            if (total > 90) grade = 'A';
            else if (total >= 80) grade = 'B';
            else grade = 'C';
            
            previewTotal.textContent = total.toFixed(2);
            previewGrade.textContent = grade;
            previewGrade.className = 'grade-' + grade;
        }

        examInput.addEventListener('input', calculateGrade);
        assignmentInput.addEventListener('input', calculateGrade);
    </script>
</body>
</html>

<?php $conn->close(); ?>
