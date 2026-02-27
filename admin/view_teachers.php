<!DOCTYPE html>
<html>
<head>
    <title>Class</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="view_student_style.css">
    <script src="admin_script.js"></script>


</head>

<body>
    <div class="header">
        <div class="header-title">Dashboard</div>
        <div class="logout">
            <a href="login.html" class="button">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="sidebar-toggle">
            <i class="fa fa-bars"></i>
        </div>
        <div class="sidebar">
        <div class="sidebar-header">
                <img src="avatar.png" alt="Avatar" class="sidebar-avatar">
                <h3 class="sidebar-username">Admin</h3>
            </div>
            <div class="sidebar-item">
                <i class="fas fa-users count-icon"></i><a href="class.php">Class</a>
            </div>
            <div class="sidebar-item">
                <i class="fas fa-user-graduate count-icon"></i><a href="student.html">Student</a>
            </div>
            <div class="sidebar-item">
                <i class="fas fa-chalkboard-teacher count-icon"></i><a href="teacher.html">Teacher</a>
            </div>
            <div class="sidebar-item">
                <i class="fas fa-user-plus count-icon"></i><a href="enrollment.php">Enrollment</a>
            </div>
            <div class="sidebar-item">
                <i class="far fa-calendar-alt count-icon"></i><a href="../Achieve/main.php">Achievement</a>
            </div>
        </div>

                    <div id="studentDetailsContent">
                        <div class="content" id="detailsModal">
                            <div class="search-container">
                                <form onsubmit="searchStudents(); return false;">
                                    <input type="text" id="searchInput" placeholder="Search for names...">
                                    <button type="submit">Search</button>
                                </form>
                            </div>
                                <table class="student-table">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>Name</th>
                                            <th>Register No</th>
                                            <th>Mail ID</th>
                                            <th>Details</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                            include 'db.php';
                                            $stmt = $conn->prepare("SELECT * FROM teacher");
                                            $stmt->execute();
                                            $result = $stmt->get_result();
                                
                                            if ($result->num_rows > 0) {
                                                $count = 1;
                                                while($row = $result->fetch_assoc()) {
                                                    echo "<tr>";
                                                    echo "<td>".htmlspecialchars($count)."</td>";
                                                    echo "<td>".htmlspecialchars($row['first_name'])." ".htmlspecialchars($row['last_name'])."</td>";
                                                    // In case reg_no is missing in schema, show N/A or empty
                                                    echo "<td>".htmlspecialchars($row['reg_no'] ?? 'N/A')."</td>";
                                                    echo "<td>".htmlspecialchars($row['email'])."</td>";                                                 
                                                    echo "<td><button class='view-button' onclick='viewDetails(".(int)$row['teacher_id'].")'><i class='fas fa-eye'></i></button></td>";
                                                    echo "<td><button class='delete-button' onclick='deleteTeacher(".(int)$row['teacher_id'].")'><i class='fas fa-trash'></i></button></td>";
                                                    echo "</tr>";
                                                    $count++;
                                                }
                                            } else {
                                                echo "<tr><td colspan='6'>No teachers found</td></tr>";
                                            }
                                
                                            $conn->close();
                                        ?>
                                    </tbody>
                                </table>
                                <div class="export-container">
                                                <button onclick="exportData()">Export Data</button>
                                </div>
                        </div>
                    </div>
          </div>

    
            
            
            
            
            
        </div>

    <script>

        function viewDetails(teacher_id) {
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    var modalContent = document.getElementById("studentDetailsContent");
                    modalContent.innerHTML = this.responseText;
                }
            };
            xhttp.open("GET", "get_teacher_details.php?teacher_id=" + teacher_id, true);
            xhttp.send();
        }

        function closeDetailsModal() {
            var overlay = document.getElementById("studentDetailsOverlay");
            if (overlay) {
                overlay.style.display = "none";
                document.getElementById("studentDetailsContent").innerHTML = "";
            }
        }

        function deleteTeacher(teacher_id) {
            var confirmation = confirm("Are you sure you want to delete this teacher?");
            
            if (confirmation) {
                var xhttp = new XMLHttpRequest();
                xhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        if (this.responseText.trim() === 'success') {
                            alert('Teacher deleted successfully.');
                            location.reload();
                        } else {
                            alert('Error deleting teacher.');
                        }
                    }
                };
                xhttp.open("GET", "delete_teacher.php?teacher_id=" + teacher_id, true);
                xhttp.send();
            }
        }

        function searchStudents() {
            var input, filter, table, tr, td, i, j, txtValue, found;
            input = document.getElementById("searchInput");
            filter = input.value.toUpperCase();
            table = document.getElementsByClassName("student-table")[0];
            tr = table.getElementsByTagName("tr");

            for (i = 1; i < tr.length; i++) { // Start from 1 to skip the header row
                found = false;
                for (j = 0; j < tr[i].getElementsByTagName("td").length; j++) {
                    td = tr[i].getElementsByTagName("td")[j];
                    if (td) {
                        txtValue = td.textContent || td.innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                if (found) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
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
                        a.download = 'teacher_data.xls';
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                    }
                };
                xhttp.open("GET", "export_teacher_data.php", true);
                xhttp.send();
            }


    </script>

</body>
</html>
