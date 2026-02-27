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
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="grades_style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>
    
    <header class="header">
        <div class="header-title">SAMS DASHBOARD</div>
        <div class="logout">
            <a href="../logout.php" class="button">Logout</a>
        </div>
    </header>

    <div class="sidebar">
        <div class="sidebar-header">
            <?php 
                $avatar = !empty($_SESSION['user']['avatar']) ? '../Achieve/uploads/'.$_SESSION['user']['avatar'] : 'avatar.png';
                $username = $_SESSION['username'] ?? 'Student';
            ?>
            <img src="<?php echo $avatar; ?>" alt="Avatar" class="sidebar-avatar" onerror="this.src='avatar.png'">
            <h3 class="sidebar-username"><?php echo htmlspecialchars($username); ?></h3>
        </div>
        <nav>
            <div class="sidebar-item">
                <a href="student_dashboard.php"><i class="fas fa-home"></i>Dashboard</a>
            </div>
            <div class="sidebar-item active">
                <a href="my_grades.php"><i class="fas fa-graduation-cap"></i>My Grades</a>
            </div>
            <div class="sidebar-item">
                <a href="activity_log.php"><i class="fas fa-clock-rotate-left"></i>Activity Log</a>
            </div>
            <div class="sidebar-item">
                <a href="../Achieve/main.php"><i class="fas fa-trophy"></i>Achievement</a>
            </div>
        </nav>
    </div>

    <main class="content">
        <div class="main-workspace">
            <div style="margin-bottom: 40px;">
                <p style="color: var(--accent-blue); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; margin-bottom: 10px;">Academic Performance</p>
                <h2 style="margin: 0; font-size: 2.5rem;">My Grades & Analytics</h2>
            </div>

            <!-- Add Grade Section -->
            <div class="grade-form-container">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                    <h3 style="margin: 0;">Add New Record</h3>
                    <div class="grade-preview">
                        <span style="font-size: 0.8rem;">ESTIMATED: <strong id="previewGrade" style="font-size: 1.2rem;">-</strong></span>
                        <span style="font-size: 0.8rem; margin-left: 20px;">TOTAL: <strong id="previewTotal" style="font-size: 1.2rem;">0</strong></span>
                    </div>
                </div>

                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-error"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <form method="POST" class="grade-form">
                    <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 20px; align-items: flex-end;">
                        <div class="form-group" style="margin:0;">
                            <label>Subject</label>
                            <input type="text" name="subject_name" required placeholder="Enter Subject">
                        </div>
                        <div class="form-group" style="margin:0;">
                            <label>Exam</label>
                            <input type="number" name="exam_marks" step="0.01" min="0" max="100" required id="examMarks" placeholder="0-100">
                        </div>
                        <div class="form-group" style="margin:0;">
                            <label>Assignment</label>
                            <input type="number" name="assignment_marks" step="0.01" min="0" max="100" required id="assignmentMarks" placeholder="0-100">
                        </div>
                        <button type="submit" name="add_grade" class="btn-submit" style="padding: 16px; margin: 0;">Add</button>
                    </div>
                </form>
            </div>

            <!-- Performance History -->
            <div class="grades-table-container">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                    <h3 style="margin: 0;">Academic History</h3>
                    <span style="color: var(--text-secondary); font-size: 0.8rem; font-weight: 600;">Showing <?php echo $total_records; ?> records</span>
                </div>
                <table class="grades-table">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Exam</th>
                            <th>Assignment</th>
                            <th>Total</th>
                            <th>Grade</th>
                            <th>Date</th>
                            <th style="text-align: right;">Action</th>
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
                            <td><?php echo date('d M Y', strtotime($grade['created_at'])); ?></td>
                            <td style="text-align: right;">
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this record?');">
                                    <input type="hidden" name="grade_id" value="<?php echo $grade['id']; ?>">
                                    <button type="submit" name="delete_grade" style="background:none; border:none; color:rgba(248, 113, 113, 0.6); cursor:pointer; font-size: 1.1rem;" title="Delete Record"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <aside class="right-sidebar">
        <!-- Quick Stats Panel -->
        <div class="stats-card pink-glow">
            <p style="color: rgba(255,255,255,0.7); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">Overall Average</p>
            <div class="overall-average"><?php echo $overall_average; ?>%</div>
            <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 20px;">
                <div>
                    <p style="color: rgba(255,255,255,0.6); margin: 0; font-size: 0.7rem;">Final Grade</p>
                    <div class="overall-grade"><?php echo $overall_grade; ?></div>
                </div>
                <div style="text-align: right;">
                    <p style="color: rgba(255,255,255,0.6); margin: 0; font-size: 0.7rem;">Total Credits</p>
                    <p style="color: #fff; font-weight: 800; font-size: 1.2rem; margin: 0;"><?php echo $total_records * 3; ?></p>
                </div>
            </div>
        </div>

        <div style="margin-top: 40px;">
            <h4 style="color: var(--text-primary); margin-bottom: 20px; font-weight: 700; font-size: 1.1rem;">Academic Tips</h4>
            <div class="notice" style="margin-top: 0; padding: 20px; font-size: 0.85rem; line-height: 1.6;">
                <i class="fas fa-lightbulb"></i>
                <div>
                    Maintain an average above 90% to qualify for the **Dean's List** this semester.
                </div>
            </div>
        </div>
    </aside>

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
