<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'teacher') {
    header("Location: ../login.html");
    exit();
}
$username = $_SESSION['username'] ?? 'Teacher';
$avatar = !empty($_SESSION['user']['avatar']) ? '../Achieve/uploads/'.$_SESSION['user']['avatar'] : 'avatar.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management | SAMS Teacher</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        .class-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }
        .class-card {
            padding: 40px;
            text-align: center;
            text-decoration: none;
            display: block;
            transition: 0.4s;
        }
        .class-card i {
            font-size: 3.5rem;
            margin-bottom: 25px;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .class-card h3 {
            color: #fff;
            font-size: 1.6rem;
            font-weight: 800;
        }
        .class-card p {
            color: var(--text-secondary);
            margin-top: 10px;
            font-size: 0.95rem;
            line-height: 1.5;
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
                <img src="<?php echo $avatar; ?>" alt="Avatar" class="welcome-avatar" onerror="this.src='avatar.png'">
                <h3 style="margin:0; font-weight:800; color: #fff;"><?php echo htmlspecialchars($username); ?></h3>
                <span style="color:var(--accent-purple); font-size: 0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:1px; display:block; margin-top:5px;">Faculty Console</span>
            </div>
            <nav class="sidebar-nav">
                <a href="teacher_dashboard.php" class="sidebar-item">
                    <i class="fas fa-chart-line"></i><span>Dashboard</span>
                </a>
                <a href="class.php" class="sidebar-item">
                    <i class="fas fa-chalkboard"></i><span>Classes</span>
                </a>
                <a href="student.php" class="sidebar-item active">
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
                <p style="color: var(--accent-blue); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; margin-bottom: 10px;">Scholar Administration</p>
                <h2 style="margin: 0; font-size: 2.6rem; font-weight: 800;">Student Management 📓</h2>
            </div>

            <div class="class-grid">
                <a href="view_students.php" class="class-card glass-panel">
                    <i class="fas fa-eye"></i>
                    <h3>View Scholars</h3>
                    <p>Access the unified database of all enrolled students, their details, and academic status.</p>
                </a>
                <a href="add_student.html" class="class-card glass-panel">
                    <i class="fas fa-user-plus"></i>
                    <h3>Enroll New</h3>
                    <p>Initiate a new student registration into the system with full metadata and credentials.</p>
                </a>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div class="glass-panel" style="padding: 24px;">
                 <h4 style="color: #fff; margin-bottom: 15px; font-weight: 800; font-size: 1.1rem; display:flex; align-items:center; gap:10px;">
                    <i class="fas fa-info-circle" style="color: var(--accent-blue);"></i> Management Tips
                 </h4>
                 <ul style="color: var(--text-secondary); font-size: 0.85rem; padding-left: 20px; display: grid; gap: 10px; font-weight:500;">
                     <li>Use filters in the 'View Scholars' page for faster lookups.</li>
                     <li>Ensure register numbers are unique before adding new scholars.</li>
                     <li>Achievement data syncs automatically with student IDs.</li>
                 </ul>
            </div>
        </div>
    </div>
</body>
</html>
