    <?php
    include "dbconnect.php";

    session_start();
    if (!isset($_GET["userid"]) &&  !isset($_SESSION["user"])) {
        header("Location: signin.php", true, 303);
    } else {
        try {
            $userid = (int)$_GET["userid"];
            $stmt = $conn->prepare("SELECT * FROM user WHERE id = ?");
            $stmt->execute([$userid]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$user) throw new Exception("User not found");
        } catch (Exception $e) {
            header("Location: main.php", true, 303);
            exit();
        }
        include "header.php";
        ?>
        <a class="btn-return" href="main.php"><i class="fas fa-arrow-left"></i> Feed</a>
        <div class="container">
            <div class="profile-container">
                <!-- Profile Card -->
                <div class="profile-card">
                    <p id="userid" style="display: none;"><?php echo (int)$_SESSION["user"]["userid"] ?></p>
                    <p id="followingid" style="display: none;"><?php echo (int)$userid ?></p>
                    
                    <div class="profile-header">
                        <img src="img/logo.jpg" onerror="this.src='https://www.w3schools.com/howto/img_avatar.png'" class="profile-avatar" />
                        <h2 class="profile-name"><?php echo htmlspecialchars($user['firstname'] . " " . $user['lastname']); ?></h2>
                        <p class="profile-title">Full Stack Dev</p>
                    </div>

                    <div class="profile-stats">
                        <?php
                        $stmt = $conn->prepare("SELECT COUNT(*) FROM `post` WHERE userid = ?");
                        $stmt->execute([$userid]);
                        $postcount = $stmt->fetch();
                        $stmt = $conn->prepare("SELECT COUNT(*) FROM `following` WHERE userid = ?");
                        $stmt->execute([$userid]);
                        $followingcount = $stmt->fetch();
                        $stmt = $conn->prepare("SELECT COUNT(*) FROM `following` WHERE followingid = ?");
                        $stmt->execute([$userid]);
                        $followercount = $stmt->fetch();
                        ?>
                        <div class="stat-item">
                            <div class="stat-value"><?php echo $postcount[0] ?></div>
                            <div class="stat-label">Posts</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value"><?php echo $followercount[0] ?></div>
                            <div class="stat-label">Followers</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value"><?php echo $followingcount[0] ?></div>
                            <div class="stat-label">Following</div>
                        </div>
                    </div>

                    <div class="profile-actions">
                        <?php if ($_SESSION["user"]["userid"] != $user["id"]) {
                            try {
                                $stmt = $conn->prepare("SELECT * FROM `following` WHERE `userid` = ? AND `followingid` = ?");
                                $stmt->execute([$_SESSION["user"]["userid"], $userid]);
                                if ($stmt->rowCount() == 0) {
                                    echo '<button id="followbutton" class="btn-follow" onclick="follow()">Follow</button>';
                                } else {
                                    echo '<button id="followbutton" class="btn-following" onclick="follow()">Following</button>';
                                }
                            } catch (PDOException $e) {
                                // echo $e->getMessage();
                            }
                        } ?>
                        <a class="btn-return" href="main.php">← Return to Feed</a>
                    </div>
                </div>

                <!-- Posts Feed -->
                <div class="posts-feed">
                    <h3 class="feed-title">Posts</h3>
                    <?php
                    $stmt = $conn->prepare("SELECT * FROM `post` WHERE `userid` = ? ORDER BY id DESC");
                    $stmt->execute([$userid]);

                    foreach ($stmt->fetchAll() as $k => $v) {
                        $stmt2 = $conn->prepare("SELECT * FROM `user` WHERE `id` = ?");
                        $stmt2->execute([$v["userid"]]);
                        $v2 = $stmt2->fetch();
                        $postfname = $v2 ? $v2["firstname"] : "Unknown";
                        $postlname = $v2 ? $v2["lastname"] : "";

                        echo '<div class="post-card">
                                  <div class="post-header">
                                      <img src="img/logo.jpg" onerror="this.src=\'https://www.w3schools.com/howto/img_avatar.png\'" class="post-avatar" />
                                      <div class="post-author">
                                          <h6>' . htmlspecialchars($postfname) . ' ' . htmlspecialchars($postlname) . '</h6>
                                          <span>Member</span>
                                      </div>
                                  </div>
                                  <div class="post-content">' . $v["content"] . '</div>
                              </div>';
                    } ?>
                </div>
                </div>
            </div>
        </div>

        <script>
            let followbutton = document.getElementById("followbutton");
            let userid = document.getElementById("userid");
            let followingid = document.getElementById("followingid");
            let formdata = new FormData();

            function setbuttondesign() {
                if (!followbutton) return;
                formdata = new FormData();
                formdata.append('userid', userid.innerHTML);
                formdata.append('followingid', followingid.innerHTML);
                if (followbutton.textContent == "Follow") {
                    // Styles are handled by CSS classes now
                } else {
                    // Styles are handled by CSS classes now
                }
            }

            function follow() {
                setbuttondesign();
                let action = (followbutton.textContent == "Follow") ? "follow" : "unfollow";
                formdata.append('action', action);

                $.ajax({
                    type: "POST",
                    url: "followuser.php",
                    data: formdata,
                    contentType: false,
                    processData: false,
                    dataType: 'text',
                    success: function(data) {
                        window.location.reload();
                    }
                });
            }
        </script>
        </main>
    </body>
</html>
<?php } ?>