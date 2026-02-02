<?php
    include "function.php";
    session_start();
    if (!isset($_SESSION["user"])) {
        die("Unauthorized");
    }

    $action = "";
    getParams();

    $currentUser = $_SESSION["user"]["userid"];
    $targetUser = (int)$followingid;

    if($action == "follow"){
        $stmt = $conn->prepare("INSERT INTO `following`(`userid`, `followingid`) VALUES (?, ?)");
        $stmt->execute([$currentUser, $targetUser]);
    }elseif($action == "unfollow"){
        $stmt = $conn->prepare("DELETE FROM `following` WHERE `userid` = ? AND `followingid` = ?");
        $stmt->execute([$currentUser, $targetUser]);
    }

    echo "successfully completed";
?>