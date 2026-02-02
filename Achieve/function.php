<?php
require "dbconnect.php";

function getParams()
{
    foreach ($_REQUEST as $key => $value) {
        $GLOBALS[$key] = trim($value);
    }
}

function signup($mail, $fname, $lname, $age, $gender, $pass, $country, $city)
{
    global $conn;
    $countryid = null;
    $cityid = null;

    if ($mail != "" && $pass != "" && $fname != "" && $lname != "" && $gender != "") {
        if ($country != "") {
            $stmt = $conn->prepare("SELECT id FROM `countries` WHERE `name` = ?");
            $stmt->execute([$country]);
            $row = $stmt->fetch();
            if ($row) {
                $countryid = $row["id"];
            }
        }

        if ($city != "") {
            $stmt = $conn->prepare("SELECT id FROM `city` WHERE `name` = ?");
            $stmt->execute([$city]);
            $row = $stmt->fetch();
            if ($row) {
                $cityid = $row['id'];
            }
        }

        try {
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
            $sql = "INSERT INTO `user`(`firstname`, `lastname`, `mail`, `gender`, `password`, `countryid`, `cityid`, `role`) VALUES (?, ?, ?, ?, ?, ?, ?, 'student')";  
            $stmt = $conn->prepare($sql);
            $stmt->execute([$fname, $lname, $mail, $gender, $hashed_pass, $countryid, $cityid]);
            return true;
        } catch (PDOException $e) {
            error_log("Signup failed: " . $e->getMessage());
            return false;
        }
    } 
    return false;
}

function signin($mail, $pass)
{
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT * FROM `user` WHERE `mail` = ?");
        $stmt->execute([$mail]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($pass, $user['password'])) {
            return $user;
        }
    } catch (PDOException $e) {
        error_log("Signin failed: " . $e->getMessage());
    }
    return false;
}
