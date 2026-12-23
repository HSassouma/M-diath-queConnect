<?php
$limit=10;
$page=$_GET["page"]?? 1;
if($page<1){
    $page=1;
}
$offset = ($page - 1) * $limit;
$count=$pdo->query("select count(*) from ouvrage");
$totalBook=$count->fetchColumn();
$totalePage=ceil($totalBook/$limit);

$sql = "SELECT o.*,c.libelle AS categories FROM ouvrage o LEFT JOIN ouvrage_categories oc ON o.id_ouvrage= oc.id_ouvrage LEFT JOIN categories c ON oc.id_categorie=c.id_categorie limit $limit offset $offset ";
$stmt = $pdo->query($sql);
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
$sql = "SELECT CONCAT(a.nom, ' ', a.prenom) AS nom_complet, o.titre, p.date_sortie FROM adherents AS a JOIN prets AS p ON a.id_adherent = p.id_adherent JOIN ouvrage AS o ON p.id_ouvrage = o.id_ouvrage";
$stmt = $pdo->query($sql);
$prets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>