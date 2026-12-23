<?php
require_once "config/database.php";
$categories=$_GET["categories"]??"";
$limit=10;
$page=$_GET["page"]?? 1;
if($page<1){
    $page=1;
}
$offset = ($page - 1) * $limit;

$sql = "SELECT o.*, c.libelle AS categories
        FROM ouvrage o
        LEFT JOIN ouvrage_categories oc ON o.id_ouvrage = oc.id_ouvrage
        LEFT JOIN categories c ON oc.id_categorie = c.id_categorie
        WHERE c.libelle =:categorie
        LIMIT $limit OFFSET $offset";
$stmt=$pdo->prepare($sql);
$stmt->execute([
    "categorie"=> $categories
]);
$result=$stmt->fetchALL(PDO::FETCH_ASSOC);
return $result
?>