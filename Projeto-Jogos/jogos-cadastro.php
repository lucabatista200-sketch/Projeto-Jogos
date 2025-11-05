<?php

   $arquivo_json = "jogos.json";

 $nome = $_POST['nome'];
 $lancamento = $_POST['ano de lançamento'];
 $genero = $_POST['gênero'];
 $horas = $_POST['quantidade de horas'];
 $desenvolvedor = $_POST['desenvolvedor'];

 if(file_exists($arquivo_json)){
 $json = file_get_contents($arquivo_json);
 $jogo = json_decode($json, true);

 if($jogos === null || !is_array($jogos)){
    $jogos = [];
 }
 }else{
    $jogos = [];
 }

 $novo_id = count($jogos) + 1;
 $novo_jogo = [
    "id" => $novo_id,
    "nome" => $nome,
    "ano de lançamento" => $lancamento,
    "gênero" => $telefone,
    "quantidade de horas" => $horas,
    "desenvolvedor" => $desenvolvedor,
 ];

 $jogos[] = $novo_jogo;

 $novo_jogo = json_encode($jogos, JSON_UNESCAPED_UNICODE,
 JSON_PRETTY_PRINT);

 if(file_put_contents($arquivo_json, $novo_jogo)){
    echo "<p>Jogo $nome cadastrado com sucesso.</p>";
    echo "<p><a href='jogos-lista.php'>Listar Jogos</p>";
 }else{
    echo "<h2>Erro ao enviar o formulário.</h2>";
    echo "<p><a href='jogos-lista.php'>Listar Jogos</p>";

 }
