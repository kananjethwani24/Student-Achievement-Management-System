<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'teacher') {
    header("Location: ../login.html");
    exit();
}
$username = $_SESSION['username'] ?? 'Teacher';
$avatar = !empty($_SESSION['user']['avatar']) ? '../Achieve/uploads/'.$_SESSION['user']['avatar'] : 'avatar.png';
$target_year = 'III';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3rd Year Students | SAMS</title>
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
            <div style="margin-bottom: 35px;">
                <p style="color: var(--accent-blue); font-weight: 700; text-transform: uppercase; letter-spacing: 2.5px; font-size: 0.75rem; margin-bottom: 8px;">Class Registry</p>
                <h2 style="margin: 0; font-size: 2.4rem; font-weight: 800;">3rd Year Scholar Records 📖</h2>
            </div>

            <div class="premium-table-container">
                <table class="premium-table student-table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Scholar Name</th>
                            <th>Reg. No</th>
                            <th>Roll</th>
                            <th>Mail ID</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            include 'db.php';
                            $stmt = $conn->prepare("SELECT * FROM student WHERE year = ? ORDER BY first_name ASC");
                            $stmt->bind_param("s", $target_year);
                            $stmt->execute();
                            $result = $stmt->get_result();
                
                            if ($result->num_rows > 0) {
                                $count = 1;
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td style='opacity:0.6; font-weight:800;'>".str_pad($count, 2, "0", STR_PAD_LEFT)."</td>";
                                    echo "<td>
                                            <div style='font-weight:700; color:#fff;'>".htmlspecialchars($row['first_name'])." ".htmlspecialchars($row['last_name'])."</div>
                                          </td>";
                                    echo "<td style='font-family:monospace; font-weight:600;'>".htmlspecialchars($row['register_no'])."</td>";
                                    echo "<td style='font-weight:700;'>".htmlspecialchars($row['roll_no'])."</td>";
                                    echo "<td style='font-size:0.8rem; opacity:0.8;'>".htmlspecialchars($row['email'])."</td>";
                                    echo "<td>
                                            <div style='display:flex; gap:8px;'>
                                                <button class='btn-action' onclick='viewDetails(".(int)$row['student_id'].")' title='View Details'><i class='fas fa-eye'></i></button>
                                                <button class='btn-action' style='color:#f43f5e; border-color:rgba(244, 63, 94, 0.2);' onclick='deleteStudent(".(int)$row['student_id'].")' title='Delete Record'><i class='fas fa-trash'></i></button>
                                            </div>
                                          </td>";
                                    echo "</tr>";
                                    $count++;
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center py-5'>No records found for this academic year.</td></tr>";
                            }
                            $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div class="glass-panel" style="padding: 24px;">
                <h4 style="color: #fff; margin-bottom: 20px; font-weight: 800; font-size: 1.1rem;">Yearly Filters</h4>
                <div style="position:relative;">
                    <i class="fas fa-search" style="position:absolute; left:15px; top:12px; opacity:0.5;"></i>
                    <input type="text" id="searchInput" onkeyup="searchStudents()" placeholder="Filter class..." 
                           style="width: 100%; background: rgba(255,255,255,0.03); border: 1px solid var(--glass-border); padding: 10px 15px 10px 40px; border-radius: 12px; color: #fff; font-weight: 600; outline: none;">
                </div>
            </div>
            
            <div class="glass-panel" style="padding: 24px;">
                <h4 style="color: #fff; margin-bottom: 15px; font-weight: 800; font-size: 1.1rem;">Quick Navigation</h4>
                <div style="display: grid; gap: 10px;">
                    <a href="class.php" class="sidebar-item" style="background: rgba(255,255,255,0.03);"><i class="fas fa-arrow-left"></i><span>Back to Batches</span></a>
                    <button onclick="window.print()" class="sidebar-item" style="background: rgba(255,255,255,0.03); width:100%; border:none; text-align:left; cursor:pointer;"><i class="fas fa-print"></i><span>Print Class List</span></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Student Details Modal Placeholder -->
    <div id="studentDetailsContent"></div>

    <script>
        function viewDetails(student_id) {
            $.ajax({
                type: "GET",
                url: "get_student_details.php?student_id=" + student_id,
                success: function(response) {
                    $("#studentDetailsContent").html(response);
                }
            });
        }

        function deleteStudent(student_id) {
            if (confirm("Permanently remove this scholar record from the vault?")) {
                $.ajax({
                    type: "GET",
                    url: "delete_student.php?student_id=" + student_id,
                    success: function(response) {
                        if (response.trim() === 'success') {
                            location.reload();
                        } else {
                            alert('Error: Access Denied.');
                        }
                    }
                });
            }
        }

        function searchStudents() {
            let filter = document.getElementById("searchInput").value.toUpperCase();
            let rows = document.querySelectorAll(".student-table tbody tr");
            rows.forEach(row => {
                let text = row.textContent || row.innerText;
                row.style.display = text.toUpperCase().includes(filter) ? "" : "none";
            });
        }
    </script>
</body>
</html>
