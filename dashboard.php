
<?php
session_start();
require_once "config/database.php";
if (!isset($_SESSION["id_user"])) {
    header("Location: login.php");
    exit;
}

$prenom = htmlspecialchars($_SESSION["prenom"] ?? "Admin");
$nom = htmlspecialchars($_SESSION["nom"] ?? "");
$role = htmlspecialchars($_SESSION["role"] ?? "admin");
$sql="select*from ouvrage ;";
$stmt=$pdo->query($sql);
$books=$stmt->fetchAll(PDO::FETCH_ASSOC);

?>

