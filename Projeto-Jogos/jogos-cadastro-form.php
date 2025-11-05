<?php

   $arquivo = "jogos.json";
   echo "<h2>Cadastro de Jogos</h2>";
?>
<form action="jogos-cadastro.php" method="post">
   <label>Nome:</label>
   <input type="text" name="nome" ><br>
   <label>Ano de Lançamento:</label>
   <input type="text" name="ano de lançamento" ><br>
   <label>Gênero:</label>
   <input type="text" name="gênero" ><br>
   <label>Quantidade de Horas:</label>
   <input type="text" name="quantidade de horas" ><br>
   <label>Desenvolvedor:</label>
   <input type="text" name="desenvolvedor" ><br>
   
   <input type="submit" value="Cadastrar";>
</form>