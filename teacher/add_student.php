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
    <title>Enroll Scholar | SAMS Teacher</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        .premium-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-secondary);
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--glass-border);
            padding: 12px 15px;
            border-radius: 12px;
            color: #fff;
            font-weight: 600;
            outline: none;
            transition: 0.3s;
        }
        .form-group input:focus {
            border-color: var(--accent-blue);
            background: rgba(255,255,255,0.06);
            box-shadow: 0 0 15px rgba(100, 126, 255, 0.1);
        }
        .gender-group {
            display: flex;
            gap: 20px;
            background: rgba(255,255,255,0.02);
            padding: 12px 15px;
            border-radius: 12px;
            border: 1px solid var(--glass-border);
        }
        .gender-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        .gender-option input {
            width: auto;
        }
        .submit-area {
            grid-column: span 2;
            margin-top: 20px;
            text-align: right;
        }
        .btn-submit {
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            color: #fff;
            padding: 15px 40px;
            border-radius: 14px;
            border: none;
            font-weight: 800;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(100, 126, 255, 0.3);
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
            <div style="margin-bottom: 35px;">
                <p style="color: var(--accent-blue); font-weight: 700; text-transform: uppercase; letter-spacing: 2.5px; font-size: 0.75rem; margin-bottom: 8px;">Registry Ingress</p>
                <h2 style="margin: 0; font-size: 2.4rem; font-weight: 800;">Enroll New Scholar 🖊️</h2>
            </div>

            <div class="glass-panel" style="padding: 40px;">
                <form action="add_student.php" method="post" enctype="multipart/form-data" onsubmit="return validateForm()" class="premium-form-grid">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" placeholder="Enter given name" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" placeholder="Enter family name" required>
                    </div>
                    <div class="form-group">
                        <label>Register No</label>
                        <input type="text" name="register_no" placeholder="10-digit alphanumeric" required>
                    </div>
                    <div class="form-group">
                        <label>Roll No</label>
                        <input type="text" name="roll_no" placeholder="7-digit alphanumeric" required>
                    </div>
                    <div class="form-group">
                        <label>Academic Year</label>
                        <select name="year" required>
                            <option value="" disabled selected>Select Year</option>
                            <option value="I">I Year</option>
                            <option value="II">II Year</option>
                            <option value="III">III Year</option>
                            <option value="IV">IV Year</option>
                            <option value="V">V Year</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Email ID</label>
                        <input type="email" name="email" placeholder="example@sams.edu" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" placeholder="10-digit mobile" required>
                    </div>
                    <div class="form-group">
                        <label>Gender Choice</label>
                        <div class="gender-group">
                            <label class="gender-option"><input type="radio" name="gender" value="Male" required> Male</label>
                            <label class="gender-option"><input type="radio" name="gender" value="Female" required> Female</label>
                            <label class="gender-option"><input type="radio" name="gender" value="Other" required> Other</label>
                        </div>
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Residential Address</label>
                        <textarea name="address" rows="3" placeholder="Full mailing address" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Father's Name</label>
                        <input type="text" name="father" required>
                    </div>
                    <div class="form-group">
                        <label>Mother's Name</label>
                        <input type="text" name="mother" required>
                    </div>
                    <div class="form-group">
                        <label>Aadhar Number</label>
                        <input type="text" name="aadhar" placeholder="12-digit UID" required>
                    </div>
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" required>
                    </div>
                    <div class="form-group">
                        <label>District</label>
                        <input type="text" name="dist" required>
                    </div>
                    <div class="form-group">
                        <label>Pincode</label>
                        <input type="text" name="pincode" required>
                    </div>
                    <div class="form-group">
                        <label>Profile Image</label>
                        <input type="file" name="image" accept="image/*" required>
                    </div>
                    <div class="form-group">
                        <label>Academic Documents (PDF)</label>
                        <input type="file" name="file" accept=".pdf" required>
                    </div>
                    
                    <div class="submit-area">
                        <div style="display:flex; align-items:center; gap:15px; justify-content:flex-end;">
                             <label style="color:var(--text-secondary); font-size:0.8rem; font-weight:700;"><input type="checkbox" name="uploaded" value="yes" required> Data is verified</label>
                             <input type="submit" value="Enroll Scholar" class="btn-submit">
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div class="glass-panel" style="padding: 24px;">
                <h4 style="color: #fff; margin-bottom: 20px; font-weight: 800; font-size: 1.1rem;">Validation Status</h4>
                <div style="display: grid; gap: 15px;">
                    <div style="padding:15px; background:rgba(255,255,255,0.02); border-radius:12px; border:1px solid var(--glass-border);">
                         <p style="margin:0; font-size:0.75rem; color:var(--text-secondary); font-weight:700; text-transform:uppercase;">Network Status</p>
                         <p style="margin:0; font-weight:800; color:#10b981;">CONNECTED</p>
                    </div>
                    <div style="padding:15px; background:rgba(255,255,255,0.02); border-radius:12px; border:1px solid var(--glass-border);">
                         <p style="margin:0; font-size:0.75rem; color:var(--text-secondary); font-weight:700; text-transform:uppercase;">Data Protocol</p>
                         <p style="margin:0; font-weight:800; color:var(--accent-blue);">SAMSv3-U7</p>
                    </div>
                </div>
            </div>

            <div class="glass-panel" style="padding: 24px;">
                <h4 style="color: #fff; margin-bottom: 15px; font-weight: 800; font-size: 1.1rem;">Security Note</h4>
                <p style="color: var(--text-secondary); font-size: 0.85rem; line-height: 1.6; font-weight: 500;">
                    All scholar registrations are timestamped and logged. IP backtracking is enabled for all faculty actions within this gateway.
                </p>
            </div>
        </div>
    </div>

    <script>
        function validateForm() {
            const form = document.querySelector('form');
            const registerNo = form.register_no.value;
            const rollNo = form.roll_no.value;
            const phone = form.phone.value;
            const aadhar = form.aadhar.value;
            const pincode = form.pincode.value;

            if (!/^[a-zA-Z0-9]{10}$/.test(registerNo)) {
                alert("Register No must be 10 characters alphanumeric.");
                return false;
            }
            if (!/^[a-zA-Z0-9]{7}$/.test(rollNo)) {
                alert("Roll No must be 7 characters alphanumeric.");
                return false;
            }
            if (!/^\d{10}$/.test(phone)) {
                alert("Phone Number must be 10 digits.");
                return false;
            }
            if (!/^\d{12}$/.test(aadhar)) {
                alert("Aadhar No must be 12 digits.");
                return false;
            }
            if (!/^\d{6}$/.test(pincode)) {
                alert("Pincode must be 6 digits.");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
