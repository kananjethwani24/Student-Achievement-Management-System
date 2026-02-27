<?php
include 'db.php';
$student_id = (int)$_GET['student_id'];

// Initial student data
$sql = "SELECT * FROM student WHERE student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $student_email = $row['email'];
    
    // Find corresponding user ID (login ID)
    $sql_user = "SELECT id FROM user WHERE mail = ?";
    $stmt_user = $conn->prepare($sql_user);
    $stmt_user->bind_param("s", $student_email);
    $stmt_user->execute();
    $user_res = $stmt_user->get_result();
    $user_data = $user_res->fetch_assoc();
    $user_id = $user_data ? $user_data['id'] : null;
    
    // Fetch Activity Hours (Total)
    $total_hours = 0;
    $activity_logs = [];
    $activityLabels = [];
    $activityData = [];

    if ($user_id) {
        // Total Hours
        $sql_hours = "SELECT SUM(hours) as total FROM student_activities WHERE student_id = ?";
        $stmt_hours = $conn->prepare($sql_hours);
        $stmt_hours->bind_param("i", $user_id);
        $stmt_hours->execute();
        $hours_res = $stmt_hours->get_result();
        $hours_data = $hours_res->fetch_assoc();
        $total_hours = $hours_data['total'] ?? 0;

        // Breakdown for Pie Chart
        $sql_breakdown = "SELECT activity_name, SUM(hours) as total FROM student_activities WHERE student_id = ? GROUP BY activity_name";
        $stmt_b = $conn->prepare($sql_breakdown);
        $stmt_b->bind_param("i", $user_id);
        $stmt_b->execute();
        $b_res = $stmt_b->get_result();
        while($b = $b_res->fetch_assoc()) {
            $activityLabels[] = $b['activity_name'];
            $activityData[] = (float)$b['total'];
        }

        // Individual Logs for Table
        $sql_logs = "SELECT activity_name, hours, created_at FROM student_activities WHERE student_id = ? ORDER BY created_at DESC";
        $stmt_logs = $conn->prepare($sql_logs);
        $stmt_logs->bind_param("i", $user_id);
        $stmt_logs->execute();
        $logs_res = $stmt_logs->get_result();
        while($l = $logs_res->fetch_assoc()) {
            $activity_logs[] = $l;
        }
    }

    // Fetch Achievements
    $uploads = [];
    if ($user_id) {
        $sql_uploads = "SELECT * FROM uploads WHERE userid = ? ORDER BY uploaded_at DESC";
        $stmt_uploads = $conn->prepare($sql_uploads);
        $stmt_uploads->bind_param("i", $user_id);
        $stmt_uploads->execute();
        $uploads_res = $stmt_uploads->get_result();
        while($u = $uploads_res->fetch_assoc()) {
            $uploads[] = $u;
        }
    }

    // Fetch Academic Performance (Grades)
    $grades = [];
    if ($user_id) {
        $sql_grades = "SELECT * FROM student_grades WHERE student_id = ? ORDER BY created_at DESC";
        $stmt_grades = $conn->prepare($sql_grades);
        $stmt_grades->bind_param("i", $user_id);
        $stmt_grades->execute();
        $grades_res = $stmt_grades->get_result();
        while($g = $grades_res->fetch_assoc()) {
            $grades[] = $g;
        }
    }

    // Style Start
    echo '<style>
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(20px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-body { flex: 1; overflow-y: auto; padding-right: 15px; background: #fcfcfc; }
        .details-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 25px; padding: 30px; }
        @media (max-width: 1000px) { .details-grid { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 700px) { .details-grid { grid-template-columns: 1fr; } }
        
        .section-card { background: #fff; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0; height: fit-content; }
        .info-label { color: #8da2bb; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; margin-bottom: 2px; }
        .info-value { color: #2d3748; font-size: 0.9rem; font-weight: 500; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; padding-bottom: 6px; }
        
        .data-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; margin-top: 10px; }
        .data-table th { text-align: left; padding: 12px 10px; background: #fafbff; color: #667eea; border-bottom: 2px solid #edf2ff; font-weight: 700; }
        .data-table td { padding: 12px 10px; border-bottom: 1px solid #f1f5f9; color: #4a5568; }
        
        .grade-badge { padding: 4px 8px; border-radius: 4px; font-weight: 800; color: white; }
        .grade-A { background: #48bb78; }
        .grade-B { background: #4299e1; }
        .grade-C { background: #ecc94b; }
        
        /* RIGHTMOST SCROLLBAR STYLES */
        .modal-body::-webkit-scrollbar { width: 12px; }
        .modal-body::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 0 16px 16px 0; }
        .modal-body::-webkit-scrollbar-thumb { background: #667eea; border-radius: 10px; border: 3px solid #f1f1f1; }
        .modal-body::-webkit-scrollbar-thumb:hover { background: #5a67d8; }
        
        #detailsModal { border-radius: 16px; position: relative; display: flex; flex-direction: column; height: 90vh; width: 1200px; max-width: 95vw; background: #fff; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); }
    </style>';

    // Overlay Start
    echo '<div id="studentDetailsOverlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 99999; display: flex; align-items: center; justify-content: center; padding: 20px; box-sizing: border-box;">';
    echo '<div id="detailsModal" style="animation: modalFadeIn 0.3s ease-out;">';
    
    // Header (Fixed)
    echo '<div style="display: flex; align-items: center; justify-content: space-between; padding: 20px 30px; border-bottom: 2px solid #f0f4ff; background: #fff; z-index: 20; flex-shrink: 0; border-radius: 16px 16px 0 0;">';
    echo '<div style="display: flex; align-items: center;">';
    
    // Standardized Image Pathing
    $imgPath = $row['image'];
    if (!empty($imgPath)) {
        if (file_exists("../" . $imgPath)) {
            $imgSrc = "../" . $imgPath;
        } elseif (file_exists($imgPath)) {
            $imgSrc = $imgPath;
        } else {
            $imgSrc = 'https://www.w3schools.com/howto/img_avatar.png';
        }
    } else {
        $imgSrc = 'https://www.w3schools.com/howto/img_avatar.png';
    }

    echo '<img src="' . $imgSrc . '" alt="Student" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; margin-right: 15px; border: 2px solid #667eea;">';
    echo '<h2 style="margin: 0; font-size: 1.5rem; color: #333;">' . htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) . ' - Professional Profile</h2>';
    echo '</div>';
    echo '<button onclick="closeDetailsModal()" style="font-size: 32px; border: none; background: none; cursor: pointer; color: #aaa; transition: color 0.2s; line-height: 1;" onmouseover="this.style.color=\'#666\'" onmouseout="this.style.color=\'#aaa\'">&times;</button>';
    echo '</div>';

    // Scrollable Modal Body
    echo '<div class="modal-body">';
    echo '<div class="details-grid">';
    
    // COLUMN 1: Personal Info
    echo '<div class="section-card">';
    echo '<h3 style="color: #667eea; font-size: 1.1rem; margin: 0 0 20px 0;"><i class="fas fa-info-circle" style="margin-right: 10px;"></i>Personal Information</h3>';
    $details = [
        'Register No' => $row['register_no'], 'Roll No' => $row['roll_no'], 'Academic Year' => $row['year'],
        'Email Address' => $row['email'], 'Phone Number' => $row['phone'], 'Current Address' => $row['address'],
        'Father\'s Name' => $row['father'], 'Mother\'s Name' => $row['mother'], 'Aadhar Number' => $row['aadhar'],
        'Date of Birth' => $row['dob']
    ];
    foreach ($details as $l => $v) {
        echo "<div class='info-label'>$l</div>";
        echo "<div class='info-value'>".htmlspecialchars($v)."</div>";
    }
    echo '</div>';
    
    // COLUMN 2: Activity Breakdown (Pie + Table)
    echo '<div style="display: flex; flex-direction: column; gap: 25px;">';
    // Total Hours Card
    echo '<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 25px; border-radius: 12px; box-shadow: 0 10px 15px rgba(102, 126, 234, 0.2);">';
    echo '<div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; opacity: 0.8;">Total Learning Progress</div>';
    echo '<div style="font-size: 2.2rem; font-weight: 800; margin: 10px 0;">' . number_format($total_hours, 1) . ' Hrs</div>';
    echo '</div>';
    
    // Breakdown Section
    echo '<div class="section-card">';
    echo '<h3 style="color: #667eea; font-size: 1.1rem; margin: 0;"><i class="fas fa-chart-pie" style="margin-right: 10px;"></i>Activity Analysis</h3>';
    if (!empty($activityLabels)) {
        // Activity Log Table
        echo '<div style="overflow-x: auto; margin-top: 5px;">';
        echo '<table class="data-table">';
        echo '<thead><tr><th>Activity</th><th>Hrs</th><th>Date</th></tr></thead>';
        echo '<tbody>';
        foreach ($activity_logs as $l) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($l['activity_name']) . "</td>";
            echo "<td>" . number_format($l['hours'], 1) . "</td>";
            echo "<td style='color: #8da2bb; font-size: 0.7rem;'>" . date('d M y', strtotime($l['created_at'])) . "</td>";
            echo "</tr>";
        }
        echo '</tbody></table></div>';

        // Pie Chart
        echo '<div style="width: 100%; height: 160px; position: relative; margin-top: 20px;">';
        echo '<canvas id="studentActivityPieChart"></canvas>';
        echo '<script>
            (function() {
                var attempt = 0;
                var initChart = function() {
                    var canvas = document.getElementById("studentActivityPieChart");
                    if (!canvas && attempt < 20) { attempt++; setTimeout(initChart, 50); return; }
                    if (!canvas || typeof Chart === "undefined") return;
                    var existing = Chart.getChart(canvas); if (existing) existing.destroy();
                    new Chart(canvas, {
                        type: "pie",
                        data: {
                            labels: ' . json_encode($activityLabels) . ',
                            datasets: [{
                                data: ' . json_encode($activityData) . ',
                                backgroundColor: ["#667eea", "#764ba2", "#ff6b6b", "#4fd1c5", "#f6ad55", "#b794f4"],
                                hoverOffset: 8, borderWidth: 2, borderColor: "#fff"
                            }]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: { legend: { display: false } }
                        }
                    });
                }; setTimeout(initChart, 100);
            })();
        </script>';
        echo '</div>';
    } else {
        echo '<div style="text-align: center; color: #a0aec0; padding: 40px 0;">No activity details found.</div>';
    }
    echo '</div>';
    echo '</div>';
    
    // COLUMN 3: Achievements & Academic
    echo '<div style="display: flex; flex-direction: column; gap: 25px;">';
    // Achievements
    echo '<div class="section-card">';
    echo '<h3 style="color: #667eea; font-size: 1.1rem; margin: 0 0 20px 0;"><i class="fas fa-trophy" style="margin-right: 10px;"></i>Achievement Records</h3>';
    if (!empty($uploads)) {
        echo '<div style="display: flex; flex-direction: column; gap: 10px;">';
        foreach ($uploads as $u) {
            $path = "../Achieve/uploads/" . $u['filepath'];
            $icon = (in_array(strtolower($u['filetype']), ['jpg','jpeg','png'])) ? 'fa-image' : 'fa-file-pdf';
            echo '<div style="background: #f8fafc; border-radius: 8px; padding: 12px; border: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between;">';
            echo '<div style="font-size: 0.8rem; font-weight: 600; color: #4a5568;"><i class="fas ' . $icon . '" style="margin-right: 8px; color: #667eea;"></i> ' . htmlspecialchars($u['filename']) . '</div>';
            echo '<a href="' . $path . '" download style="background: #eef2ff; color: #667eea; padding: 5px 12px; border-radius: 5px; text-decoration: none; font-size: 0.75rem; font-weight: 700;">VIEW</a>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<div style="text-align: center; color: #a0aec0; padding: 20px 0;">No records found.</div>';
    }
    echo '</div>';
    
    // Academic Performance
    echo '<div class="section-card">';
    echo '<h3 style="color: #667eea; font-size: 1.1rem; margin: 0;"><i class="fas fa-graduation-cap" style="margin-right: 10px;"></i>Academic Performance</h3>';
    if (!empty($grades)) {
        echo '<div style="overflow-x: auto;">';
        echo '<table class="data-table">';
        echo '<thead><tr><th>Subject</th><th>Total</th><th>Grade</th></tr></thead>';
        echo '<tbody>';
        foreach ($grades as $g) {
            echo "<tr>";
            echo "<td><strong>" . htmlspecialchars($g['subject_name']) . "</strong></td>";
            echo "<td>" . number_format($g['total_marks'], 1) . "</td>";
            echo "<td><span class='grade-badge grade-" . $g['grade'] . "'>" . $g['grade'] . "</span></td>";
            echo "</tr>";
        }
        echo '</tbody></table></div>';
    } else {
        echo '<div style="text-align: center; color: #a0aec0; padding: 40px 0;">No grades recorded yet.</div>';
    }
    echo '</div>';
    echo '</div>';
    
    echo '</div>'; // End Grid
    echo '</div>'; // End Modal Body
    echo '</div>'; // End Modal
    echo '</div>'; // End Overlay

    // Real-Time Polling Script
    echo '<script>
        (function() {
            var studentId = ' . $student_id . ';
            var pollInterval = 5000; // 5 seconds
            
            function updateData() {
                var overlay = document.getElementById("studentDetailsOverlay");
                if (!overlay || overlay.style.display === "none") return;

                fetch("get_student_details_raw.php?student_id=" + studentId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.error) return;

                        // Update Total Hours Card
                        var hoursEl = document.querySelector(".modal-body div[style*=\'font-size: 2.2rem\']");
                        if (hoursEl) hoursEl.textContent = data.total_hours.toFixed(1) + " Hrs";

                        // Update Table
                        var tableBody = document.querySelector(".data-table tbody");
                        if (tableBody && data.logs.length > 0) {
                            var newHtml = "";
                            data.logs.forEach(log => {
                                newHtml += "<tr><td>" + log.activity_name + "</td><td>" + log.hours.toFixed(1) + "</td><td style=\'color: #8da2bb; font-size: 0.7rem;\'>" + log.formatted_date + "</td></tr>";
                            });
                            tableBody.innerHTML = newHtml;
                        }

                        // Update Chart
                        var canvas = document.getElementById("studentActivityPieChart");
                        if (canvas && typeof Chart !== "undefined") {
                            var chart = Chart.getChart(canvas);
                            if (chart) {
                                chart.data.labels = data.activity_labels;
                                chart.data.datasets[0].data = data.activity_data;
                                chart.update("none"); // No animation for smoother polling
                            }
                        }
                    })
                    .catch(err => console.error("Polling error:", err));
            }

            // Start Polling
            var intervalId = setInterval(updateData, pollInterval);
            
            // Override global close function to clear interval
            var originalClose = window.closeDetailsModal;
            window.closeDetailsModal = function() {
                clearInterval(intervalId);
                originalClose();
            };
        })();
    </script>';
} else {
    echo 'No student found';
}
$conn->close();
?>
