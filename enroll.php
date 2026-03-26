<?php
require_once '../config/db.php';
$pdo = getDBConnection();

$method = $_SERVER['REQUEST_METHOD'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

requireUser(); // Must be logged in

if ($method === 'GET' && $action === 'my_courses') {
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare('
        SELECT c.*, e.enrolled_at 
        FROM courses c 
        JOIN enrollments e ON c.id = e.course_id 
        WHERE e.user_id = ?
        ORDER BY e.enrolled_at DESC
    ');
    $stmt->execute([$user_id]);
    $courses = $stmt->fetchAll();
    jsonResponse(true, 'Enrolled courses fetched', $courses);
}
elseif ($method === 'POST' && $action === 'enroll') {
    $user_id = $_SESSION['user_id'];
    $course_id = $_POST['course_id'] ?? 0;

    if (!$course_id) {
        jsonResponse(false, 'Course ID is required');
    }

    // Check if already enrolled
    $stmt = $pdo->prepare('SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?');
    $stmt->execute([$user_id, $course_id]);
    if ($stmt->fetch()) {
        jsonResponse(false, 'Already enrolled in this course');
    }

    $stmt = $pdo->prepare('INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)');
    if ($stmt->execute([$user_id, $course_id])) {
        jsonResponse(true, 'Successfully enrolled');
    } else {
        jsonResponse(false, 'Failed to enroll');
    }
}
elseif ($method === 'GET' && $action === 'check') {
    $user_id = $_SESSION['user_id'];
    $course_id = $_GET['course_id'] ?? 0;
    
    $stmt = $pdo->prepare('SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?');
    $stmt->execute([$user_id, $course_id]);
    if ($stmt->fetch()) {
        jsonResponse(true, 'Enrolled', ['enrolled' => true]);
    } else {
        jsonResponse(true, 'Not enrolled', ['enrolled' => false]);
    }
}
?>
