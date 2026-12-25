<?php
require_once __DIR__ . "/../config/database.php";

if (($_SERVER["REQUEST_METHOD"] ?? "") !== "POST" || !isset($_POST["id_ouvrage"])) {
    header("Location: ../dashboard.php?delete=error");
    exit;
}

$id = $_POST["id_ouvrage"];

try {
    $sql = "DELETE FROM ouvrage WHERE id_ouvrage = :id";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "id" => $id
    ]);

    header("Location: ../dashboard.php?delete=success");
    exit;

} catch (PDOException $e) {
    header("Location: ../dashboard.php?delete=error");
    exit;
}