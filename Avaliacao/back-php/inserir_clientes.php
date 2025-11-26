<?php

$nome = $_GET['nome'] ?? "";
$depoimento = $_GET['depoimento'] ?? "";
$imagem = $_GET['imagem'] ?? ""; 

try {
    $con = new PDO("mysql:host=localhost;dbname=site_performance;charset=utf8", 
    "root", "");

    $sql = "INSERT INTO clientes (nome, depoimento, imagem, data) 
            VALUES (:nome, :depoimento, :imagem, NOW())";
    $qry = $con->prepare($sql);
    $qry->bindParam(":nome", $nome);
    $qry->bindParam(":depoimento", $depoimento);
    $qry->bindParam(":imagem", $imagem);

    $qry->execute();

    echo json_encode([
        "status" => "sucesso"
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "erro",
        "mensagem" => $e->getMessage()
    ]);
}
