<?php
require_once '../config/db.php';
$pdo = getDBConnection();

$method = $_SERVER['REQUEST_METHOD'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// GET REQUESTS
if ($method === 'GET') {
    if (isset($_GET['id'])) {
        // Get single course
        $stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ?');
        $stmt->execute([$_GET['id']]);
        $course = $stmt->fetch();
        if ($course) {
            jsonResponse(true, 'Course found', $course);
        } else {
            jsonResponse(false, 'Course not found');
        }
    } else {
        // Get all courses (with optional search)
        $search = $_GET['search'] ?? '';
        if ($search) {
            $stmt = $pdo->prepare('SELECT * FROM courses WHERE title LIKE ? OR description LIKE ? ORDER BY id DESC');
            $stmt->execute(["%$search%", "%$search%"]);
        } else {
            $stmt = $pdo->query('SELECT * FROM courses ORDER BY id DESC');
        }
        $courses = $stmt->fetchAll();
        jsonResponse(true, 'Courses fetched', $courses);
    }
}
// POST REQUESTS (Admin Only)
elseif ($method === 'POST') {
    requireAdmin();

    if ($action === 'create') {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $image_url = $_POST['image_url'] ?? '';
        $status = $_POST['status'] ?? 'active';

        if (empty($title) || empty($description)) {
            jsonResponse(false, 'Title and description are required.');
        }

        $stmt = $pdo->prepare('INSERT INTO courses (title, description, price, image_url, status) VALUES (?, ?, ?, ?, ?)');
        if ($stmt->execute([$title, $description, $price, $image_url, $status])) {
            jsonResponse(true, 'Course created', ['id' => $pdo->lastInsertId()]);
        } else {
            jsonResponse(false, 'Failed to create course');
        }
    }
    elseif ($action === 'update') {
        $id = $_POST['id'] ?? 0;
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $image_url = $_POST['image_url'] ?? '';
        $status = $_POST['status'] ?? 'active';

        $stmt = $pdo->prepare('UPDATE courses SET title = ?, description = ?, price = ?, image_url = ?, status = ? WHERE id = ?');
        if ($stmt->execute([$title, $description, $price, $image_url, $status, $id])) {
            jsonResponse(true, 'Course updated');
        } else {
            jsonResponse(false, 'Failed to update course');
        }
    }
    elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        $stmt = $pdo->prepare('DELETE FROM courses WHERE id = ?');
        if ($stmt->execute([$id])) {
            jsonResponse(true, 'Course deleted');
        } else {
            jsonResponse(false, 'Failed to delete course');
        }
    }
}
?>
