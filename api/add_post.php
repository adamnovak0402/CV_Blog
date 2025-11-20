<?php
header('Content-Type: application/json');
require_once("db_controller.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty($_POST["title"]) || empty($_POST["content"])){
        echo json_encode(["error" => "Title a content je prázdný"]);
        die();
    }

    $query = 'INSERT INTO posts (title, content) VALUES (:title, :content)';
    $stmt = $pdo->prepare($query);

    $stmt->bindParam(':title', $_POST["title"]);
    $stmt->bindParam(':content', $_POST["content"]);

    try {
        $stmt->execute();
        echo json_encode(["message" => "Příspěvek byl úspěšně přidán."]);
    } catch (PDOException $e) {
        echo json_encode(["error" => "Chyba při přidávání příspěvku: " . $e->getMessage()]);
    }
}