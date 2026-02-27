<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'teacher') {
    header("Location: ../login.html");
    exit();
}
include '../db.php';

$total_students = 0;
$total_teachers = 0;

$res1 = $conn->query("SELECT COUNT(student_id) as count FROM student");
if($res1) { $row = $res1->fetch_assoc(); $total_students = $row['count']; }

$res2 = $conn->query("SELECT COUNT(teacher_id) as count FROM teacher");
if($res2) { $row = $res2->fetch_assoc(); $total_teachers = $row['count']; }

$conn->close();

$username = $_SESSION['username'] ?? 'Teacher';
$avatar = !empty($_SESSION['user']['avatar']) ? '../Achieve/uploads/'.$_SESSION['user']['avatar'] : 'avatar.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard | SAMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <header class="header">
        <div class="header-title">SAMS TEACHER PORTAL</div>
        <div class="logout">
            <a href="../logout.php" class="button">Logout</a>
        </div>
    </header>

    <div class="main-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="welcome-box">
                <img src="<?php echo $avatar; ?>" alt="Avatar" class="welcome-avatar" onerror="this.src='avatar.png'">
                <h3 style="margin:0; font-weight:800; color: #fff;"><?php echo htmlspecialchars($username); ?></h3>
                <span style="color:var(--accent-blue); font-size: 0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:1px; display:block; margin-top:5px;">Professor</span>
            </div>
            <nav class="sidebar-nav">
                <a href="teacher_dashboard.php" class="sidebar-item active">
                    <i class="fas fa-chart-line"></i><span>Dashboard</span>
                </a>
                <a href="class.php" class="sidebar-item">
                    <i class="fas fa-chalkboard"></i><span>Classes</span>
                </a>
                <a href="student.php" class="sidebar-item">
                    <i class="fas fa-user-graduate"></i><span>Students</span>
                </a>
                <a href="../Achieve/main.php" class="sidebar-item">
                    <i class="fas fa-calendar-alt"></i><span>Achievement</span>
                </a>
            </nav>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <div style="margin-bottom: 40px;">
                <p style="color: var(--accent-blue); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; margin-bottom: 10px;">Faculty Overview</p>
                <h2 style="margin: 0; font-size: 2.8rem; font-weight:800;">Welcome, Professor <?php echo htmlspecialchars($username); ?> 📖</h2>
            </div>

            <div class="stat-container">
                <div class="stat-card-bold">
                    <div class="stat-icon-bold"><i class="fas fa-users"></i></div>
                    <div class="stat-info-bold">
                        <div class="label">Active Scholars</div>
                        <div class="value"><?php echo number_format($total_students); ?></div>
                    </div>
                </div>
                <div class="stat-card-bold">
                    <div class="stat-icon-bold"><i class="fas fa-user-shield"></i></div>
                    <div class="stat-info-bold">
                        <div class="label">Faculty Council</div>
                        <div class="value"><?php echo number_format($total_teachers); ?></div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Insights -->
            <div class="glass-panel" style="margin-top: 40px; padding: 35px;">
                <h3 style="margin-bottom: 25px; font-weight: 800; display:flex; align-items:center; gap:15px;">
                    <i class="fas fa-lightbulb" style="color: var(--accent-purple);"></i> System Insights
                </h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                    <div style="background: rgba(255,255,255,0.02); padding: 20px; border-radius: 20px; border: 1px solid var(--glass-border);">
                        <h4 style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 10px; text-transform:uppercase; letter-spacing:1px;">Registration Trend</h4>
                        <div style="color: #10b981; font-weight: 800; font-size: 1.5rem;">+12.5% <span style="font-size:0.8rem; opacity:0.6; font-weight:400;">vs last month</span></div>
                    </div>
                    <div style="background: rgba(255,255,255,0.02); padding: 20px; border-radius: 20px; border: 1px solid var(--glass-border);">
                        <h4 style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 10px; text-transform:uppercase; letter-spacing:1px;">Achievement Velocity</h4>
                        <div style="color: var(--accent-blue); font-weight: 800; font-size: 1.5rem;">8.4 <span style="font-size:0.8rem; opacity:0.5; font-weight:400;">Avg. Points</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <!-- Calendar Section -->
            <div class="glass-panel" style="padding: 24px;">
                <div class="calendar-header" style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                    <h4 id="monthYear" style="margin:0; font-weight:800; color:#fff; font-size: 1rem;"></h4>
                    <div style="display:flex; gap:12px;">
                        <i class="fas fa-chevron-left" id="prevMonth" style="cursor:pointer; opacity:0.6;"></i>
                        <i class="fas fa-chevron-right" id="nextMonth" style="cursor:pointer; opacity:0.6;"></i>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; font-size: 0.7rem; color: var(--text-secondary); font-weight: 800; margin-bottom: 10px; text-transform: uppercase;">
                    <div>Su</div><div>Mo</div><div>Tu</div><div>We</div><div>Th</div><div>Fr</div><div>Sa</div>
                </div>
                <div id="calendarDates" style="display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; gap: 4px;"></div>
            </div>

            <!-- Quick Actions Section -->
            <div class="glass-panel" style="padding: 24px;">
                <h4 style="color: #fff; margin-bottom: 20px; font-weight: 800; font-size: 1.1rem;">Faculty High-Priority</h4>
                <div style="display: grid; gap: 12px;">
                    <a href="class.php" class="sidebar-item" style="background: rgba(100, 126, 255, 0.05); border: 1px solid rgba(100,126,255,0.1);">
                        <i class="fas fa-plus"></i><span>Manage Classes</span>
                    </a>
                    <a href="view_students.php" class="sidebar-item" style="background: rgba(157, 92, 252, 0.05); border: 1px solid rgba(157,92,252,0.1);">
                        <i class="fas fa-users-cog"></i><span>Review Records</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const monthYear = document.getElementById('monthYear');
        const calendarDates = document.getElementById('calendarDates');
        let date = new Date();

        function renderCalendar() {
            date.setDate(1);
            const firstDayIndex = date.getDay();
            const lastDay = new Date(date.getFullYear(), date.getMonth() + 1, 0).getDate();
            const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
            monthYear.innerHTML = monthNames[date.getMonth()] + " " + date.getFullYear();
            let days = "";
            for (let x = firstDayIndex; x > 0; x--) {
                days += `<div style="height:32px;"></div>`;
            }
            for (let i = 1; i <= lastDay; i++) {
                if (i === new Date().getDate() && date.getMonth() === new Date().getMonth() && date.getFullYear() === new Date().getFullYear()) {
                    days += `<div style="height:32px; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg, var(--accent-blue), var(--accent-purple)); color:#000; font-weight:800; border-radius:8px; font-size:0.8rem;">${i}</div>`;
                } else {
                    days += `<div style="height:32px; display:flex; align-items:center; justify-content:center; color:var(--text-primary); font-size:0.8rem; font-weight:500; border-radius:8px; transition:0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='transparent'">${i}</div>`;
                }
            }
            calendarDates.innerHTML = days;
        }

        document.getElementById('prevMonth').addEventListener('click', () => { date.setMonth(date.getMonth() - 1); renderCalendar(); });
        document.getElementById('nextMonth').addEventListener('click', () => { date.setMonth(date.getMonth() + 1); renderCalendar(); });
        renderCalendar();
    </script>
</body>
</html>
