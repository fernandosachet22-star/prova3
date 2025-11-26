<?php

$id = $_GET['id'] ?? null;

$con = new PDO("mysql:host=localhost;dbname=site_performance;charset=utf8", 
"root", ""); 

$sql = "DELETE FROM contato WHERE id = :id";
$qry = $con->prepare($sql);
$qry->bindParam(":id", $id, PDO::PARAM_INT);
$qry->execute();
