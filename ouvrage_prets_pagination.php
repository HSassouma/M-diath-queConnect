<?php
function get_ouvrage($pdo,$result,$totalBook = null){
    $limit=10;
$page=$_GET["page"]?? 1;
if(!is_numeric($page) || $page<1){
    $page=1;
}
$page=(int)$page;
    if($totalBook===null){
$count=$pdo->query("select count(*) from ouvrage");
$totalBook=$count->fetchColumn();
    }
$totalePage=ceil($totalBook/$limit);
if($totalePage<1){
    $totalePage=1;
}
    return  [
    "books" => $result,
    "page" => $page,
    "totalePage" => $totalePage
];
    
}
function getPrets($pdo){
    $sql = "SELECT CONCAT(a.nom, ' ', a.prenom) AS nom_complet, o.titre, p.date_sortie,p.date_retour_prevue,  p.date_retour_reelle FROM adherents AS a JOIN prets AS p ON a.id_adherent = p.id_adherent JOIN ouvrage AS o ON p.id_ouvrage = o.id_ouvrage ORDER BY p.id_pret DESC LIMIT 7;";
$stmt = $pdo->query($sql);
$prets = $stmt->fetchAll(PDO::FETCH_ASSOC);
return $prets;
}


?>