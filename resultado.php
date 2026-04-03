<?php

    $id = $_POST["id"];
    $title = $_POST["title"];
    $body = $_POST["body"];
    $userId = $_POST["userId"];

    $urlAPI = "https://jsonplaceholder.typicode.com/posts/$id";

    $dadosParaEnvio = [];

    if(!empty($title))
        $dadosParaEnvio["title"] = $title;

    if(!empty($body))
        $dadosParaEnvio["body"] = $body;

    if(!empty($userId))
        $dadosParaEnvio["userId"] = $userId;

    if(empty($dadosParaEnvio))
    {
        echo "Nenhum dado para ser atualizado"."<br>";
        echo '<a href="index.php">Voltar</a>';
        exit();
    }

    $curl = curl_init($urlAPI);

    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PATCH");
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($dadosParaEnvio));
    curl_setopt($curl, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($curl);

    $dadosRetornados = json_decode($response, true);

    if(curl_errno($curl))
        echo "Erro ao realizar a requisição".curl_error($curl);
    else
    {
        echo "Dados atualizados"."<br><br";
        echo "Id da postagem: ".$dadosRetornados["id"]."<br>";
        echo "Título da postagem: ".$dadosRetornados["title"]."<br>";
        echo "Corpo da postagem: ".$dadosRetornados["body"]."<br>";
        echo "Id do usuário: ".$dadosRetornados["userId"]."<br><br>";
        echo '<a href="index.php">Voltar</a>';
    }

    curl_close($curl);

    ?>

  

    

    
$response