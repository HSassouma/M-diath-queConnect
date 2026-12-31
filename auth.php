<?php
session_start();
require_once "config/database.php";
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
   session_regenerate_id(true);
   $_SESSION["id_user"]=$user["id_user"];
   $_SESSION["nom"]=$user["nom"];
   $_SESSION["prenom"]=$user["prenom"];
   $_SESSION["role"]=$user["role"];
   header("Location: dashboard.php");
   
   exit;
    
}else{

    header("Location: login.php?error=1");
    

}

