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
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="activity_log_style.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            <div class="sidebar-item">
                <a href="my_grades.php"><i class="fas fa-graduation-cap"></i>My Grades</a>
            </div>
            <div class="sidebar-item active">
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
                <p style="color: var(--accent-blue); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; margin-bottom: 10px;">Activity Tracking</p>
                <h2 style="margin: 0; font-size: 2.5rem;">Daily Progress Log</h2>
            </div>
            
            <div class="activity-container">
                <!-- Form -->
                <div class="activity-form-card">
                    <h3>Add Activity</h3>
                    <?php if (isset($success_message)) echo "<div class='alert alert-success'>$success_message</div>"; ?>
                    
                    <form method="POST">
                        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 20px; align-items: flex-end;">
                            <div class="form-group" style="margin:0;">
                                <label>Activity Description</label>
                                <input type="text" name="activity_name" required placeholder="e.g. Coding, Research, Sports">
                            </div>
                            <div class="form-group" style="margin:0;">
                                <label>Hours Spent</label>
                                <input type="number" name="hours" step="0.5" required placeholder="0.0">
                            </div>
                            <button type="submit" name="add_activity" class="btn-submit" style="padding: 16px; margin: 0;">Log Hours</button>
                        </div>
                    </form>
                </div>

                <!-- History Table -->
                <div class="activity-list">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                        <h3 style="margin: 0;">Activity History</h3>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Activity</th>
                                <th>Hours</th>
                                <th>Date</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if ($activities->num_rows > 0) {
                                while($row = $activities->fetch_assoc()) {
                                    echo "<tr>
                                        <td>".htmlspecialchars($row['activity_name'])."</td>
                                        <td><span style='color: var(--accent-blue); font-weight: 700;'>".$row['hours']." hrs</span></td>
                                        <td>".date('d M Y', strtotime($row['created_at']))."</td>
                                        <td style='text-align: right;'>
                                            <form method='POST' onsubmit='return confirm(\"Delete this entry?\");' style='margin:0;'>
                                                <input type='hidden' name='activity_id' value='".$row['id']."'>
                                                <button type='submit' name='delete_activity' style='background:none; border:none; color:rgba(248, 113, 113, 0.6); cursor:pointer; font-size: 1.1rem;'><i class='fas fa-trash-alt'></i></button>
                                            </form>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' style='text-align:center; padding: 30px; color: var(--text-secondary);'>No logs found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <aside class="right-sidebar">
        <!-- Time Distribution Panel -->
        <div class="chart-card">
            <h4 style="color: var(--text-primary); margin-bottom: 15px; font-weight: 700;">Time Distribution</h4>
            <div style="width: 100%; height: 250px;">
                <canvas id="activityChart"></canvas>
            </div>
        </div>

        <div style="margin-top: 40px;">
            <h4 style="color: var(--text-primary); margin-bottom: 20px; font-weight: 700; font-size: 1.1rem;">Log Summary</h4>
            <div class="notice" style="margin-top: 0; padding: 25px; display: block; background: rgba(100, 126, 255, 0.1); border: 1px solid rgba(100, 126, 255, 0.2);">
                <div style="margin-bottom: 15px;">
                    <span style="color: var(--text-secondary); font-size: 0.8rem;">TOTAL HOURS LOGGED</span>
                    <div style="font-size: 2rem; font-weight: 900; color: #fff;">
                        <?php 
                        $total_h = 0;
                        foreach($data as $h) $total_h += $h;
                        echo $total_h;
                        ?> hrs
                    </div>
                </div>
                <div>
                    <span style="color: var(--text-secondary); font-size: 0.8rem;">MOST ACTIVE ACTIVITY</span>
                    <div style="font-size: 1.1rem; font-weight: 700; color: var(--accent-purple);">
                        <?php echo !empty($labels) ? $labels[0] : 'None'; ?>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <script>
        const ctx = document.getElementById('activityChart').getContext('2d');
        const activityChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($data); ?>,
                    backgroundColor: [
                        '#647eff',
                        '#9d5cfc',
                        '#ff6b6b',
                        '#4ade80',
                        '#fbbf24',
                        '#f472b6'
                    ],
                    borderWidth: 0,
                    hoverOffset: 20
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#a0aec0',
                            padding: 20,
                            font: {
                                family: "'Plus Jakarta Sans', sans-serif",
                                size: 11
                            },
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(11, 14, 20, 0.9)',
                        titleColor: '#fff',
                        bodyColor: '#a0aec0',
                        padding: 15,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.formattedValue + ' hrs';
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>
