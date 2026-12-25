
<?php

function get_prets_pagination($pdo)
{
    $limit = 10;

    $page = $_GET["page_prets"] ?? 1;

    if (!is_numeric($page) || $page < 1) {
        $page = 1;
    }

    $page = (int) $page;

    $sqlCount = "SELECT COUNT(*) FROM prets";
    $stmtCount = $pdo->query($sqlCount);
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
            FROM prets AS p
            JOIN adherents AS a
                ON p.id_adherent = a.id_adherent
            JOIN ouvrage AS o
                ON p.id_ouvrage = o.id_ouvrage
            ORDER BY p.id_pret DESC
            LIMIT :limit OFFSET :offset";

    $stmt = $pdo->prepare($sql);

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
}

?>
