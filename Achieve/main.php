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
                    <div class="welcome-box bgwhite">
                        <div class="welcome-header"></div>
                        <div class="welcome-content">
                            <div style="position:relative; display:inline-block; margin-bottom: 10px;">
                                <img src="<?php echo !empty($_SESSION['user']['avatar']) ? 'uploads/'.$_SESSION['user']['avatar'] : 'img/logo.jpg'; ?>" 
                                     onerror="this.src='https://www.w3schools.com/howto/img_avatar.png'" 
                                     alt="Avatar" class="welcome-avatar" style="object-fit:cover; width:80px; height:80px; border-radius:50%;">
                                <label for="avatarInput" style="position:absolute; bottom:0; right:0; background:white; border-radius:50%; padding:0; cursor:pointer; box-shadow:0 2px 4px rgba(0,0,0,0.2); width:32px; height:32px; display:flex; align-items:center; justify-content:center; z-index: 10;" title="Add Photo">
                                    <i class="fas fa-plus" style="color:#555; font-size: 14px;"></i>
                                </label>
                                <?php if (!empty($_SESSION['user']['avatar'])): ?>
                                    <span onclick="if(confirm('Remove profile photo?')) { document.getElementById('deleteAvatarForm').submit(); }" 
                                          style="position:absolute; bottom:0; left:0; background:white; border-radius:50%; padding:0; cursor:pointer; box-shadow:0 2px 4px rgba(0,0,0,0.2); width:32px; height:32px; display:flex; align-items:center; justify-content:center; z-index: 10;" title="Remove Photo">
                                        <i class="fas fa-minus" style="color:red; font-size: 14px;"></i>
                                    </span>
                                    <form id="deleteAvatarForm" method="POST" style="display:none;">
                                        <input type="hidden" name="action" value="delete_avatar">
                                    </form>
                                <?php endif; ?>
                            </div>
                            <form id="avatarForm" method="POST" enctype="multipart/form-data" style="display:none;">
                                <input type="hidden" name="action" value="upload_avatar">
                                <input type="file" id="avatarInput" name="avatarFile" accept="image/*" onchange="document.getElementById('avatarForm').submit();">
                            </form>
                            <h6 class="welcome-name">Welcome, <?php echo htmlspecialchars($_SESSION["user"]["fname"]); ?>!</h6>
                        </div>
                        <div class="welcome-stats">
                            <div class="stat-item">
                                <span class="stat-label">Connections</span>
                                <span class="stat-value">2</span>
                            </div>
                        </div>
                    </div>

                    <!-- File Upload Section -->
                    <div class="file-upload-box bgwhite">
                        <h6 class="text-center mb-3">📎 Upload Content</h6>
                        <form id="uploadForm" enctype="multipart/form-data" method="post" action="upload_file.php">
                            <input type="hidden" name="userid" value="<?php echo $_SESSION["user"]["userid"] ?>">
                            <div class="upload-area">
                                <input type="file" id="fileInput" name="uploadedFile" accept=".jpg,.jpeg,.pdf" required>
                                <label for="fileInput" class="upload-label">
                                    <svg width="40" height="40" fill="#667eea" viewBox="0 0 24 24">
                                        <path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM14 13v4h-4v-4H7l5-5 5 5h-3z"/>
                                    </svg>
                                    <span class="upload-text">Choose JPEG or PDF</span>
                                    <span class="file-name"></span>
                                </label>
                            </div>
                            <button type="submit" class="upload-submit">Upload File</button>
                        </form>
                        
                        <?php if (isset($_SESSION['upload_success'])): ?>
                            <div class="upload-message success"><?php echo $_SESSION['upload_success']; unset($_SESSION['upload_success']); ?></div>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['upload_error'])): ?>
                            <div class="upload-message error"><?php echo $_SESSION['upload_error']; unset($_SESSION['upload_error']); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Records Section -->
                    <div class="records-box bgwhite">
                        <h6 class="text-center mb-3">📁 My Records</h6>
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
                                    $isImage = in_array($upload['filetype'], ['jpg', 'jpeg']);
                            ?>
                                <div class="record-item" style="display:flex; align-items:center; padding: 10px; border-bottom:1px solid #eee;">
                                    <div style="margin-right: 15px; font-size: 1.5rem; color: #555;">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div class="record-info" style="flex-grow:1;">
                                        <div class="record-name" style="font-weight:600;"><?php echo htmlspecialchars($upload['filename']); ?></div>
                                        <div class="record-date" style="font-size:0.85rem; color:#888;"><?php echo date('M d, Y', strtotime($upload['uploaded_at'])); ?></div>
                                    </div>
                                    <div class="dropdown" style="position: relative;">
                                        <button class="dropbtn" onclick="toggleDropdown(<?php echo $upload['id']; ?>)" style="background:none; border:none; font-size:1.5rem; cursor:pointer;">⋮</button>
                                        <div id="dropdown-<?php echo $upload['id']; ?>" class="dropdown-content" style="display:none; position:absolute; right:0; background-color:#fff; min-width:120px; box-shadow:0px 8px 16px 0px rgba(0,0,0,0.2); z-index:100; border-radius:4px; text-align: left;">
                                            <a href="#" onclick="renameItem('record', <?php echo $upload['id']; ?>, '<?php echo addslashes($upload['filename']); ?>'); return false;" style="color:black; padding:12px 16px; text-decoration:none; display:block; font-size:14px;" onmouseover="this.style.backgroundColor='#f1f1f1'" onmouseout="this.style.backgroundColor='white'">Rename</a>
                                            <a href="#" onclick="deleteItem('record', <?php echo $upload['id']; ?>); return false;" style="color:red; padding:12px 16px; text-decoration:none; display:block; font-size:14px;" onmouseover="this.style.backgroundColor='#f1f1f1'" onmouseout="this.style.backgroundColor='white'">Delete</a>
                                            <a href="<?php echo $filepath; ?>" download style="color:black; padding:12px 16px; text-decoration:none; display:block; font-size:14px;" onmouseover="this.style.backgroundColor='#f1f1f1'" onmouseout="this.style.backgroundColor='white'">Download</a>
                                        </div>
                                    </div>
                                </div>
                            <?php 
                                endforeach;
                            else:
                            ?>
                                <div class="no-records">
                                    <p>No files uploaded yet</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Center Bar (Feed) -->
                <div class="content-area">
                    <!-- Share Post Area -->
                    <div class="share-post bgwhite">
                        <div class="share-post-top">
                            <img src="img/logo.jpg" onerror="this.src='https://www.w3schools.com/howto/img_avatar.png'" alt="User">
                            <button class="share-post-button" onclick="createpost(1);">Start a post</button>
                        </div>
                        <div class="share-actions">
                            <div class="share-action-item" onclick="createpost('photo');">
                                <svg fill="#378fe9" viewBox="0 0 24 24"><path d="M19 4H5a3 3 0 00-3 3v10a3 3 0 003 3h14a3 3 0 003-3V7a3 3 0 00-3-3zm1 13a1 1 0 01-.29.71L16 14l-2 2-6-6-4 4V7a1 1 0 011-1h14a1 1 0 011 1zm-2-7a2 2 0 11-2-2 2 2 0 012 2z"/></svg>
                                <span>Photo</span>
                            </div>
                            <div class="share-action-item" onclick="createpost('video');">
                                <svg fill="#5f9b41" viewBox="0 0 24 24"><path d="M19 4H5a3 3 0 00-3 3v10a3 3 0 003 3h14a3 3 0 003-3V7a3 3 0 00-3-3zm-9 12V8l6 4z"/></svg>
                                <span>Video</span>
                            </div>
                            <div class="share-action-item" onclick="filterEvents();">
                                <svg fill="#c37d16" viewBox="0 0 24 24"><path d="M3 3v15a3 3 0 003 3h12a3 3 0 003-3V3zm13 1.75A1.25 1.25 0 1114.75 6 1.25 1.25 0 0116 4.75zm-8 0A1.25 1.25 0 116.75 6 1.25 1.25 0 018 4.75zM19 18a1 1 0 01-1 1H6a1 1 0 01-1-1V9h14z"/></svg>
                                <span>Event</span>
                            </div>
                            <div class="share-action-item" onclick="createpost('article');">
                                <svg fill="#e16745" viewBox="0 0 24 24"><path d="M21 3v2H3V3zm-6 6h6V7h-6zm0 4h6v-2h-6zm0 4h6v-2h-6zM3 21h18v-2H3zM13 7H3v10h10z"/></svg>
                                <span>Article</span>
                            </div>
                        </div>
                    </div>

                    <!-- Post Feed -->
                    <?php
                    $currentUserId = $_SESSION["user"]["userid"];
                    $stmt = $conn->prepare("SELECT followingid FROM `following` WHERE `userid` = " . $currentUserId);
                    $stmt->execute();
                    
                    $followingIds = [];
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $followingIds[] = $row['followingid'];
                    }
                    // Always include own posts
                    $followingIds[] = $currentUserId;
                    
                    $idList = implode(',', array_map('intval', $followingIds));
                    
                    // Show newest posts first
                    $sql = "SELECT * FROM `post` WHERE `userid` IN ($idList) ORDER BY id DESC";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute();

                    // Display Posts
                    if ($stmt->rowCount() > 0) {
                        foreach ($stmt->fetchAll() as $v) {
                            $stmt2 = $conn->prepare("SELECT * FROM `user` WHERE `id` = " . $v["userid"]);
                            $stmt2->execute();
                            $postfname = "";
                            $postlname = "";
                            foreach ($stmt2->fetchAll() as $k2 => $v2) {
                                $postfname = $v2["firstname"];
                                $postlname = $v2["lastname"];
                            }

                            $deleteBtn = '';
                            if ($v['userid'] == $_SESSION['user']['userid'] || (isset($_SESSION['user']['role']) && strtolower($_SESSION['user']['role']) == 'admin')) {
                                $deleteBtn = '<span onclick="deleteItem(\'post\', '.$v['id'].')" style="cursor:pointer; color:red; margin-left: auto; font-size: 1.2rem;" title="Delete Post">🗑️</span>';
                            }
                            
                            echo '<div class="bgwhite w-100 mb-3" style="border-radius: 8px;" >
                                  <div class="mt-3 d-flex align-items-center">
                                      <img src="img/logo.jpg" onerror="this.src=\'https://www.w3schools.com/howto/img_avatar.png\'" class="rounded-circle m-3" style="width: 48px; height:48px;" />
                                      <div class="d-flex mt-3 m-0 flex-column">
                                          <h6 class="m-0">' . htmlspecialchars($postfname) . ' ' . htmlspecialchars($postlname) . '</h6>
                                          <span style="font-size: 12px; color: var(--secondary-text)">Member</span>
                                      </div>
                                      ' . $deleteBtn . '
                                  </div>
                                  <div id="post"  class="px-3 pb-3" style="text-align: justify; overflow:auto;">' . $v["content"] . '</div>
                              </div>';
                        }
                    } else {
                        echo '<div class="text-center p-5 text-muted">
                                <h5>No posts yet</h5>
                                <p>Start by creating a post or following others!</p>
                              </div>';
                    }
                    ?>
                </div>

                <!-- Right Bar (Optional) -->
                <!-- Right Bar (Optional) -->
                <div class="right-bar">


                    <div class="bgwhite p-3 mt-3" style="border-radius: 8px;">
                         <h6 class="mb-3">Add to your feed</h6>
                         <p style="font-size: 14px; color: var(--secondary-text)">You're all caught up!</p>
                    </div>
                </div>
            </div>

            </body>

            <!-- SharePost Modal -->
            <div id="modal">
                <div id="win">
                    <form method="post" enctype="multipart/form-data" class="text-center">
                        <input type="hidden" name="action" value="sharepost" />
                        <input type="hidden" name="userid" value="<?php echo $_SESSION["user"]["userid"] ?>" />
                        
                        <div id="media-upload-area" class="" style="display:none; margin-bottom: 10px; text-align: left;">
                            <label id="media-label" style="font-weight: 600; font-size: 0.9em; display: block; margin-bottom: 5px;">Upload Media</label>
                            <input type="file" name="postMedia" id="postMedia" class="form-control" />
                        </div>

                        <textarea name="postcontent" id="postcontent" class="h-100" style="height: 100vh;"></textarea>
                        <div class="modal-actions">
                            <button type="button" class="btn-modal-close" onclick="createpost(0)">✕ Close</button>
                            <input type="submit" value="Share Post" class="btn-modal-submit" />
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
        <?php  } ?>