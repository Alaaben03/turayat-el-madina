<?php
require_once '../includes/db.php';

$article_id = $_GET['id'] ?? null;
if ($article_id) {
    $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->execute([$article_id]);
}

header('Location: dashboard.php');
exit;
?>