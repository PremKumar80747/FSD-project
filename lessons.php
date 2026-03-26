<?php
require_once '../config/db.php';
$pdo = getDBConnection();

$method = $_SERVER['REQUEST_METHOD'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($method === 'GET') {
    $course_id = $_GET['course_id'] ?? 0;
    
    if (!$course_id) {
        jsonResponse(false, 'Course ID is required');
    }

    // Check if user is admin OR enrolled in the course
    requireUser();
    $is_admin = $_SESSION['role'] === 'admin';
    
    if (!$is_admin) {
        $stmt = $pdo->prepare('SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?');
        $stmt->execute([$_SESSION['user_id'], $course_id]);
        if (!$stmt->fetch()) {
            // Not enrolled but trying to fetch lessons
            // Send lessons without content/video
            $stmt = $pdo->prepare('SELECT id, title, order_index FROM lessons WHERE course_id = ? ORDER BY order_index ASC, id ASC');
            $stmt->execute([$course_id]);
            $lessons = $stmt->fetchAll();
            jsonResponse(true, 'Lessons fetched (preview)', ['lessons' => $lessons, 'enrolled' => false]);
        }
    }

    // Is enrolled or admin
    $stmt = $pdo->prepare('SELECT * FROM lessons WHERE course_id = ? ORDER BY order_index ASC, id ASC');
    $stmt->execute([$course_id]);
    $lessons = $stmt->fetchAll();
    jsonResponse(true, 'Lessons fetched', ['lessons' => $lessons, 'enrolled' => true]);
}
elseif ($method === 'POST') {
    requireAdmin();

    if ($action === 'create') {
        $course_id = $_POST['course_id'] ?? 0;
        $title = $_POST['title'] ?? '';
        $content = $_POST['content'] ?? '';
        $video_url = $_POST['video_url'] ?? '';

        if (!$course_id || empty($title)) {
            jsonResponse(false, 'Course ID and title are required');
        }

        $stmt = $pdo->prepare('INSERT INTO lessons (course_id, title, content, video_url) VALUES (?, ?, ?, ?)');
        if ($stmt->execute([$course_id, $title, $content, $video_url])) {
            jsonResponse(true, 'Lesson created');
        } else {
            jsonResponse(false, 'Failed to create lesson');
        }
    }
    elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        $stmt = $pdo->prepare('DELETE FROM lessons WHERE id = ?');
        if ($stmt->execute([$id])) {
            jsonResponse(true, 'Lesson deleted');
        } else {
            jsonResponse(false, 'Failed to delete lesson');
        }
    }
}
?>
