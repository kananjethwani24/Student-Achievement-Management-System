<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'student') {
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

$username = $_SESSION['username'] ?? 'Student';
$avatar = !empty($_SESSION['user']['avatar']) ? '../Achieve/uploads/'.$_SESSION['user']['avatar'] : 'avatar.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | SAMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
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
            <img src="<?php echo $avatar; ?>" alt="Avatar" class="sidebar-avatar" onerror="this.src='avatar.png'">
            <h3 class="sidebar-username"><?php echo htmlspecialchars($username); ?></h3>
        </div>
        <nav>
            <div class="sidebar-item active">
                <a href="student_dashboard.php"><i class="fas fa-home"></i>Dashboard</a>
            </div>
            <div class="sidebar-item">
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
        <div style="margin-bottom: 40px;">
            <p style="color: var(--accent-blue); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; margin-bottom: 10px;">Student Overview</p>
            <h2 style="margin: 0; font-size: 2.8rem;">Welcome Back, <?php echo htmlspecialchars($_SESSION["user"]["fname"]); ?> ✨</h2>
        </div>

        <div class="stats-grid">
            <div class="count-box">
                <div class="count-icon"><i class="fas fa-user-graduate"></i></div>
                <div>
                    <h3 style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 5px;">TOTAL STUDENTS</h3>
                    <div class="stat-value"><?php echo $total_students; ?></div>
                </div>
            </div>
            <div class="count-box">
                <div class="count-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                <div>
                    <h3 style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 5px;">TOTAL TEACHERS</h3>
                    <div class="stat-value"><?php echo $total_teachers; ?></div>
                </div>
            </div>
        </div>

        <div class="notice">
            <i class="fas fa-bullhorn fa-lg"></i>
            <marquee class="marquee" behavior="scroll" direction="left" scrollamount="6">
                Welcome to the Student Achievement Management System. Track your progress and celebrate your wins!
            </marquee>
        </div>
    </main>

    <aside class="right-sidebar">
        <!-- Calendar Section -->
        <div class="calendar-box">
            <div class="calendar-header">
                <h4 id="monthYear"></h4>
                <div style="display:flex; gap:10px;">
                    <i class="fas fa-chevron-left" id="prevMonth" style="cursor:pointer"></i>
                    <i class="fas fa-chevron-right" id="nextMonth" style="cursor:pointer"></i>
                </div>
            </div>
            <div class="calendar-days">
                <div>Su</div><div>Mo</div><div>Tu</div><div>We</div><div>Th</div><div>Fr</div><div>Sa</div>
            </div>
            <div class="calendar-dates" id="calendarDates"></div>
        </div>

        <!-- Quick Actions Section -->
        <div style="margin-top: 30px;">
            <h4 style="color: var(--text-primary); margin-bottom: 20px; font-weight: 700; font-size: 1.1rem;">Quick Actions</h4>
            <div style="display: grid; gap: 15px;">
                <a href="../Achieve/main.php" style="background: rgba(100, 126, 255, 0.1); border: 1px solid rgba(100, 126, 255, 0.2); padding: 15px; border-radius: 18px; text-decoration: none; display: flex; align-items: center; gap: 15px; transition: 0.3s;" onmouseover="this.style.background='rgba(100, 126, 255, 0.2)'" onmouseout="this.style.background='rgba(100, 126, 255, 0.1)'">
                    <div style="background: #647eff; width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff;">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div>
                        <p style="color: #fff; font-weight: 600; margin: 0; font-size: 0.9rem;">New Achievement</p>
                        <p style="color: var(--text-secondary); margin: 0; font-size: 0.75rem;">Upload certificates</p>
                    </div>
                </a>
                
                <a href="my_grades.php" style="background: rgba(157, 92, 252, 0.1); border: 1px solid rgba(157, 92, 252, 0.2); padding: 15px; border-radius: 18px; text-decoration: none; display: flex; align-items: center; gap: 15px; transition: 0.3s;" onmouseover="this.style.background='rgba(157, 92, 252, 0.2)'" onmouseout="this.style.background='rgba(157, 92, 252, 0.1)'">
                    <div style="background: #9d5cfc; width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff;">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <p style="color: #fff; font-weight: 600; margin: 0; font-size: 0.9rem;">Performance</p>
                        <p style="color: var(--text-secondary); margin: 0; font-size: 0.75rem;">View latest grades</p>
                    </div>
                </a>
            </div>
        </div>
    </aside>

    <script>
        // Simple Calendar Logic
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
                days += `<div class="calendar-date empty"></div>`;
            }
            for (let i = 1; i <= lastDay; i++) {
                if (i === new Date().getDate() && date.getMonth() === new Date().getMonth()) {
                    days += `<div class="calendar-date today">${i}</div>`;
                } else {
                    days += `<div class="calendar-date">${i}</div>`;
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
