<?php

$id = $_GET['id'] ?? null;

try {
    $con = new PDO("mysql:host=localhost;dbname=site_performance;charset=utf8", 
    "root", "");

    $sql = "DELETE FROM clientes WHERE id = :id";
    $qry = $con->prepare($sql);
    $qry->bindParam(":id", $id, PDO::PARAM_INT);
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
