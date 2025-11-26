<?php

$con = new PDO("mysql:host=localhost;dbname=site_performance;charset=utf8", 
"root", ""); 

$sql = "SELECT id, nome, email, mensagem, DATE_FORMAT(data, '%d/%m/%Y %H:%i') as data_formatada FROM contato ORDER BY id DESC";
$qry = $con->prepare($sql);
$qry->execute();

$registros = $qry->fetchAll(PDO::FETCH_OBJ);
echo json_encode($registros);
