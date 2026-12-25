<?php

require_once __DIR__ . "/../config/database.php";

$id_ouvrage = $_POST["id_ouvrage"];
$titre = $_POST["titre"];
$auteur = $_POST["auteur"];
$annee_publication = $_POST["annee_publication"];
$nombre_exemplaires = $_POST["nombre_exemplaires"];
$isbn = $_POST["isbn"];
$categories = $_POST["categories"] ?? [];

try {

    $pdo->beginTransaction();

    $sql = "UPDATE ouvrage
            SET titre = :titre,
                auteur = :auteur,
                annee_publication = :annee_publication,
                isbn = :isbn,
                nombre_exemplaires = :nombre_exemplaires
            WHERE id_ouvrage = :id_ouvrage";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "titre" => $titre,
        "auteur" => $auteur,
        "annee_publication" => $annee_publication,
        "isbn" => $isbn,
        "nombre_exemplaires" => $nombre_exemplaires,
        "id_ouvrage" => $id_ouvrage
    ]);

    $sqlDelete = "DELETE FROM ouvrage_categories WHERE id_ouvrage = :id_ouvrage";
    $stmtDelete = $pdo->prepare($sqlDelete);

    $stmtDelete->execute([
        "id_ouvrage" => $id_ouvrage
    ]);

    $sqli = "SELECT id_categorie FROM categories WHERE libelle = :libelle";
    $stmtCategorie = $pdo->prepare($sqli);

    $sqlInsert = "INSERT INTO ouvrage_categories
                  (id_ouvrage, id_categorie)
                  VALUES (:id_ouvrage, :id_categorie)";

    $stmtInsert = $pdo->prepare($sqlInsert);

    foreach ($categories as $categorie) {

        $stmtCategorie->execute([
            "libelle" => $categorie
        ]);

        $result = $stmtCategorie->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            $stmtInsert->execute([
                "id_ouvrage" => $id_ouvrage,
                "id_categorie" => $result["id_categorie"]
            ]);
        }
    }

    $pdo->commit();

    header("Location: ../dashboard.php?modifier=success");
    exit;

} catch (PDOException $e) {

    $pdo->rollBack();

    header("Location: ../dashboard.php?modifier=error");
    exit;

}

?>
