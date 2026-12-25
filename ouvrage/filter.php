<?php
require_once __DIR__ . "/../config/database.php";

$categories = $_GET["categories"] ?? "";
$search = $_GET["search"] ?? "";
$limit = 10;
$page = $_GET["page"] ?? 1;
if (!is_numeric($page) || $page < 1) {
    $page = 1;
}
$page = (int) $page;
$offset = ($page - 1) * $limit;

$where = "";
$params = [];

if ($search !== "") {
    $where .= " AND (o.titre LIKE :search_title OR o.auteur LIKE :search_author)";
    $params["search_title"] = "%" . $search . "%";
    $params["search_author"] = "%" . $search . "%";
}

if ($categories !== "") {
    $where .= " AND c.libelle = :categorie";
    $params["categorie"] = $categories;
}

$countSql = "SELECT COUNT(DISTINCT o.id_ouvrage) AS total
             FROM ouvrage o
             LEFT JOIN ouvrage_categories oc ON o.id_ouvrage = oc.id_ouvrage
             LEFT JOIN categories c ON oc.id_categorie = c.id_categorie
             WHERE 1 = 1" . $where;
$stmtCount = $pdo->prepare($countSql);
$stmtCount->execute($params);
$totalBook = $stmtCount->fetchColumn();

$sql = "SELECT o.*, GROUP_CONCAT(c.libelle ORDER BY c.libelle SEPARATOR ', ') AS categories
        FROM ouvrage o
        LEFT JOIN ouvrage_categories oc ON o.id_ouvrage = oc.id_ouvrage
        LEFT JOIN categories c ON oc.id_categorie = c.id_categorie
        WHERE 1 = 1" . $where . "
        GROUP BY o.id_ouvrage
        ORDER BY o.id_ouvrage
        LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

return [
    "books" => $result,
    "totalBook" => $totalBook
];
?>
