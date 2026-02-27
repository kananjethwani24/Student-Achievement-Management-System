<?php
include 'db.php';
$s = $conn->query("SELECT * FROM student WHERE student_id=1")->fetch_assoc();
echo "Student Email: " . $s['email'] . "\n";

$stmt = $conn->prepare("SELECT id FROM user WHERE mail=?");
$stmt->bind_param("s", $s['email']);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
echo "User ID: " . ($u['id'] ?? 'NULL') . "\n";

if ($u) {
    $act = $conn->query("SELECT COUNT(*) as c FROM student_activities WHERE student_id=".$u['id'])->fetch_assoc();
    echo "Activity Count: " . $act['c'] . "\n";
    
    $up = $conn->query("SELECT COUNT(*) as c FROM uploads WHERE userid=".$u['id'])->fetch_assoc();
    echo "Upload Count: " . $up['c'] . "\n";
}
?>
