<?php
include 'db.php';
$teacher_id = (int)$_GET['teacher_id'];

$stmt = $conn->prepare("SELECT * FROM teacher WHERE teacher_id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    ?>
    <style>
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(20px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-body { flex: 1; overflow-y: auto; padding: 30px; background: #fcfcfc; }
        .details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
        @media (max-width: 800px) { .details-grid { grid-template-columns: 1fr; } }
        
        .section-card { background: #fff; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .info-label { color: #8da2bb; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; margin-bottom: 2px; }
        .info-value { color: #2d3748; font-size: 1rem; font-weight: 500; margin-bottom: 15px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; }
        
        .stat-card { background: linear-gradient(135deg, #17b4f8 0%, #87e6ef 100%); color: white; padding: 20px; border-radius: 12px; text-align: center; }
        .stat-val { font-size: 1.8rem; font-weight: 800; }
        .stat-label { font-size: 0.75rem; text-transform: uppercase; opacity: 0.9; }

        #studentDetailsOverlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 99999; display: flex; align-items: center; justify-content: center; padding: 20px; box-sizing: border-box; }
        #detailsModal { border-radius: 16px; position: relative; display: flex; flex-direction: column; width: 800px; max-width: 95vw; background: #fff; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); overflow: hidden; animation: modalFadeIn 0.3s ease-out; }
    </style>

    <div id="studentDetailsOverlay">
        <div id="detailsModal">
            <!-- Header -->
            <div style="display: flex; align-items: center; justify-content: space-between; padding: 20px 30px; border-bottom: 2px solid #f0f4ff; background: #fff;">
                <div style="display: flex; align-items: center;">
                    <img src="avatar.png" alt="Teacher" style="width: 55px; height: 55px; border-radius: 50%; object-fit: cover; margin-right: 15px; border: 2px solid #17b4f8;">
                    <div>
                        <h2 style="margin: 0; font-size: 1.4rem; color: #333;"><?php echo htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?></h2>
                        <span style="font-size: 0.85rem; color: #17b4f8; font-weight: 600;">Faculty Professional Member</span>
                    </div>
                </div>
                <button onclick="closeDetailsModal()" style="font-size: 32px; border: none; background: none; cursor: pointer; color: #aaa; transition: color 0.2s;" onmouseover="this.style.color='#666'" onmouseout="this.style.color='#aaa'">&times;</button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <div class="details-grid">
                    <!-- Column 1: Personal Info -->
                    <div class="section-card">
                        <h3 style="color: #17b4f8; font-size: 1.1rem; margin: 0 0 20px 0;"><i class="fas fa-id-card" style="margin-right: 10px;"></i>Identity & Contact</h3>
                        <div class='info-label'>Registration Number</div>
                        <div class='info-value'><?php echo htmlspecialchars($row['reg_no'] ?? 'N/A'); ?></div>
                        
                        <div class='info-label'>Email Address</div>
                        <div class='info-value'><?php echo htmlspecialchars($row['email']); ?></div>
                        
                        <div class='info-label'>Phone Number</div>
                        <div class='info-value'><?php echo htmlspecialchars($row['phone'] ?? $row['phone_number'] ?? 'N/A'); ?></div>
                        
                        <div class='info-label'>Residential Address</div>
                        <div class='info-value'><?php echo htmlspecialchars($row['address']); ?></div>
                    </div>

                    <!-- Column 2: Stats & Department -->
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <div class="stat-card">
                            <i class="fas fa-graduation-cap" style="font-size: 1.5rem; margin-bottom: 10px;"></i>
                            <div class="stat-val">12</div>
                            <div class="stat-label">Active Classes</div>
                        </div>
                        
                        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-users" style="font-size: 1.5rem; margin-bottom: 10px;"></i>
                            <div class="stat-val">94%</div>
                            <div class="stat-label">Avg. Student Pass Rate</div>
                        </div>

                        <div class="section-card" style="flex: 1;">
                            <h3 style="color: #17b4f8; font-size: 1.1rem; margin: 0 0 15px 0;"><i class="fas fa-briefcase" style="margin-right: 10px;"></i>Department Status</h3>
                            <p style="font-size: 0.9rem; color: #4a5568; line-height: 1.6;">Currently assigned to the Advanced Engineering department. Responsible for student mentorship and academic performance tracking in real-time.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
} else {
    echo '<div style="padding: 20px; color: #e53e3e; font-weight: 700;">No teacher records found in the system.</div>';
}
$conn->close();
?>
