<?php
    include "dbconnect.php";

    $text =  $_POST['text']; 

    if($text != ""){
        $searchTerm = "%$text%";
        $stmt = $conn->prepare("SELECT id, firstname, lastname FROM `user` WHERE firstname LIKE ? OR lastname LIKE ?");
        $stmt->execute([$searchTerm, $searchTerm]);

        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); 
    }
    else{
        echo  "";
    }

?>
