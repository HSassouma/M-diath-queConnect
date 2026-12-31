<?php
session_start();
require_once "config/database.php";
require_once "entites/Utilisateur.php";
$email=$_POST["email"];
$password=$_POST["password"];
if(empty($email)||empty($password)){
    header("Location: login.php");
    exit;
}
$pdo =new Connexion();
$pdo=$pdo->connectDB();
$sql="select * from users where email =:email";
$stmt=$pdo->prepare($sql);
$stmt->execute([
    "email"=>$email
]);
$user=$stmt->fetch();
if($user && password_verify($password,$user["password"])){
    $utilisateur=new Utilisateur($user["id_user"],$user["nom"],$user["prenom"],$user["email"],$user["password"],$user["role"]);

   session_regenerate_id(true);
   $_SESSION["id_user"]=$utilisateur->getId();
   $_SESSION["nom"]=$utilisateur->getName();
   $_SESSION["prenom"]=$utilisateur->getPrenom();
   $_SESSION["role"]=$utilisateur->getRole();
   header("Location: dashboard.php");
   
   exit;
    
}else{

    header("Location: login.php?error=1");
    
}

