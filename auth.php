<?php
require_once "config/database.php";
$email=$_POST["email"];
$password=$_POST["password"];
if(empty($email)||empty($password)){
    echo"Veuillez remplir tous les champs";
    exit;
}
$sql="select * from users where email =:email";
$stmt=$pdo->prepare($sql);
$stmt->execute([
    "email"=>$email
]);
$user=$stmt->fetch();
if($user && password_verify($password,$user["password"])){
    echo"Connexion réussie";
}else{
    echo"Email ou mot de passe incorrect";
}

?>