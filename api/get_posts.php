<?php
header('Content-Type: application/json');
require_once("db_controller.php");

$query = 'SELECT * FROM posts ORDER BY created DESC';

$stmt = $pdo->prepare($query);
$stmt->execute();

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($posts);

