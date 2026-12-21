<?php 
$host="localhost";
$db="bibliotech";
$username="root";
$password="1234";

try{
    $pdo=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$username,$password); 
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
}
catch(PDOExeption $e){
    error_log($e->getMessage());
    die("Database connection failed .");

}

?>