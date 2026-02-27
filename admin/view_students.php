<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: login.html");
    exit();
}
include 'db.php';
$username = $_SESSION['username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Students | SAMS Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="view_student_style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>
    <header class="header">
        <div class="header-title">ADMIN CONTROL CENTER</div>
        <div class="logout"><a href="login.html" class="button">Logout</a></div>
    </header>
    <div class="main-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="welcome-box">
                <img src="avatar.png" alt="Avatar" class="welcome-avatar">
                <h3 style="margin:0; font-weight:800; color: #fff;"><?php echo htmlspecialchars($username); ?></h3>
                <span style="color:var(--accent-blue); font-size: 0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:1px; display:block; margin-top:5px;">System Controller</span>
            </div>
            <nav class="sidebar-nav">
                <a href="admin_dashboard.php" class="sidebar-item"><i class="fas fa-gauge"></i><span>Dashboard</span></a>
                <a href="class.php" class="sidebar-item"><i class="fas fa-school"></i><span>Class</span></a>
                <a href="student.html" class="sidebar-item active"><i class="fas fa-users-viewfinder"></i><span>Student</span></a>
                <a href="teacher.html" class="sidebar-item"><i class="fas fa-user-tie"></i><span>Teacher</span></a>
                <a href="enrollment.php" class="sidebar-item"><i class="fas fa-chart-column"></i><span>Enrollment</span></a>
                <a href="../Achieve/main.php" class="sidebar-item"><i class="fas fa-trophy"></i><span>Achievement</span></a>
            </nav>
        </div>

        <!-- Content Area -->
        <div class="content">
            <div style="margin-bottom: 30px;">
                <p style="color: var(--accent-blue); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; margin-bottom: 10px;">Academic Registry</p>
                <div style="display:flex; justify-content:space-between; align-items:flex-end;">
                    <h2 style="margin: 0; font-size: 2.2rem; font-weight:800;">All Students 🎓</h2>
                    <div class="search-container" style="margin:0;">
                        <input type="text" id="searchInput" onkeyup="searchStudents()" placeholder="Search names..." style="padding:10px 20px; border-radius:12px; border:1px solid var(--glass-border); background:rgba(255,255,255,0.05); color:#fff; width:250px;">
                    </div>
                </div>
            </div>
            
            <div class="student-table-container" style="background:var(--card-bg); border-radius:24px; border:1px solid var(--glass-border); padding:20px; overflow:hidden;">
                <table class="student-table" style="width:100%; border-collapse:collapse; color:#fff;">
                    <thead>
                        <tr style="border-bottom:1px solid rgba(255,255,255,0.1);">
                            <th style="padding:15px; text-align:left;">Name</th>
                            <th style="padding:15px; text-align:left;">Reg No</th>
                            <th style="padding:15px; text-align:left;">Roll No</th>
                            <th style="padding:15px; text-align:left;">Email</th>
                            <th style="padding:15px; text-align:left;">Year</th> 
                            <th style="padding:15px; text-align:center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $stmt = $conn->prepare("SELECT * FROM student ORDER BY year ASC, first_name ASC");
                            $stmt->execute();
                            $result = $stmt->get_result();
                            if ($result && $result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr style='border-bottom:1px solid rgba(255,255,255,0.05); transition:0.2s;' onmouseover=\"this.style.background='rgba(255,255,255,0.02)'\" onmouseout=\"this.style.background='transparent'\">";
                                    echo "<td style='padding:15px;'>".$row['first_name']." ".$row['last_name']."</td>";
                                    echo "<td style='padding:15px;'>".$row['register_no']."</td>";
                                    echo "<td style='padding:15px;'>".$row['roll_no']."</td>";
                                    echo "<td style='padding:15px;'>".$row['email']."</td>";
                                    echo "<td style='padding:15px;'>".$row['year']."</td>";
                                    echo "<td style='padding:15px; text-align:center;'>
                                            <button onclick='viewDetails(".$row['student_id'].")' style='background:rgba(100,126,255,0.2); color:#647eff; border:none; width:35px; height:35px; border-radius:10px; cursor:pointer; margin-right:5px;'><i class='fas fa-eye'></i></button>
                                            <button onclick='deleteStudent(".$row['student_id'].")' style='background:rgba(255,99,132,0.2); color:#ff6384; border:none; width:35px; height:35px; border-radius:10px; cursor:pointer;'><i class='fas fa-trash'></i></button>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' style='padding:20px; text-align:center; color:var(--text-secondary);'>No students found</td></tr>";
                            }
                            $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
            
            <div style="margin-top:20px; text-align:right;">
                 <button onclick="exportData()" style="background:var(--accent-blue); color:#fff; border:none; padding:12px 25px; border-radius:12px; font-weight:700; cursor:pointer; box-shadow:0 4px 15px rgba(100,126,255,0.3);">Export Data <i class="fas fa-download" style="margin-left:8px;"></i></button>
            </div>
        </div>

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
        </aside>
    </div>
    
    <div id="studentDetailsContent"></div>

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

        function searchStudents() {
            var input, filter, table, tr, td, i, j, txtValue, found;
            input = document.getElementById("searchInput");
            filter = input.value.toUpperCase();
            table = document.querySelector(".student-table");
            tr = table.getElementsByTagName("tr");
            for (i = 1; i < tr.length; i++) {
                found = false;
                for (j = 0; j < tr[i].getElementsByTagName("td").length; j++) {
                    td = tr[i].getElementsByTagName("td")[j];
                    if (td) {
                        txtValue = td.textContent || td.innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) { found = true; break; }
                    }
                }
                if (found) { tr[i].style.display = ""; } else { tr[i].style.display = "none"; }
            }
        }
        
        function viewDetails(student_id) {
             var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                     document.getElementById("studentDetailsContent").innerHTML = this.responseText;
                     var modal = document.getElementById("detailsModal");
                     if(modal) modal.style.display = "block";
                }
            };
            xhttp.open("GET", "get_student_details.php?student_id=" + student_id, true);
            xhttp.send();
        }
        
        function deleteStudent(student_id) {
            if(confirm("Are you sure?")) {
                 var xhttp = new XMLHttpRequest();
                xhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        if (this.responseText.trim() === 'success') { location.reload(); }
                        else { alert('Error deleting'); }
                    }
                };
                xhttp.open("GET", "delete_student.php?student_id=" + student_id, true);
                xhttp.send();
            }
        }
        
        function exportData() {
             var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    var blob = new Blob([this.responseText], {type: 'application/vnd.ms-excel'});
                    var url = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url;
                    a.download = 'student_data.xls';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                }
            };
            xhttp.open("GET", "export_data.php", true);
            xhttp.send();
        }
    </script>
</body>
</html>
