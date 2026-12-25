
<?php

require_once __DIR__ . "/../config/database.php";
session_start();

$titre = $_POST["titre"];
$auteur = $_POST["auteur"];
$annee_publication = $_POST["annee_publication"];
$nombre_exemplaires = $_POST["nombre_exemplaires"];
$isbn = $_POST["isbn"];
$categories = $_POST["categories"] ?? [];

try {

    $pdo->beginTransaction();

    $sql = "INSERT INTO ouvrage 
            (titre, auteur, annee_publication, isbn, nombre_exemplaires) 
            VALUES (:titre, :auteur, :annee_publication, :isbn, :nombre_exemplaires)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "titre" => $titre,
        "auteur" => $auteur,
        "annee_publication" => $annee_publication,
        "isbn" => $isbn,
        "nombre_exemplaires" => $nombre_exemplaires
    ]);

    $id = $pdo->lastInsertId();

    $sqli = "SELECT id_categorie FROM categories WHERE libelle = :libelle";
    $stmt = $pdo->prepare($sqli);

    $sqlInsert = "INSERT INTO ouvrage_categories 
                  (id_ouvrage, id_categorie) 
                  VALUES (:id_ouvrage, :id_categorie)";

    $stmtInsert = $pdo->prepare($sqlInsert);

    foreach ($categories as $categorie) {

        $stmt->execute([
            "libelle" => $categorie
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            $stmtInsert->execute([
                "id_ouvrage" => $id,
                "id_categorie" => $result["id_categorie"]
            ]);
        }
    }

    $pdo->commit();

    header("Location: ../dashboard.php?ajouter=success");
    exit;

} catch (PDOException $e) {

    $pdo->rollBack();

    echo "Erreur lors de l'ajout : " . $e->getMessage();

}

?>
