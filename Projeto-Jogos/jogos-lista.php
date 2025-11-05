<?php

   $arquivo_json = "jogos.json";

   $jogos = json_decode(file_get_contents($arquivo_json), true);

   echo "<h1>Lista de Jogos</h1>";
   
   echo "<a href='jogos-cadastro-form.php'>Cadastrar Jogo</a>";
?>
   <h2>Lista de Jogos</h2>
   <ul>
      <?php foreach ($jogos as $jogos): ?>
         <li>
            Nome: <?= $jogo['nome'] ?> <br>
            Ano de Lançamento: <?= $jogo['ano de lançamento'] ?> <br>
            Gênero: <?= $jogo['gênero'] ?> <br>
            Quantidade de Horas: <?= $jogo['quantidade de horas'] ?> <br>
            Desenvolvedor: <?= $jogo['desenvolvedor'] ?> <br>
         </li>
      <?php endforeach; ?>
   </ul>