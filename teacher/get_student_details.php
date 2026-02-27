<?php
include 'db.php';
$student_id = $_GET['student_id'];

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

    // Style Start (Premium Dark)
    echo '<style>
        .details-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); z-index: 99999; display: flex; align-items: center; justify-content: center; padding: 20px; box-sizing: border-box; }
        .details-modal { background: rgba(17, 23, 34, 0.95); border: 1px solid rgba(255,255,255,0.1); border-radius: 32px; width: 1300px; max-width: 95vw; height: 90vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 50px 100px -20px rgba(0,0,0,0.7); animation: modalGlowFade 0.5s ease-out; }
        @keyframes modalGlowFade { from { opacity: 0; transform: scale(0.95) translateY(30px); } to { opacity: 1; transform: scale(1) translateY(0); } }
        
        .modal-header { padding: 30px 40px; border-bottom: 1px solid rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: space-between; }
        .modal-body-scroll { flex: 1; overflow-y: auto; padding: 40px; scrollbar-width: thin; scrollbar-color: var(--accent-blue) transparent; }
        .modal-body-scroll::-webkit-scrollbar { width: 6px; }
        .modal-body-scroll::-webkit-scrollbar-thumb { background: var(--accent-blue); border-radius: 10px; }
        
        .details-grid-premium { display: grid; grid-template-columns: 350px 1fr 400px; gap: 40px; }
        @media (max-width: 1400px) { .details-grid-premium { grid-template-columns: 320px 1fr; } }
        @media (max-width: 900px) { .details-grid-premium { grid-template-columns: 1fr; } }

        .info-card { background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); padding: 30px; border-radius: 24px; }
        .info-entry { margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.03); padding-bottom: 12px; }
        .info-label { color: var(--text-secondary); font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 6px; }
        .info-value { color: #fff; font-size: 0.95rem; font-weight: 600; }

        .stat-banner { background: linear-gradient(135deg, rgba(100, 126, 255, 0.1), rgba(157, 92, 252, 0.1)); border: 1px solid rgba(100,126,255,0.2); border-radius: 24px; padding: 30px; margin-bottom: 30px; display: flex; align-items: center; gap: 20px; }
        .log-table { width: 100%; border-collapse: collapse; }
        .log-table th { text-align: left; color: var(--text-secondary); font-size: 0.75rem; padding: 12px; font-weight: 800; text-transform: uppercase; }
        .log-table td { padding: 12px; color: #fff; border-bottom: 1px solid rgba(255,255,255,0.03); font-size: 0.9rem; }
        
        .grade-badge { padding: 4px 12px; border-radius: 8px; font-weight: 800; font-size: 0.8rem; }
        .grade-A { background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); }
        .grade-B { background: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.2); }
        .grade-C { background: rgba(245, 158, 11, 0.1); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.2); }
    </style>';

    echo '<div class="details-overlay">';
    echo '<div class="details-modal">';
    
    // Header
    echo '<div class="modal-header">';
    echo '<div style="display:flex; align-items:center; gap:20px;">';
    $imgSrc = (!empty($row['image']) && file_exists("../" . $row['image'])) ? '../' . $row['image'] : 'avatar.png';
    echo '<img src="'.$imgSrc.'" style="width:60px; height:60px; border-radius:20px; border:2px solid var(--accent-blue); object-fit:cover;">';
    echo '<div>';
    echo '<h2 style="margin:0; font-size:1.6rem; font-weight:800; color:#fff;">'.htmlspecialchars($row['first_name'].' '.$row['last_name']).'</h2>';
    echo '<span style="color:var(--accent-blue); font-weight:800; font-size:0.75rem; text-transform:uppercase; letter-spacing:2px;">Scholar Intelligence Protocol v3.0</span>';
    echo '</div>';
    echo '</div>';
    echo '<button onclick="closeDetailsModal()" style="background:rgba(255,255,255,0.05); border:none; color:#fff; width:45px; height:45px; border-radius:15px; cursor:pointer; font-size:1.5rem; transition:0.3s;" onmouseover="this.style.background=\'rgba(244,63,94,0.1)\'; this.style.color=\'#f43f5e\'">×</button>';
    echo '</div>';

    // Body
    echo '<div class="modal-body-scroll">';
    echo '<div class="details-grid-premium">';
    
    // LEFT: Info
    echo '<div>';
    echo '<div class="info-card">';
    echo '<h3 style="color:#fff; margin-bottom:25px; font-weight:800; font-size:1.1rem; display:flex; align-items:center; gap:12px;"><i class="fas fa-fingerprint" style="color:var(--accent-purple);"></i> Identity Core</h3>';
    $details = [
        'Registry' => $row['register_no'], 'Roll' => $row['roll_no'], 'Year' => $row['year'],
        'Email' => $row['email'], 'Mobile' => $row['phone'], 'Address' => $row['address'],
        'Father' => $row['father'], 'Mother' => $row['mother'], 'Aadhar' => $row['aadhar'], 'Birth' => $row['dob']
    ];
    foreach ($details as $l => $v) {
        echo '<div class="info-entry"><div class="info-label">'.$l.'</div><div class="info-value">'.htmlspecialchars($v).'</div></div>';
    }
    echo '</div>';
    echo '</div>';
    
    // CENTER: Metrics
    echo '<div>';
    echo '<div class="stat-banner">';
    echo '<div style="background:var(--accent-blue); width:60px; height:60px; border-radius:18px; display:flex; align-items:center; justify-content:center; font-size:1.8rem; color:#fff;"><i class="fas fa-hourglass-half"></i></div>';
    echo '<div>';
    echo '<div style="font-size:0.75rem; font-weight:800; color:var(--text-secondary); text-transform:uppercase; letter-spacing:1px;">Cumulative Learning Hours</div>';
    echo '<div style="font-size:2.4rem; font-weight:800; color:#fff;">'.number_format($total_hours, 1).' <span style="font-size:1rem; opacity:0.5; font-weight:400;">Units</span></div>';
    echo '</div>';
    echo '</div>';

    echo '<div class="info-card" style="margin-bottom:30px;">';
    echo '<h3 style="color:#fff; margin-bottom:20px; font-weight:800; font-size:1.1rem;"><i class="fas fa-bolt" style="color:var(--accent-blue);"></i> Engagement Log</h3>';
    if (!empty($activity_logs)) {
        echo '<table class="log-table"><thead><tr><th>Activity</th><th>Hours</th><th>Date</th></tr></thead><tbody>';
        foreach ($activity_logs as $l) {
            echo '<tr><td>'.htmlspecialchars($l['activity_name']).'</td><td style="font-weight:700;">'.$l['hours'].'</td><td style="color:var(--text-secondary); font-size:0.8rem;">'.date('M d, Y', strtotime($l['created_at'])).'</td></tr>';
        }
        echo '</tbody></table>';
    } else {
        echo '<p style="text-align:center; color:var(--text-secondary); padding:20px;">No signal detected.</p>';
    }
    echo '</div>';
    echo '</div>';
    
    // RIGHT: Achievements
    echo '<div>';
    echo '<div class="info-card" style="margin-bottom:30px;">';
    echo '<h3 style="color:#fff; margin-bottom:20px; font-weight:800; font-size:1.1rem;"><i class="fas fa-award" style="color:var(--accent-purple);"></i> Artifacts</h3>';
    if (!empty($uploads)) {
        foreach ($uploads as $u) {
            $path = "../Achieve/uploads/" . $u['filepath'];
            echo '<div style="background:rgba(255,255,255,0.02); padding:15px; border-radius:16px; margin-bottom:12px; display:flex; justify-content:space-between; align-items:center; border:1px solid rgba(255,255,255,0.03);">';
            echo '<div><p style="margin:0; color:#fff; font-size:0.85rem; font-weight:600;">'.htmlspecialchars($u['filename']).'</p></div>';
            echo '<a href="'.$path.'" target="_blank" style="color:var(--accent-blue); font-size:0.75rem; font-weight:800; text-decoration:none;">DOWNLOAD</a>';
            echo '</div>';
        }
    } else { echo '<p style="text-align:center; color:var(--text-secondary);">Emply vault.</p>'; }
    echo '</div>';

    echo '<div class="info-card">';
    echo '<h3 style="color:#fff; margin-bottom:20px; font-weight:800; font-size:1.1rem;"><i class="fas fa-medal" style="color:var(--accent-blue);"></i> Academic Pulse</h3>';
    if (!empty($grades)) {
        echo '<table class="log-table"><thead><tr><th>Subject</th><th>Grade</th></tr></thead><tbody>';
        foreach ($grades as $g) {
            echo '<tr><td>'.htmlspecialchars($g['subject_name']).'</td><td><span class="grade-badge grade-'.$g['grade'].'">'.$g['grade'].'</span></td></tr>';
        }
        echo '</tbody></table>';
    } else { echo '<p style="text-align:center; color:var(--text-secondary);">No grades broadcast.</p>'; }
    echo '</div>';
    echo '</div>';

    echo '</div>'; // End Grid
    echo '</div>'; // End Scroll Body
    echo '</div>'; // End Modal
    echo '</div>'; // End Overlay
}
$conn->close();
?>
