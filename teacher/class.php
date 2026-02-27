<?php
include 'db.php';

$total_students_by_year = array();

$roman_to_arabic = array('I' => 1, 'II' => 2, 'III' => 3, 'IV' => 4, 'V' => 5);

foreach ($roman_to_arabic as $roman => $arabic) {
    $sql = "SELECT COUNT(student_id) as total_students FROM student WHERE year = '$roman'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $total_students_by_year[$roman] = $row['total_students'];
    } else {
        $total_students_by_year[$roman] = 0;
    }
}
$conn->close();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Classes | SAMS Teacher</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        .class-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }
        .class-card {
            padding: 35px;
            text-align: center;
            text-decoration: none;
            display: block;
            position: relative;
            overflow: hidden;
        }
        .class-card i {
            font-size: 3rem;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            transition: 0.4s;
        }
        .class-card:hover i {
            transform: scale(1.1) rotate(5deg);
        }
        .class-card h3 {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 5px;
        }
        .class-card p {
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.9rem;
        }
        .class-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(100, 126, 255, 0.1);
            color: var(--accent-blue);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
        }
    </style>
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
                <img src="<?php echo !empty($_SESSION['user']['avatar']) ? '../Achieve/uploads/'.$_SESSION['user']['avatar'] : 'avatar.png'; ?>" 
                     alt="Avatar" class="welcome-avatar" onerror="this.src='avatar.png'">
                <h3 style="margin:0; font-weight:800; color: #fff;"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Teacher'); ?></h3>
                <span style="color:var(--accent-blue); font-size: 0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:1px; display:block; margin-top:5px;">Professional Faculty</span>
            </div>
            <nav class="sidebar-nav">
                <a href="teacher_dashboard.php" class="sidebar-item">
                    <i class="fas fa-chart-line"></i><span>Dashboard</span>
                </a>
                <a href="class.php" class="sidebar-item active">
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
                <p style="color: var(--accent-purple); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; margin-bottom: 10px;">Academic Console</p>
                <h2 style="margin: 0; font-size: 2.5rem; font-weight: 800;">Manage Your Classes 🏫</h2>
            </div>

            <div class="class-grid">
                <?php 
                $years = [
                    'I' => ['name' => '1st Year', 'link' => '1st_year_students.php'],
                    'II' => ['name' => '2nd Year', 'link' => '2nd_year_students.php'],
                    'III' => ['name' => '3rd Year', 'link' => '3rd_year_students.php'],
                    'IV' => ['name' => '4th Year', 'link' => '4th_year_students.php'],
                    'V' => ['name' => '5th Year', 'link' => '5th_year_students.php']
                ];

                foreach($years as $year_key => $details): ?>
                    <a href="<?php echo $details['link']; ?>" class="class-card glass-panel">
                        <span class="class-badge">Batch <?php echo $year_key; ?></span>
                        <i class="fas fa-graduation-cap"></i>
                        <h3><?php echo $details['name']; ?></h3>
                        <p><?php echo $total_students_by_year[$year_key]; ?> Active Students</p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div class="glass-panel" style="padding: 24px;">
                <h4 style="color: #fff; margin-bottom: 20px; font-weight: 800; font-size: 1.1rem; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-bolt" style="color: var(--accent-purple);"></i> Quick Tools
                </h4>
                <div style="display: grid; gap: 15px;">
                    <a href="view_students.php" class="sidebar-item" style="background: rgba(255,255,255,0.03);">
                        <i class="fas fa-users-viewfinder"></i><span>View All Students</span>
                    </a>
                    <a href="add_student.html" class="sidebar-item" style="background: rgba(255,255,255,0.03);">
                        <i class="fas fa-plus-circle"></i><span>Enroll New Student</span>
                    </a>
                </div>
            </div>

            <div class="glass-panel" style="padding: 24px;">
                 <h4 style="color: #fff; margin-bottom: 15px; font-weight: 800; font-size: 1.1rem;">Class Status</h4>
                 <div class="welcome-stats" style="background: rgba(255,255,255,0.02); border-radius: 12px; padding: 15px;">
                     <div class="d-flex justify-content-between mb-2">
                         <span style="color: var(--text-secondary); font-size: 0.8rem;">Ongoing Sem</span>
                         <span style="color: var(--accent-blue); font-weight: 700;">Even '26</span>
                     </div>
                     <div class="d-flex justify-content-between">
                         <span style="color: var(--text-secondary); font-size: 0.8rem;">Exam Status</span>
                         <span style="color: #10b981; font-weight: 700;">Active</span>
                     </div>
                 </div>
            </div>
        </div>
    </div>
</body>
</html>
