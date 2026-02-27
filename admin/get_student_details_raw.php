<?php
include 'db.php';
header('Content-Type: application/json');

if (!isset($_GET['student_id'])) {
    echo json_encode(['error' => 'Missing ID']);
    exit;
}

$student_id = (int)$_GET['student_id'];

// Get student email to find user_id
$sql = "SELECT email FROM student WHERE student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$res = $stmt->get_result();
$student = $res->fetch_assoc();

if (!$student) {
    echo json_encode(['error' => 'Student not found']);
    exit;
}

$student_email = $student['email'];

// Find user_id
$sql_user = "SELECT id FROM user WHERE mail = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("s", $student_email);
$stmt_user->execute();
$user_res = $stmt_user->get_result();
$user_data = $user_res->fetch_assoc();
$user_id = $user_data ? $user_data['id'] : null;

$response = [
    'total_hours' => 0,
    'activity_labels' => [],
    'activity_data' => [],
    'logs' => []
];

if ($user_id) {
    // Total Hours
    $sql_hours = "SELECT SUM(hours) as total FROM student_activities WHERE student_id = ?";
    $stmt_hours = $conn->prepare($sql_hours);
    $stmt_hours->bind_param("i", $user_id);
    $stmt_hours->execute();
    $hours_res = $stmt_hours->get_result();
    $response['total_hours'] = (float)($hours_res->fetch_assoc()['total'] ?? 0);

    // Breakdown
    $sql_breakdown = "SELECT activity_name, SUM(hours) as total FROM student_activities WHERE student_id = ? GROUP BY activity_name";
    $stmt_b = $conn->prepare($sql_breakdown);
    $stmt_b->bind_param("i", $user_id);
    $stmt_b->execute();
    $b_res = $stmt_b->get_result();
    while($b = $b_res->fetch_assoc()) {
        $response['activity_labels'][] = $b['activity_name'];
        $response['activity_data'][] = (float)$b['total'];
    }

    // Logs
    $sql_logs = "SELECT activity_name, hours, created_at FROM student_activities WHERE student_id = ? ORDER BY created_at DESC LIMIT 5";
    $stmt_logs = $conn->prepare($sql_logs);
    $stmt_logs->bind_param("i", $user_id);
    $stmt_logs->execute();
    $logs_res = $stmt_logs->get_result();
    while($l = $logs_res->fetch_assoc()) {
        $l['formatted_date'] = date('d M y', strtotime($l['created_at']));
        $response['logs'][] = $l;
    }
}

echo json_encode($response);
$conn->close();
?>
