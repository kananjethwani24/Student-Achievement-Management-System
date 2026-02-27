        <!-- Checking Session -->
        <?php

        include "function.php";
        $action = "";
        $postcontent = "";
        session_start();
        if (!isset($_SESSION["user"])) {
            header("Location: signin.php", true, 303);
        } else {
            getParams();
            
            // Handle Delete Post
            if ($action == "delete_post") {
                 $id = $_POST['id'];
                 $currentUser = $_SESSION["user"]["userid"];
                 $currentRole = $_SESSION["user"]["role"] ?? '';

                 $canDelete = false;
                 if (strtolower($currentRole) == 'admin') {
                     $canDelete = true;
                 } else {
                     $stmt = $conn->prepare("SELECT userid FROM post WHERE id = ?");
                     $stmt->execute([$id]);
                     $post = $stmt->fetch();
                     if ($post && $post['userid'] == $currentUser) {
                         $canDelete = true;
                     }
                 }

                 if ($canDelete) {
                     $conn->prepare("DELETE FROM post WHERE id = ?")->execute([$id]);
                 }
            }

            // Handle Delete Record
            if ($action == "delete_record") {
                 $id = $_POST['id'];
                 $currentUser = $_SESSION["user"]["userid"];
                 
                 $stmt = $conn->prepare("SELECT * FROM uploads WHERE id = ? AND userid = ?");
                 $stmt->execute([$id, $currentUser]);
                 $file = $stmt->fetch();
                 
                 if ($file) {
                     // Delete file from disk
                     if (file_exists('uploads/' . $file['filepath'])) { 
                        unlink('uploads/' . $file['filepath']); 
                     }
                     $conn->prepare("DELETE FROM uploads WHERE id = ?")->execute([$id]);
                 }
            }
            
            // Handle Rename Record
            if ($action == "rename_record") {
                 $id = $_POST['id'];
                 $newName = trim($_POST['newname']);
                 $currentUser = $_SESSION["user"]["userid"];
                 
                 if (!empty($newName)) {
                     $conn->prepare("UPDATE uploads SET filename = ? WHERE id = ? AND userid = ?")->execute([$newName, $id, $currentUser]);
                 }
            }

            // Handle Avatar Upload
            if ($action == "upload_avatar") {
                if (isset($_FILES['avatarFile']) && $_FILES['avatarFile']['error'] == 0) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    $ext = strtolower(pathinfo($_FILES['avatarFile']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, $allowed)) {
                        $targetDir = "uploads/";
                        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                        
                        $newFilename = "avatar_" . $_SESSION['user']['userid'] . "_" . time() . "." . $ext;
                        $targetPath = $targetDir . $newFilename;
                        
                        if (move_uploaded_file($_FILES['avatarFile']['tmp_name'], $targetPath)) {
                            // Update DB
                            $conn->prepare("UPDATE user SET avatar = ? WHERE id = ?")->execute([$newFilename, $_SESSION['user']['userid']]);
                            // Update Session
                            $_SESSION['user']['avatar'] = $newFilename;
                            echo "<script>alert('Profile picture updated successfully!');</script>";
                        } else {
                            echo "<script>alert('Failed to upload file.');</script>";
                        }
                    } else {
                        echo "<script>alert('Invalid file type. Only JPG, PNG, GIF allowed.');</script>";
                    }
                }
            }

            // Handle Delete Avatar
            if ($action == "delete_avatar") {
                $userid = $_SESSION['user']['userid'];
                $currentAvatar = $_SESSION['user']['avatar'] ?? null;
                
                if (!empty($currentAvatar)) {
                    if (file_exists("uploads/" . $currentAvatar)) {
                        unlink("uploads/" . $currentAvatar);
                    }
                    $conn->prepare("UPDATE user SET avatar = NULL WHERE id = ?")->execute([$userid]);
                    $_SESSION['user']['avatar'] = null;
                    echo "<script>alert('Profile photo removed.');</script>";
                }
            }

            // Handle Media Upload
            if ($action == "sharepost") {
                if (isset($_FILES['postMedia']) && $_FILES['postMedia']['error'] == 0) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'webm', 'ogg'];
                    $filename = $_FILES['postMedia']['name'];
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    
                    if (in_array($ext, $allowed)) {
                        $targetDir = "uploads/";
                        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                        
                        $newFilename = uniqid() . "." . $ext;
                        $targetPath = $targetDir . $newFilename;
                        
                        if (move_uploaded_file($_FILES['postMedia']['tmp_name'], $targetPath)) {
                            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                 $postcontent .= '<div class="mt-3"><img src="'.$targetPath.'" class="img-fluid rounded" style="max-height: 400px; width: auto;"></div>';
                            } else {
                                 $postcontent .= '<div class="mt-3"><video src="'.$targetPath.'" controls class="w-100 rounded"></video></div>';
                            }
                        } else {
                            echo "<script>alert('Failed to save file. Check folder permissions.');</script>";
                        }
                    } else {
                        echo "<script>alert('Invalid file format. Allowed: jpg, png, mp4');</script>";
                    }
                } elseif (isset($_FILES['postMedia']) && $_FILES['postMedia']['error'] != 4) {
                     // Error 4 is UPLOAD_ERR_NO_FILE (normal if no file selected)
                     $err = $_FILES['postMedia']['error'];
                     if ($err == 1 || $err == 2) {
                         echo "<script>alert('File is too large. Max limit is usually 2MB or defined by server.');</script>";
                     } else {
                         echo "<script>alert('Upload error code: $err');</script>";
                     }
                }
            }

            if ($action  == "sharepost"  &&  strlen(trim($postcontent)) > 0) {
                try {
                    // Use prepared statement for security
                    $sql = "INSERT INTO `post`(`content`, `userid`) VALUES (?, ?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([$postcontent, $userid]);
                } catch (PDOException $e) {
                    echo "Error: " . $e->getMessage();
                }
                header("Location: main.php", true, 303);
            }
            include "header.php";
        ?>
            <!-- Checking Session -->

            <!-- Main Content Container -->
            <div class="main-wrapper testsize">

                <!-- Left Bar (Sidebar) -->
                <div class="sidebar">
                    <div class="welcome-box glass-panel">
                        <div class="welcome-header" style="background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple)); height: 80px; border-radius: 24px 24px 0 0; opacity: 0.6;"></div>
                        <div class="welcome-content text-center" style="margin-top: -40px; padding: 0 20px 20px;">
                            <div style="position:relative; display:inline-block; margin-bottom: 20px;">
                                <img src="<?php echo !empty($_SESSION['user']['avatar']) ? 'uploads/'.$_SESSION['user']['avatar'] : 'img/logo.jpg'; ?>" 
                                     onerror="this.src='https://www.w3schools.com/howto/img_avatar.png'" 
                                     alt="Avatar" class="welcome-avatar rounded-circle" style="width: 80px; height: 80px; object-fit:cover; border: 4px solid #05070a; box-shadow: 0 10px 20px rgba(0,0,0,0.4);">
                                <label for="avatarInput" style="position:absolute; bottom:0; right:0; background:var(--accent-blue); border-radius:50%; width:30px; height:30px; cursor:pointer; display:flex; align-items:center; justify-content:center; border: 2px solid #05070a;" title="Change Photo">
                                    <i class="fas fa-camera" style="color:#000; font-size: 12px;"></i>
                                </label>
                                <?php if (!empty($_SESSION['user']['avatar'])): ?>
                                    <span onclick="if(confirm('Remove profile photo?')) { document.getElementById('deleteAvatarForm').submit(); }" 
                                          style="position:absolute; bottom:0; left:0; background:rgba(244, 63, 94, 0.9); border-radius:50%; width:30px; height:30px; cursor:pointer; display:flex; align-items:center; justify-content:center; border: 2px solid #05070a;" title="Remove Photo">
                                        <i class="fas fa-trash-alt" style="color:#fff; font-size: 12px;"></i>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <form id="avatarForm" method="POST" enctype="multipart/form-data" style="display:none;">
                                <input type="hidden" name="action" value="upload_avatar">
                                <input type="file" id="avatarInput" name="avatarFile" accept="image/*" onchange="document.getElementById('avatarForm').submit();">
                            </form>
                            <form id="deleteAvatarForm" method="POST" style="display:none;">
                                <input type="hidden" name="action" value="delete_avatar">
                            </form>
                            <h4 class="welcome-name" style="margin:0; font-weight:800; letter-spacing:-0.5px; color:#fff;">Hi, <?php echo htmlspecialchars($_SESSION["user"]["fname"]); ?></h4>
                            <span style="color:var(--text-secondary); font-size: 0.75rem; font-weight:600; text-transform:uppercase; letter-spacing:1px;">Verified Scholar</span>
                        </div>
                        <div class="welcome-stats" style="border-top: 1px solid var(--glass-border); padding: 15px 24px;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="stat-label" style="font-size: 0.75rem; color:var(--text-secondary);">Connections</span>
                                <span class="stat-value" style="font-size: 0.85rem; font-weight:700; color:var(--accent-blue);">128</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="stat-label" style="font-size: 0.75rem; color:var(--text-secondary);">Achieve Rank</span>
                                <span class="stat-value" style="font-size: 0.85rem; font-weight:700; color:var(--accent-purple);">#12</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Center Bar (Feed) -->
                <div class="content-area">
                    <?php if (isset($_SESSION['upload_success'])): ?>
                        <div class="glass-panel" style="padding:15px; margin-bottom:20px; color:var(--accent-blue);"><?php echo $_SESSION['upload_success']; unset($_SESSION['upload_success']); ?></div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['upload_error'])): ?>
                        <div class="glass-panel" style="padding:15px; margin-bottom:20px; color:#f43f5e;"><?php echo $_SESSION['upload_error']; unset($_SESSION['upload_error']); ?></div>
                    <?php endif; ?>
                    
                    <!-- Post Feed Container -->
                    <div class="feed-container">
                        <?php
                        $currentUserId = $_SESSION["user"]["userid"];
                        $stmt = $conn->prepare("SELECT followingid FROM `following` WHERE `userid` = " . $currentUserId);
                        $stmt->execute();
                        
                        $followingIds = [];
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $followingIds[] = $row['followingid'];
                        }
                        $followingIds[] = $currentUserId;
                        $idList = implode(',', array_map('intval', $followingIds));
                        $sql = "SELECT * FROM `post` WHERE `userid` IN ($idList) ORDER BY id DESC";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();

                        if ($stmt->rowCount() > 0) {
                            foreach ($stmt->fetchAll() as $v) {
                                $stmt2 = $conn->prepare("SELECT * FROM `user` WHERE `id` = " . $v["userid"]);
                                $stmt2->execute();
                                $postuser = $stmt2->fetch();
                                $postfname = $postuser ? $postuser["firstname"] : "Unknown";
                                $postlname = $postuser ? $postuser["lastname"] : "";

                                $deleteBtn = '';
                                if ($v['userid'] == $_SESSION['user']['userid'] || (isset($_SESSION['user']['role']) && strtolower($_SESSION['user']['role']) == 'admin')) {
                                    $deleteBtn = '<span onclick="deleteItem(\'post\', '.$v['id'].')" style="cursor:pointer; color:rgba(244,63,94,0.6); margin-left: auto; font-size: 1rem; transition:0.3s;" onmouseover="this.style.color=\'#f43f5e\'" title="Delete Post"><i class="fas fa-trash"></i></span>';
                                }
                                
                                echo '<div class="glass-panel w-100 mb-4" style="padding:24px;">
                                        <div class="d-flex align-items-center mb-3">
                                            <img src="'.(!empty($postuser['avatar']) ? 'uploads/'.$postuser['avatar'] : 'img/logo.jpg').'" 
                                                 onerror="this.src=\'https://www.w3schools.com/howto/img_avatar.png\'" 
                                                 class="rounded-circle" style="width: 45px; height: 45px; object-fit: cover; border: 2px solid var(--accent-blue); margin-right: 15px;">
                                            <div>
                                                <h6 style="margin:0; font-weight:700; color:#fff;">' . htmlspecialchars($postfname) . ' ' . htmlspecialchars($postlname) . '</h6>
                                                <span style="font-size:0.75rem; color:var(--text-secondary); font-weight:600;">Member</span>
                                            </div>
                                            ' . $deleteBtn . '
                                        </div>
                                        <div class="post-content" style="color:var(--text-primary); font-size:1rem; line-height:1.6;">' . $v["content"] . '</div>
                                      </div>';
                            }
                        } else {
                            echo '<div class="glass-panel text-center py-5">
                                    <i class="fas fa-feather-alt mb-3" style="font-size: 3rem; opacity: 0.2;"></i>
                                    <p style="color:var(--text-secondary);">No achievements shared yet. Be the first!</p>
                                  </div>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Right Panel (Widgets) -->
                <div class="right-panel">
                    <!-- Share Post Area -->
                    <div class="share-post glass-panel mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="fas fa-plus-circle" style="color:var(--accent-blue); font-size: 0.9rem;"></i>
                            <span style="font-weight:700; font-size: 0.75rem; text-transform:uppercase; letter-spacing:1px; color:var(--text-secondary);">Social Console</span>
                        </div>
                        <div class="share-post-top d-flex align-items-center gap-3 mb-3">
                            <img src="<?php echo !empty($_SESSION['user']['avatar']) ? 'uploads/'.$_SESSION['user']['avatar'] : 'img/logo.jpg'; ?>" 
                                 onerror="this.src='https://www.w3schools.com/howto/img_avatar.png'" 
                                 alt="User" class="rounded-circle" style="width: 38px; height: 38px; object-fit: cover; border: 2px solid var(--accent-blue);">
                            <button class="share-post-button flex-grow-1" onclick="createpost(1);">Post achievement...</button>
                        </div>
                        <div class="share-actions d-flex justify-content-between flex-wrap gap-1">
                            <div class="share-action-item d-flex align-items-center gap-2" onclick="createpost('photo');" style="cursor:pointer; padding:6px 10px; border-radius:10px; transition:0.3s;" onmouseover="this.style.background='rgba(55, 143, 233, 0.1)'" onmouseout="this.style.background='transparent'">
                                <i class="fas fa-image" style="color:#378fe9; font-size: 0.85rem;"></i>
                                <span style="font-weight:600; font-size: 0.75rem; color: var(--text-secondary);">Photo</span>
                            </div>
                            <div class="share-action-item d-flex align-items-center gap-2" onclick="createpost('video');" style="cursor:pointer; padding:6px 10px; border-radius:10px; transition:0.3s;" onmouseover="this.style.background='rgba(95, 155, 65, 0.1)'" onmouseout="this.style.background='transparent'">
                                <i class="fas fa-video" style="color:#5f9b41; font-size: 0.85rem;"></i>
                                <span style="font-weight:600; font-size: 0.75rem; color: var(--text-secondary);">Video</span>
                            </div>
                            <div class="share-action-item d-flex align-items-center gap-2" onclick="filterEvents();" style="cursor:pointer; padding:6px 10px; border-radius:10px; transition:0.3s;" onmouseover="this.style.background='rgba(195, 125, 22, 0.1)'" onmouseout="this.style.background='transparent'">
                                <i class="fas fa-calendar-alt" style="color:#c37d16; font-size: 0.85rem;"></i>
                                <span style="font-weight:600; font-size: 0.75rem; color: var(--text-secondary);">Event</span>
                            </div>
                        </div>
                    </div>
                    <!-- File Upload Section -->
                    <div class="file-upload-box glass-panel mb-4" style="padding:24px;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="fas fa-cloud-upload-alt" style="color:var(--accent-blue); font-size: 0.9rem;"></i>
                            <span style="font-weight:700; font-size: 0.75rem; text-transform:uppercase; letter-spacing:1px; color:var(--text-secondary);">Ingest Artifact</span>
                        </div>
                        <form id="uploadForm" enctype="multipart/form-data" method="post" action="upload_file.php">
                            <input type="hidden" name="userid" value="<?php echo $_SESSION["user"]["userid"] ?>">
                            <div class="upload-area" style="border: 2px dashed rgba(255,255,255,0.05); border-radius: 16px; padding: 25px; transition: 0.3s;">
                                <input type="file" id="fileInput" name="uploadedFile" accept=".jpg,.jpeg,.pdf" required style="display:none;">
                                <label for="fileInput" class="upload-label text-center d-flex flex-column align-items-center" style="cursor:pointer;">
                                    <div style="background: rgba(100, 126, 255, 0.08); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                                        <i class="fas fa-file-export" style="color: var(--accent-blue); font-size: 18px;"></i>
                                    </div>
                                    <span style="font-weight: 700; color: #fff; font-size: 0.85rem;">Click to upload</span>
                                    <span style="font-size: 0.7rem; color: var(--text-secondary);">Supports PDF/JPEG</span>
                                </label>
                            </div>
                            <button type="submit" class="upload-submit w-100 mt-3" style="background:var(--accent-blue); color:#000; border:none; padding:12px; border-radius:12px; font-weight:800; font-size:0.85rem; text-transform:uppercase; letter-spacing:1px; transition:0.3s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--hover-glow)'" onmouseout="this.style.transform='none'; this.style.boxShadow='none'">Upload Document</button>
                        </form>
                    </div>

                    <!-- Records Section -->
                    <div class="records-box glass-panel" style="padding:24px;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="fas fa-database" style="color:var(--accent-purple); font-size: 0.9rem;"></i>
                            <span style="font-weight:700; font-size: 0.75rem; text-transform:uppercase; letter-spacing:1px; color:var(--text-secondary);">Vault History</span>
                        </div>
                        <div class="records-list">
                            <?php
                            // Fetch user's uploaded files
                            $userid = $_SESSION["user"]["userid"];
                            $stmt = $conn->prepare("SELECT * FROM uploads WHERE userid = ? ORDER BY uploaded_at DESC LIMIT 10");
                            $stmt->execute([$userid]);
                            $uploads = $stmt->fetchAll();
                            
                            if (count($uploads) > 0):
                                foreach ($uploads as $upload):
                                    $filepath = 'uploads/' . $upload['filepath'];
                            ?>
                                <div class="record-item d-flex align-items-center">
                                    <div style="width: 40px; height: 40px; background: rgba(100, 126, 255, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                        <i class="fas fa-file-pdf" style="color: var(--accent-blue); font-size: 1rem;"></i>
                                    </div>
                                    <div class="record-info flex-grow-1">
                                        <div class="record-name" style="font-weight:700; color: #fff; font-size: 0.8rem; margin-bottom: 2px; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo htmlspecialchars($upload['filename']); ?></div>
                                        <div class="record-date" style="font-size:0.65rem; color:var(--text-secondary); font-weight:600;"><?php echo date('M d, Y', strtotime($upload['uploaded_at'])); ?></div>
                                    </div>
                                    <div class="dropdown">
                                        <button class="dropbtn" onclick="toggleDropdown(<?php echo $upload['id']; ?>)" style="background:none; border:none; color: var(--text-secondary); font-size: 1rem; cursor: pointer;">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <div id="dropdown-<?php echo $upload['id']; ?>" class="dropdown-content">
                                            <a href="#" onclick="renameItem('record', <?php echo $upload['id']; ?>, '<?php echo addslashes($upload['filename']); ?>'); return false;">
                                                <i class="fas fa-edit me-2"></i> Rename
                                            </a>
                                            <a href="<?php echo $filepath; ?>" download>
                                                <i class="fas fa-download me-2"></i> Download
                                            </a>
                                            <a href="#" onclick="deleteItem('record', <?php echo $upload['id']; ?>); return false;" style="color: #f43f5e !important;">
                                                <i class="fas fa-trash-alt me-2"></i> Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php 
                                endforeach;
                            else:
                            ?>
                                <div class="text-center py-4 opacity-50">
                                    <i class="fas fa-inbox mb-2" style="font-size: 2rem;"></i>
                                    <p style="font-size: 0.8rem;">No achievements yet</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>


            </div>

            </body>

            <!-- SharePost Modal -->
            <!-- SharePost Modal -->
            <div id="modal">
                <div id="win">
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <i class="fas fa-feather-alt" style="color:var(--accent-blue); font-size: 1.2rem;"></i>
                        <h4 style="margin: 0; font-weight: 800; color: #fff;">Share Achievement</h4>
                    </div>
                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="sharepost" />
                        <input type="hidden" name="userid" value="<?php echo $_SESSION["user"]["userid"] ?>" />
                        
                        <div id="media-upload-area" style="display:none; margin-bottom: 20px;">
                            <label id="media-label" style="font-weight: 700; color: var(--text-secondary); font-size: 0.8rem; text-transform:uppercase; margin-bottom: 10px; display:block;">Upload Media</label>
                            <input type="file" name="postMedia" id="postMedia" class="form-control" style="background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); color:#fff; border-radius:12px; padding:10px;" />
                        </div>

                        <textarea name="postcontent" id="postcontent" placeholder="Share your latest milestone..."></textarea>
                        
                        <div class="modal-actions">
                            <button type="button" class="btn-modal-close" onclick="createpost(0)">Cancel</button>
                            <button type="submit" class="btn-modal-submit">Post Achievement</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- SharePost Modal -->

            <script>
                window.onload = function() {
                    let options = document.getElementById("options");
                    let search = document.getElementById('headersearch');
                    let id = 0;
                    let id2 = 0;

                    var startProductBarPos = -1;

                    window.onscroll = function() {
                        var bar = document.getElementById('sticky1');
                        var bar2 = document.getElementById('sticky2');
                        var test = bar.getBoundingClientRect();
                        if (startProductBarPos < 0) startProductBarPos = findPosY(bar);

                        if (pageYOffset > startProductBarPos - 60) {
                            bar.style.position = 'fixed';
                            bar.style.top = '50px';
                            bar2.style.position = 'fixed';
                            bar2.style.top = '50px';
                        } else {
                            bar.style.position = 'relative';
                            bar.style.top = '0px';
                            bar2.style.position = 'relative';
                            bar2.style.top = '0px';
                        }

                    };

                    function findPosY(obj) {
                        var curtop = 0;
                        if (typeof(obj.offsetParent) != 'undefined' && obj.offsetParent) {
                            while (obj.offsetParent) {
                                curtop += obj.offsetTop;
                                obj = obj.offsetParent;
                            }
                            curtop += obj.offsetTop;
                        } else if (obj.y)
                            curtop += obj.y;
                        return curtop;
                    }


                    search.addEventListener("keyup", event => {
                        options.innerHTML = "";

                        let formdata = new FormData();
                        formdata.append('text', search.value);

                        if (search.value != "") {
                            options.style.display = "flex";
                            $.ajax({
                                type: "POST",
                                url: "getusers.php",
                                data: formdata,
                                contentType: false,
                                processData: false,
                                dataType: 'json',
                                success: function(data) {
                                    for (let i in data) {
                                        let a = document.createElement('a');
                                        a.text = data[i]["firstname"] + " " + data[i]["lastname"];
                                        a.href = "user.php?userid=" + data[i]["id"];
                                        options.appendChild(a);
                                    }
                                }
                            })
                        } else {
                            options.style.display = "none";
                        }
                    });
                }

                $(() => {
                    $('.flexItem').hover(
                        function() {
                            $(this).addClass('overlay');
                            $(this).find('svg').css('fill', 'black');
                        },
                        function() {
                            $(this).removeClass('overlay');
                            $(this).find('svg').css('fill', '#00000099');
                            $(this).css();
                        }
                    );

                    function make_sticky(id) {
                        var e = $(id);
                        var w = $(window);
                        $('<div/>').insertBefore(id);
                        $('<div/>').hide().css('height', e.outerHeight()).insertAfter(id);
                        var n = e.next();
                        var p = e.prev();

                        function sticky_relocate() {
                            var window_top = w.scrollTop();
                            var div_top = p.offset().top;
                            if (window_top > div_top) {
                                e.addClass('sticky');
                                n.show();
                            } else {
                                e.removeClass('#sticky');
                                n.hide();
                            }
                        }
                        w.scroll(sticky_relocate);
                        sticky_relocate();
                    }

                    make_sticky("test1")
                })

                function createpost(type) {
                    const modal = document.querySelector("#modal");
                    const mediaArea = document.querySelector("#media-upload-area");
                    const mediaInput = document.querySelector("#postMedia");
                    const mediaLabel = document.querySelector("#media-label");

                    if (type === 0) {
                        modal.style.display = "none";
                        return;
                    }

                    // Reset Inputs
                    mediaArea.style.display = "none";
                    mediaInput.value = "";
                    
                    if (type === 'photo') {
                        mediaArea.style.display = "block";
                        mediaInput.accept = "image/*";
                        mediaLabel.textContent = "Upload Photo";
                    } else if (type === 'video') {
                        mediaArea.style.display = "block";
                        mediaInput.accept = "video/*";
                        mediaLabel.textContent = "Upload Video";
                    } else if (type === 'article' || type === 1) {
                         // Just text
                    }

                    modal.style.display = "flex";
                }

                function filterEvents() {
                    const posts = document.querySelectorAll('.bgwhite.w-100.mb-3');
                    let found = false;
                    posts.forEach(post => {
                        const html = post.innerHTML.toLowerCase();
                        // Filter Logic: 
                        // Show if author is System Admin AND content refers to events?
                        // Or just simplistic: content contains 'event', 'sports', 'meet', 'upcoming'.
                        // User said: "which is sports day post by admin".
                        // Let's filter by keywords.
                        
                        if (html.includes('sports') || html.includes('event') || html.includes('meet') || html.includes('upcoming')) {
                             post.style.display = 'block';
                             found = true;
                        } else {
                             post.style.display = 'none';
                        }
                    });
                    
                    if (!found) {
                        alert("No upcoming events found.");
                    }
                }



                tinymce.init({
                    menubar: false,
                    content_css: 'figure.image { width: 100%; }',
                    selector: 'textarea',
                    plugins: 'anchor autolink charmap codesample emoticons link lists searchreplace table visualblocks wordcount',
                    toolbar: 'bold italic underline strikethrough | a11ycheck addcomment showcomments casechange checklist code export formatpainter pageembed permanentpen table tableofcontents',
                    toolbar_mode: 'floating',
                    tinycomments_mode: 'embedded',
                    tinycomments_author: 'Author name',
                    file_picker_types: 'image',
                    image_dimensions: false,
                    body_class: 'myclass',
                    //  image_dimensions: false,
                    //  object_resizing: false,

                    file_picker_callback: (cb, value, meta) => {
                        const input = document.createElement('input');
                        input.setAttribute('type', 'file');
                        input.setAttribute('accept', 'image/*');

                        input.addEventListener('change', (e) => {
                            const file = e.target.files[0];
                            let formdata = new FormData();
                            formdata.append('image', file);
                            $(() => {
                                $.ajax({
                                    type: "POST",
                                    url: "sharepost.php",
                                    data: formdata,
                                    contentType: false,
                                    processData: false,
                                    dataType: 'json',
                                    success: function(data) {
                                        console.log("successfully compledted");
                                        console.log(file);

                                        const reader = new FileReader();
                                        reader.addEventListener('load', () => {
                                            const id = 'blobid' + (new Date()).getTime();
                                            const blobCache = tinymce.activeEditor.editorUpload.blobCache;
                                            const base64 = reader.result.split(',')[1];
                                            const blobInfo = blobCache.create(id, file, base64);
                                            console.log(blobInfo.blob());
                                            blobCache.add(blobInfo);
                                            cb(data["imagename"], {
                                                title: file.name
                                            });
                                        });
                                        reader.readAsDataURL(file);
                                        console.log(reader.result);
                                        console.log("reader.result");
                                    }
                                });
                            })


                        });
                        input.click();
                    },
                    content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
                });




                // File upload display handler
                const fileInput = document.getElementById('fileInput');
                const fileName = document.querySelector('.file-name');

                if (fileInput) {
                    fileInput.addEventListener('change', function(e) {
                        if (this.files && this.files[0]) {
                            fileName.textContent = '✓ ' + this.files[0].name;
                        } else {
                            fileName.textContent = '';
                        }
                    });
                }

                function deleteItem(type, id) {
                    if(!confirm("Are you sure you want to delete this?")) return;
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = 'main.php';
                    let inputAction = document.createElement('input');
                    inputAction.type = 'hidden';
                    inputAction.name = 'action';
                    inputAction.value = (type === 'post') ? 'delete_post' : 'delete_record';
                    let inputId = document.createElement('input');
                    inputId.type = 'hidden';
                    inputId.name = 'id';
                    inputId.value = id;
                    form.appendChild(inputAction);
                    form.appendChild(inputId);
                    document.body.appendChild(form);
                    form.submit();
                }

                function renameItem(type, id, oldName) {
                    let newName = prompt("Enter new name:", oldName);
                    if (newName && newName !== oldName) {
                        let form = document.createElement('form');
                        form.method = 'POST';
                        form.action = 'main.php';
                        let inputAction = document.createElement('input'); inputAction.type = 'hidden'; inputAction.name = 'action'; inputAction.value = 'rename_record';
                        let inputId = document.createElement('input'); inputId.type = 'hidden'; inputId.name = 'id'; inputId.value = id;
                        let inputName = document.createElement('input'); inputName.type = 'hidden'; inputName.name = 'newname'; inputName.value = newName;
                        form.appendChild(inputAction); form.appendChild(inputId); form.appendChild(inputName);
                        document.body.appendChild(form);
                        form.submit();
                    }
                }
                function toggleDropdown(id) {
                    var dropdowns = document.getElementsByClassName("dropdown-content");
                    for (var i = 0; i < dropdowns.length; i++) {
                        if (dropdowns[i].id !== 'dropdown-' + id) dropdowns[i].style.display = 'none';
                    }
                    var d = document.getElementById("dropdown-" + id);
                    if (d.style.display === "block") {
                        d.style.display = "none";
                    } else {
                        d.style.display = "block";
                    }
                }
                window.onclick = function(event) {
                  if (!event.target.matches('.dropbtn')) {
                    var dropdowns = document.getElementsByClassName("dropdown-content");
                    for (var i = 0; i < dropdowns.length; i++) {
                      var openDropdown = dropdowns[i];
                      if (openDropdown.style.display === 'block') {
                        openDropdown.style.display = 'none';
                      }
                    }
                  }
                }
            </script>
            <script src="main.js"></script>
        </main>
    </body>
</html>
<?php  } ?>