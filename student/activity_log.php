<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'student') {
    header("Location: ../login.html");
    exit();
}
include '../db.php';

$student_id = $_SESSION['user_id'];

// Handle Add Activity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_activity'])) {
    $activity_name = $_POST['activity_name'];
    $hours = floatval($_POST['hours']);
    
    $sql = "INSERT INTO student_activities (student_id, activity_name, hours) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isd", $student_id, $activity_name, $hours);
    
    if ($stmt->execute()) {
        $success_message = "Activity added successfully!";
    } else {
        $error_message = "Error adding activity.";
    }
}

// Handle Delete Activity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_activity'])) {
    $activity_id = $_POST['activity_id'];
    $sql = "DELETE FROM student_activities WHERE id = ? AND student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $activity_id, $student_id);
    if ($stmt->execute()) {
        $del_msg = "Activity deleted.";
    }
}

// Fetch Activities for Chart and List
$sql_activities = "SELECT * FROM student_activities WHERE student_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql_activities);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$activities = $stmt->get_result();

// Fetch Data for Chart (Grouped)
$sql_chart = "SELECT activity_name, SUM(hours) as total_hours FROM student_activities WHERE student_id = ? GROUP BY activity_name";
$stmt_chart = $conn->prepare($sql_chart);
$stmt_chart->bind_param("i", $student_id);
$stmt_chart->execute();
$chart_data = $stmt_chart->get_result();

$labels = [];
$data = [];
while($row = $chart_data->fetch_assoc()) {
    $labels[] = $row['activity_name'];
    $data[] = $row['total_hours'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Activity Log</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="grades_style.css"> <!-- Reusing grades style for consistency -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .activity-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .activity-form-card {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            min-width: 300px;
        }
        .chart-card {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            min-width: 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .activity-list {
            margin-top: 20px;
            width: 100%;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background-color: #f8f9fa; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-title"><b>Activity Log</b></div>
        <div class="logout">
            <a href="../logout.php" class="button">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="sidebar">
            <div class="sidebar-header">
                <img src="avatar.png" alt="Avatar" class="sidebar-avatar">
                <h3 class="sidebar-username">Student</h3>
            </div>
            <div class="sidebar-item">
                <i class="fas fa-home count-icon"></i><a href="student_dashboard.php">Dashboard</a>
            </div>
            <div class="sidebar-item">
                <i class="fas fa-graduation-cap count-icon"></i><a href="my_grades.php">My Grades</a>
            </div>
            <div class="sidebar-item active">
                <i class="fas fa-clock count-icon"></i><a href="activity_log.php">Activity Log</a>
            </div>
            <div class="sidebar-item">
                <i class="far fa-calendar-alt count-icon"></i><a href="../Achieve/main.php">Achievement</a>
            </div>
        </div>

        <div class="content">
            <h2 style="margin-bottom: 20px;">Activity Tracking</h2>
            
            <div class="activity-container">
                <!-- Form -->
                <div class="activity-form-card">
                    <h3>Add Activity</h3>
                    <?php if (isset($success_message)) echo "<div class='alert alert-success'>$success_message</div>"; ?>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label>Activity Name:</label>
                            <input type="text" name="activity_name" required placeholder="e.g. Coding, Reading, Sports">
                        </div>
                        <div class="form-group">
                            <label>Hours Spent:</label>
                            <input type="number" name="hours" step="0.5" required placeholder="e.g. 2.5">
                        </div>
                        <button type="submit" name="add_activity" class="btn-submit" style="width: 100%; padding: 10px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer;">Add Activity</button>
                    </form>
                </div>

                <!-- Chart -->
                <div class="chart-card">
                    <h3>Time Distribution</h3>
                    <div style="width: 300px; height: 300px;">
                        <canvas id="activityChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- List -->
            <div class="activity-list">
                <h3>Activity History</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Activity</th>
                            <th>Hours</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($activities->num_rows > 0) {
                            while($row = $activities->fetch_assoc()) {
                                echo "<tr>
                                    <td>".htmlspecialchars($row['activity_name'])."</td>
                                    <td>".$row['hours']."</td>
                                    <td>".date('M d, Y', strtotime($row['created_at']))."</td>
                                    <td>
                                        <form method='POST' onsubmit='return confirm(\"Delete this entry?\");' style='margin:0;'>
                                            <input type='hidden' name='activity_id' value='".$row['id']."'>
                                            <button type='submit' name='delete_activity' style='background:none; border:none; color:red; cursor:pointer;'><i class='fas fa-trash'></i></button>
                                        </form>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No activities logged yet.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('activityChart').getContext('2d');
        const activityChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: 'Hours Spent',
                    data: <?php echo json_encode($data); ?>,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>
