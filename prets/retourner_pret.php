<?php
require_once __DIR__ . "/../config/database.php";
session_start();

if (!isset($_SESSION["id_user"])) {
    header("Location: ../login.php");
    exit;
}
$retourne=$_POST["id_pret"]?? null;
$sql="update prets set date_retour_reelle=CURDATE() where id_pret=:id AND date_retour_reelle IS NULL;";
$stmt=$pdo->prepare($sql);
$stmt->execute([
    "id"=>$retourne
]);
if ($stmt->rowCount() > 0) {
    header("Location: prets.php?retour=success");
} else {
    header("Location: prets.php?retour=error");
};
exit
?>