<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'student') {
    header("Location: ../login.html");
    exit();
}
include '../db.php';

$sql_students = "SELECT COUNT(student_id) as total_students FROM student";
$result_students = $conn->query($sql_students);

if ($result_students->num_rows > 0) {
  $row = $result_students->fetch_assoc();
  $total_students = $row['total_students'];
} else {
  $total_students = 0;
}

$sql_teachers = "SELECT COUNT(teacher_id) as total_teachers FROM teacher";
$result_teachers = $conn->query($sql_teachers);

if ($result_teachers->num_rows > 0) {
  $row = $result_teachers->fetch_assoc();
  $total_teachers = $row['total_teachers'];
} else {
  $total_teachers = 0;
}

$conn->close();
?>


<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="admin_script.js"></script>

</head>
<body>
    <div class="header">
        <div class="header-title"><b>Dashboard</b></div>
        <div class="logout">
            <a href="../logout.php" class="button">Logout</a>
        </div>
    </div>
    <div class="container dashboard-layout">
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
            <div class="sidebar-item">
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

            <h2>Welcome to the Dashboard</h2>

            <div class="count-box">
                <i class="fas fa-user-graduate count-icon"></i>
                <h3>Total Students: <?php echo $total_students; ?></h3>
            </div>

            <div class="count-box">
                <i class="fas fa-chalkboard-teacher count-icon"></i>
                <h3>Total Teachers: <?php echo $total_teachers; ?></h3>
            </div>

            <div class="notice">
                <div class="notice-title"><i class="fas fa-bullhorn"></i> New Announcement:</div>
                <div>
                    <marquee class="marquee" direction="left" behavior="scroll" scrollamount="5" onmouseover="this.stop();" onmouseout="this.start();" onclick="window.location.href='../Achieve/main.php';">New achievemets can be viewed here.</marquee>
                </div>
            </div> 

        </div>

        <div class="right-sidebar">
            <div class="calendar-box">
                <div class="calendar-header">
                    <button class="calendar-nav" id="prevMonth">&lt;</button>
                    <div class="calendar-month" id="monthYear"></div>
                    <button class="calendar-nav" id="nextMonth">&gt;</button>
                </div>
                <div class="calendar-days">
                    <div class="calendar-day-name">Sun</div>
                    <div class="calendar-day-name">Mon</div>
                    <div class="calendar-day-name">Tue</div>
                    <div class="calendar-day-name">Wed</div>
                    <div class="calendar-day-name">Thu</div>
                    <div class="calendar-day-name">Fri</div>
                    <div class="calendar-day-name">Sat</div>
                </div>
                <div class="calendar-dates" id="calendarDates"></div>
            </div>
        </div>
    </div>

    <script>
        const monthYearElement = document.getElementById('monthYear');
        const calendarDatesElement = document.getElementById('calendarDates');
        const prevMonthButton = document.getElementById('prevMonth');
        const nextMonthButton = document.getElementById('nextMonth');

        let currentDate = new Date();

        function renderCalendar() {
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();

            const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
            monthYearElement.textContent = `${monthNames[month]} ${year}`;

            calendarDatesElement.innerHTML = '';

            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            const today = new Date();
            const isCurrentMonth = today.getFullYear() === year && today.getMonth() === month;

            for (let i = 0; i < firstDay; i++) {
                const emptyDate = document.createElement('div');
                emptyDate.classList.add('calendar-date', 'empty');
                calendarDatesElement.appendChild(emptyDate);
            }

            for (let i = 1; i <= daysInMonth; i++) {
                const dateElement = document.createElement('div');
                dateElement.classList.add('calendar-date');
                dateElement.textContent = i;

                if (isCurrentMonth && i === today.getDate()) {
                    dateElement.classList.add('today');
                }

                calendarDatesElement.appendChild(dateElement);
            }
        }

        prevMonthButton.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar();
        });

        nextMonthButton.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar();
        });

        renderCalendar();
    </script>

</body>
</html>
