<html>
<head>
<link href="estilos/estilo.css" rel="stylesheet" type="text/css">
</head>
<body>
<?
$scripts = array("<script","</script");
$sin_scripts = array("(script","(/script");

include("includes/conex.php");
$idu=$_GET['idu'];
$consulta="SELECT * from foro where id = $idu";
$resultado=mysql_query($consulta,$conex);
$fila=mysql_fetch_row($resultado);
$mensaje=$fila[3];
$texto = str_replace($scripts, $sin_scripts, $mensaje);

//Saco la tabla con los datos
echo "<table border=0 cellspacing=0 cellpadding=0 width='90%'><tr><td class='normal'><b>" . $fila[2] . "</b></td></tr>";
echo "<tr><td height=10></td></tr>";
echo "<tr><td class='normal'><b>Autor:</b> " . $fila[1] . "</td></tr>";
echo "<tr><td class='normal'><b>Fecha:</b> " . $fila[4] . "</td></tr>";
echo "<tr><td class='normal'><b>Mensaje:</b> " . $texto . "</td></tr>";
echo "</table>";

mysql_free_result($resultado);
?>
</body>
</html>