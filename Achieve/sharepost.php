<?php   
session_start();
if (!isset($_SESSION["user"])) {
    die(json_encode(['error' => 'Unauthorized']));
}

$image = isset($_FILES["image"]) ? $_FILES["image"] : ""; 
if (empty($image)) die(json_encode(['error' => 'No image']));

$dir = "img/";
if (!is_dir($dir)) mkdir($dir, 0777, true);

$file = basename($image["name"]);
$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

$filename = $dir . date("his") . "_" . uniqid() . "." . $ext;
$check = getimagesize($image["tmp_name"]);
$ok = $check && in_array($ext, ["jpg", "png", "jpeg", "gif"]);  

if ($ok) {
    if (move_uploaded_file($image["tmp_name"], $filename)) {
        echo json_encode(['imagename' => $filename]);
    } else {
        echo json_encode(['error' => 'Failed to move uploaded file']);
    }
} else {
    echo json_encode(['error' => 'Invalid file']);
}
?>
