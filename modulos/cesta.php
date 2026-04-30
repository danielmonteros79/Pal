<?
$consulta="SELECT * from cesta where sesion = '" . $_SESSION['valor2'] . "'";
$resultado=mysql_query($consulta,$conex);
$numfilas=mysql_num_rows($resultado);
echo "<table border=0 cellspacing=0 cellapdding=0 bgcolor='#" . COLOR_MODULO_CESTA . "'><tr><td class='titulo' bgcolor='#" . COLOR_CABECERA_MODULO_CESTA . "'>Cesta de la compra&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href='?pag=carro' class='normal'> >> </a></td></tr>";
if ($numfilas > 0){
	$mensaje = "Tienes " . $numfilas . " productos.";
}
else{
	$mensaje="Tu cesta de la compra está vacia.";
}
mysql_free_result($resultado);
echo "<tr><td class='normal'>" . $mensaje . "</td></tr>";
echo "</table>";
?>