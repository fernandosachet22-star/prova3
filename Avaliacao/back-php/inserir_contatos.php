<?php

$nome = $_GET['nome'] ?? "";
$email = $_GET['email'] ?? "";
$mensagem = $_GET['mensagem'] ?? "";

$con = new PDO("mysql:host=localhost;dbname=site_performance;charset=utf8", 
"root", ""); 

$sql = "INSERT INTO contato (nome, email, mensagem) 
        VALUES (:nome, :email, :mensagem)";
$qry = $con->prepare($sql);
$qry->bindParam(":nome", $nome, PDO::PARAM_STR);
$qry->bindParam(":email", $email, PDO::PARAM_STR);
$qry->bindParam(":mensagem", $mensagem, PDO::PARAM_STR);
$qry->execute();