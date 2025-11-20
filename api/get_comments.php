<?php
header('Content-Type: application/json');
require_once("db_controller.php");

//print_r($_SERVER);

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['post_id'])) {
    $post_id = $_GET['post_id'];

    $query = 'SELECT * FROM comments WHERE post_id = :post_id';
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':post_id', $post_id);
    $stmt->execute();

    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($comments);

} else {
    echo json_encode(["error" => "Nesprávná metoda GET"]);
}
?>
