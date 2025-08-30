<?php
include "conexao.php";
$nome = $_POST["nome"];
$idade= $_POST["idade"];
$sexo = $_POST["sexo"];
$data_nascimento = $_POST["data_nascimento"];
$cpf = $_POST["cpf"];
$telefone = $_POST["telefone"];
$endereco = $_POST["endereco"];
$sintomas = $_POST["sintomas"];
$alergias = $_POST["alergias"];
$inicio_sintomas = $_POST["inicio_sintomas"];
$doencas_preexistentes = $_POST["doencas_preexistentes"];
$uso_medicamentos = $_POST["uso_de_medicamentos"];
$pressao = $_POST["pressao"];
$temperatura = $_POST["temperatura"];
$frequencia_cardiaca = $_POST["frequencia_cardiaca"];
$saturacao = $_POST["saturacao"];
$observacoes = $_POST["observacoes"];

$sql = "INSERT INTO paciente(nome, idade, sexo, data_nascimento, cpf, telefone, endereco, sintomas, alergias, inicio_sintomas, doencas_preexistentes, uso_medicamentos, pressao, temperatura, frequencia_cardiaca, saturacao, observacoes)VALUES('$nome', '$idade', '$sexo', '$data_nascimento', '$cpf', '$telefone', '$endereco', '$sintomas', '$alergias', '$inicio_sintomas', '$doencas_preexistentes', '$uso_medicamentos', '$pressao', '$temperatura', '$frequencia_cardiaca', '$saturacao', '$observacoes' )";

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>paciente cadastrado</title>
</head>
<body>
    <div class="container">
     <?php 
      if($coon ->query($sql) == TRUE){
echo "<h2> paciente cadastrado com sucesso </h2>";
echo "<div> class = 'paciente'><div>";
echo "<b>Nome: </b> $nome<br>";
echo "<b>idade: </b> $idade<br>";
echo "<b>sexo: </b> $sexo<br>";
echo "<b>data_de_nascimento: </b> $data_nascimento<br>";
echo "<b>cpf: </b> $cpf<br>";
echo "<b>telefone: </b> $telefone<br>";
echo "<b>endereco: </b> $endereco<br>";
echo "<b>sintomas: </b> $sintomas<br>";
echo "<b>alergias: </b> $alergias<br>";
echo "<b>inicio_dos_sintomas: </b> $inicio_sintomas<br>";
echo "<b>doencas_preexistentes: </b> $doencas_preexistentes<br>";
echo "<b>uso_de_medicamentos: </b> $uso_medicamentos<br>";
echo "<b>pressao: </b> $pressao<br>";
echo "<b>temperatura: </b> $temperatura<br>";
echo "<b>frequencia_cardiaca: </b> $frequencia_cardiaca<br>";
echo "<b>saturacao: </b> $saturacao<br>";
echo "<b>observacoes: </b> $observacoes<br>";


      }else{
echo "<p> erro ao cadastrar o paciente".$coon->error . "</p>";
      }
      $coon->close();
     ?>
    </div>
</body>
</html>