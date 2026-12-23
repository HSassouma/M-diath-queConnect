<?php
require_once "config/database.php";
require_once "ouvrage_prets_pagination.php";

$search = $_GET["search"] ?? "";

$limit = 10;
$page = $_GET["page"] ?? 1;

if (!is_numeric($page) || $page < 1) {
    $page = 1;
}

$page = (int) $page;
$offset = ($page - 1) * $limit;

$sql = "SELECT o.*, c.libelle AS categories
        FROM ouvrage o
        LEFT JOIN ouvrage_categories oc ON o.id_ouvrage = oc.id_ouvrage
        LEFT JOIN categories c ON oc.id_categorie = c.id_categorie
        WHERE o.titre LIKE :search OR o.auteur LIKE :search
        LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    "search" => "%$search%"
]);

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

return $result;
header("location: dashboard.php")
?>