<?php
/**
 * Delete Student  —  students/delete.php
 * Handles deletion via GET request (confirmed by JS dialog on view page)
 */
require_once __DIR__ . '/../includes/auth.php';
requireAuth();
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    setFlash('danger','Invalid request.');
    redirect(BASE_URL.'students/view.php');
}

// Fetch student
$stmt = $db->prepare('SELECT full_name,profile_image FROM students WHERE id=? LIMIT 1');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash('danger','Student not found.');
    redirect(BASE_URL.'students/view.php');
}

// Delete profile image (if not default)
if ($student['profile_image'] !== 'default.png') {
    $imgFile = UPLOAD_DIR . $student['profile_image'];
    if (file_exists($imgFile)) {
        @unlink($imgFile);
    }
}

// Delete record
$del = $db->prepare('DELETE FROM students WHERE id=?');
$del->execute([$id]);

setFlash('success','"' . $student['full_name'] . '" has been deleted successfully.');
redirect(BASE_URL.'students/view.php');
