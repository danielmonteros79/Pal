<?
include("conex.php");
$consulta="UPDATE pedidos set pagado=0 where sesion = '" . $_SESSION['valor2'] . "'";
$resultado=mysql_query($consulta,$conex);
?>