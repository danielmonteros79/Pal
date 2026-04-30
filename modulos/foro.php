<?
$consulta="SELECT * from foro where identificador = 0";
$resultado=mysql_query($consulta,$conex);
$n_temas=mysql_num_rows($resultado);
if ($n_temas > 0){
	$mensaje1="Hay " . $n_temas . " temas abiertos.";
}
else{
	$mensaje1="No hay ningún tema abierto";
}
mysql_free_result($resultado);

$fechaforo=date("Y-m-d");

$consulta="SELECT * from foro where fecha LIKE '$fechaforo%'";
$resultado=mysql_query($consulta,$conex);
$n_hoy=mysql_num_rows($resultado);
if ($n_hoy > 0){
	$mensaje2= $n_hoy . " mensajes nuevos hoy";
}
else{
	$mensaje2= "No hay mensajes nuevos hoy";
}
mysql_free_result($resultado);

echo "<table border=0 cellspacing=0 cellpadding=0 bgcolor='#" . COLOR_MODULO_FORO ."'><tr><td class=titulo bgcolor='#" . COLOR_CABECERA_MODULO_FORO ."'>Foro&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href='?pag=foro' class='normal'> >> </a></td></tr>";
echo "<tr><td class='normal'>" . $mensaje1 . "</td></tr>";
echo "<tr><td class='normal'>" . $mensaje2 . "</td></tr>";
echo "</table>";
?>

