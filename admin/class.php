<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../login.html");
    exit();
}
include '../db.php';
$username = $_SESSION['username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Classes | SAMS Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        .class-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.05), rgba(255,255,255,0.02));
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: 0.3s;
            text-decoration: none;
            display: block;
        }
        .class-card:hover {
            transform: translateY(-5px);
            border-color: #647eff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>

    <header class="header">
        <div class="header-title">ADMIN CONTROL CENTER</div>
        <div class="logout">
            <a href="login.html" class="button">Logout</a>
        </div>
    </header>

    <div class="main-wrapper">
        <div class="sidebar">
            <div class="welcome-box">
                <img src="avatar.png" alt="Avatar" class="welcome-avatar">
                <h3 style="margin:0; font-weight:800; color: #fff;"><?php echo htmlspecialchars($username); ?></h3>
                <span style="color:var(--accent-blue); font-size: 0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:1px; display:block; margin-top:5px;">System Controller</span>
            </div>
            <nav class="sidebar-nav">
                <a href="admin_dashboard.php" class="sidebar-item">
                    <i class="fas fa-gauge"></i><span>Dashboard</span>
                </a>
                <a href="class.php" class="sidebar-item active">
                    <i class="fas fa-school"></i><span>Class</span>
                </a>
                <a href="student.html" class="sidebar-item">
                    <i class="fas fa-users-viewfinder"></i><span>Student</span>
                </a>
                <a href="teacher.html" class="sidebar-item">
                    <i class="fas fa-user-tie"></i><span>Teacher</span>
                </a>
                <a href="enrollment.php" class="sidebar-item">
                    <i class="fas fa-chart-column"></i><span>Enrollment</span>
                </a>
                <a href="../Achieve/main.php" class="sidebar-item">
                    <i class="fas fa-trophy"></i><span>Achievement</span>
                </a>
            </nav>
        </div>

        <main class="content">
            <div style="margin-bottom: 40px;">
                <p style="color: #647eff; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; margin-bottom: 10px;">Academic Structure</p>
                <h2 style="margin: 0; font-size: 2.5rem; font-weight:800;">Class Directory 📚</h2>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <a href="1st_year_students.php" class="class-card">
                    <div style="font-size:2rem; margin-bottom:10px;">1️⃣</div>
                    <h3 style="color:#fff; margin:0;">First Year</h3>
                </a>
                <a href="2nd_year_students.php" class="class-card">
                    <div style="font-size:2rem; margin-bottom:10px;">2️⃣</div>
                    <h3 style="color:#fff; margin:0;">Second Year</h3>
                </a>
                <a href="3rd_year_students.php" class="class-card">
                    <div style="font-size:2rem; margin-bottom:10px;">3️⃣</div>
                    <h3 style="color:#fff; margin:0;">Third Year</h3>
                </a>
                <a href="4th_year_students.php" class="class-card">
                    <div style="font-size:2rem; margin-bottom:10px;">4️⃣</div>
                    <h3 style="color:#fff; margin:0;">Fourth Year</h3>
                </a>
                <a href="5th_year_students.php" class="class-card">
                    <div style="font-size:2rem; margin-bottom:10px;">5️⃣</div>
                    <h3 style="color:#fff; margin:0;">Fifth Year</h3>
                </a>
            </div>
        </main>

        <aside class="right-sidebar">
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

            <div style="margin-top: 30px;">
                <h4 style="color: var(--text-primary); margin-bottom: 20px; font-weight: 700; font-size: 1.1rem;">Admin Terminal</h4>
                <div style="display: grid; gap: 15px;">
                    <a href="enrollment.php" style="background: rgba(100, 126, 255, 0.1); border: 1px solid rgba(100, 126, 255, 0.2); padding: 15px; border-radius: 18px; text-decoration: none; display: flex; align-items: center; gap: 15px; transition: 0.3s;" onmouseover="this.style.background='rgba(100, 126, 255, 0.2)'" onmouseout="this.style.background='rgba(100, 126, 255, 0.1)'">
                        <div style="background: #647eff; width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff;">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div>
                            <p style="color: #fff; font-weight: 600; margin: 0; font-size: 0.9rem;">Enrollment Stats</p>
                            <p style="color: var(--text-secondary); margin: 0; font-size: 0.75rem;">View growth logs</p>
                        </div>
                    </a>
                </div>
            </div>
        </aside>
    </div>

    <script src="script.js"></script>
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
            for (let x = firstDayIndex; x > 0; x--) { days += `<div class="calendar-date empty"></div>`; }
            for (let i = 1; i <= lastDay; i++) {
                if (i === new Date().getDate() && date.getMonth() === new Date().getMonth()) { days += `<div class="calendar-date today">${i}</div>`; }
                else { days += `<div class="calendar-date">${i}</div>`; }
            }
            calendarDates.innerHTML = days;
        }
        document.getElementById('prevMonth').addEventListener('click', () => { date.setMonth(date.getMonth() - 1); renderCalendar(); });
        document.getElementById('nextMonth').addEventListener('click', () => { date.setMonth(date.getMonth() + 1); renderCalendar(); });
        renderCalendar();
    </script>
</body>
</html>
