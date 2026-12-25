
<?php

require_once __DIR__ . "/../config/database.php";

$search = trim($_GET["search"] ?? "");

$limit = 10;

$page = $_GET["page_prets"] ?? 1;

if (!is_numeric($page) || $page < 1) {
    $page = 1;
}

$page = (int) $page;

$where = "";
$params = [];

if ($search !== "") {
    $where = "WHERE o.titre LIKE :titre
              OR a.nom LIKE :nom
              OR a.prenom LIKE :prenom";

    $params = [
        "titre" => "%$search%",
        "nom" => "%$search%",
        "prenom" => "%$search%"
    ];
}

$sqlCount = "SELECT COUNT(*)
             FROM prets p
             JOIN adherents a ON p.id_adherent = a.id_adherent
             JOIN ouvrage o ON p.id_ouvrage = o.id_ouvrage
             $where";

$stmtCount = $pdo->prepare($sqlCount);
$stmtCount->execute($params);

$totalPrets = $stmtCount->fetchColumn();

$totalPages = ceil($totalPrets / $limit);

if ($totalPages < 1) {
    $totalPages = 1;
}

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $limit;

$sql = "SELECT
            p.id_pret,
            CONCAT(a.nom, ' ', a.prenom) AS nom_complet,
            o.titre,
            p.date_sortie,
            p.date_retour_prevue,
            p.date_retour_reelle
        FROM prets p
        JOIN adherents a ON p.id_adherent = a.id_adherent
        JOIN ouvrage o ON p.id_ouvrage = o.id_ouvrage
        $where
        ORDER BY p.id_pret DESC
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(":$key", $value);
}

$stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);

$stmt->execute();

$prets = $stmt->fetchAll(PDO::FETCH_ASSOC);

return [
    "prets" => $prets,
    "page" => $page,
    "totalPages" => $totalPages,
    "totalPrets" => $totalPrets
];

?>
