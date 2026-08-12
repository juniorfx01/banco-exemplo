<?php
  echo "Sistema de bnaco de dados";
  $hostname = "localhost"; //rota do servidor
  $username = "root"; // nome do usuario
  $password = "";
  $dbname = "exemplos"; // nome do banco de dados

  $conexao = mysqli_connect($hostname,$username,$password,$dbname
);
if(!$conexao) {
    die("erro na conexão como banco de dados");
}
echo "<br>sucesso";

$sql = "SELECT * FROM usuarios";

$resultado = mysqli_query($conexao,$sql);

foreach($resultado as $usuario){
    echo $usuario['nome'] . "<br>";
} 

?>