<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mem_id = $_POST['member_id'];  // student selected
    $club_id = $_POST['club_id'];   // club they are being added to
    $scholarship_type = $_POST['scholarship_type'];
    $start_date = $_POST['start_date'];
    $expiry_date = $_POST['expiry_date'];

    // Insert new record into `group`
    $insert = $conn->query("INSERT INTO `group` (club_id, member_id, scholarship_type, start_date, expiry_date) 
                            VALUES ('$club_id', '$mem_id', '$scholarship_type', '$start_date', '$expiry_date')");

    if (!$insert) {
        echo json_encode(['error' => 'Database insert failed: '.$conn->error]);
        exit;
    }

    // Try to fetch student from `member` table first
    $member = $conn->query("SELECT * FROM member WHERE mem_id = '$mem_id'")->fetch_assoc();

    if (!$member) {
        // If not found, try from `users` (list.php source)
        $user = $conn->query("SELECT * FROM users WHERE id = '$mem_id'")->fetch_assoc();
        if ($user) {
            $member = [
                'id_number' => $user['id_number'] ?? '',
                'firstname' => $user['firstname'],
                'middlename' => $user['middlename'],
                'lastname' => $user['lastname'],
                'status' => $user['status'] ?? '',
                'program' => $user['program'] ?? '',
                'year' => $user['year'] ?? '',
                'gpa' => $user['gpa'] ?? '',
                'student_id_photo' => $user['photo'] ?? null
            ];
        }
    }

    if (!$member) {
        echo json_encode(['error' => 'Student not found in either member or users']);
        exit;
    }

    // Get the ID of the new record in group
    $group_id = $conn->insert_id;

    // Prepare JSON response
    echo json_encode([
        'success' => true,
        'group_id' => $group_id,
        'club_id' => $club_id,
        'id_number' => $member['id_number'],
        'firstname' => $member['firstname'],
        'middlename' => $member['middlename'],
        'lastname' => $member['lastname'],
        'status' => $member['status'],
        'program' => $member['program'],
        'year' => $member['year'],
        'gpa' => $member['gpa'],
        'start_date' => $start_date,
        'expiry_date' => $expiry_date,
        'photo' => $member['student_id_photo'] // for table image
    ]);
}
?>
