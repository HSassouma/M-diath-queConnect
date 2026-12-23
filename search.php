<?php
require_once "config/database.php";
require_once "ouvrage_prets_pagination.php";
$search=$_GET["search"];
$sql = "SELECT o.*,c.libelle AS categories FROM ouvrage o LEFT JOIN ouvrage_categories oc ON o.id_ouvrage= oc.id_ouvrage LEFT JOIN categories c ON oc.id_categorie=c.id_categorie where o.titre like :search or o.auteur like :search limit $limit offset $offset  ";
$stmt=$pdo->prepare($sql);
$stmt->execute([
    "search"=>"%$search%"
]);
$result=$stmt->fetchAll(PDO::FETCH_ASSOC);


?>