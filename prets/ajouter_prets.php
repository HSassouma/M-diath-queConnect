<?php

require_once __DIR__ . "/../config/database.php";

if (($_SERVER["REQUEST_METHOD"] ?? "") !== "POST") {
    header("Location: prets.php?ajouter=error&raison=invalide");
    exit;
}

$id_adherent = $_POST["id_adherent"] ?? null;
$id_ouvrage = $_POST["id_ouvrage"] ?? null;

if (
    !is_numeric($id_adherent) ||
    !is_numeric($id_ouvrage) ||
    (int) $id_adherent < 1 ||
    (int) $id_ouvrage < 1
) {
    header("Location: prets.php?ajouter=error&raison=invalide");
    exit;
}

$id_adherent = (int) $id_adherent;
$id_ouvrage = (int) $id_ouvrage;

try {

    $sqlAdherent = "SELECT id_adherent, statut FROM adherents WHERE id_adherent = :id_adherent";
    $stmtAdherent = $pdo->prepare($sqlAdherent);
    $stmtAdherent->execute([
        "id_adherent" => $id_adherent
    ]);
    $adherent = $stmtAdherent->fetch();

    if (!$adherent) {
        header("Location: prets.php?ajouter=error&raison=adherent");
        exit;
    }

    $sqlOuvrage = "SELECT id_ouvrage, nombre_exemplaires FROM ouvrage WHERE id_ouvrage = :id_ouvrage";
    $stmtOuvrage = $pdo->prepare($sqlOuvrage);
    $stmtOuvrage->execute([
        "id_ouvrage" => $id_ouvrage
    ]);
    $ouvrage = $stmtOuvrage->fetch();

    if (!$ouvrage) {
        header("Location: prets.php?ajouter=error&raison=ouvrage");
        exit;
    }

    if ($adherent["statut"] !== "actif") {
        header("Location: prets.php?ajouter=error&raison=statut");
        exit;
    }

    $sqlPretsEnCours = "SELECT COUNT(*) FROM prets WHERE id_ouvrage = :id_ouvrage AND date_retour_reelle IS NULL";
    $stmtPretsEnCours = $pdo->prepare($sqlPretsEnCours);
    $stmtPretsEnCours->execute([
        "id_ouvrage" => $id_ouvrage
    ]);
    $pretsEnCours = (int) $stmtPretsEnCours->fetchColumn();

    if ($pretsEnCours >= (int) $ouvrage["nombre_exemplaires"]) {
        header("Location: prets.php?ajouter=error&raison=stock");
        exit;
    }

    $sqlInsert = "INSERT INTO prets (id_adherent, id_ouvrage, date_sortie, date_retour_prevue, date_retour_reelle)
                  VALUES (:id_adherent, :id_ouvrage, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 10 DAY), NULL)";
    $stmtInsert = $pdo->prepare($sqlInsert);
    $stmtInsert->execute([
        "id_adherent" => $id_adherent,
        "id_ouvrage" => $id_ouvrage
    ]);

    header("Location: prets.php?ajouter=success");
    exit;

} catch (PDOException $e) {

    header("Location: prets.php?ajouter=error");
    exit;

}

?>
