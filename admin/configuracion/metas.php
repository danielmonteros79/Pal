<?
include ("includes/configure.php");
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<?
//Primera parte: APARTADOS
echo "<tr><td class='normal' align=center bgcolor='#99BDD9'>APARTADOS</td></tr>";
//Saco los apartados existentes
$consulta="SELECT * from apartados";
$resultado=mysql_query($consulta,$conex);
while ($fila=mysql_fetch_row($resultado)){
	echo "<tr><td class='normal'><img src='" . DIR_IMAGENES . "/" . IMAGEN_BOTON . "' border=0>&nbsp;<a class=normal href='?pag=" . DIRECTORIO . "/metasm2&idu=apartados_" . $fila[0] . "'>"  . $fila[1] . "</a></td></tr>";
}
mysql_free_result($resultado);
echo "<tr><td height=10></td></tr>";

//Segunda parte: CATEGORIAS
echo "<tr><td class='normal' align='center' bgcolor='#99BDD9'>CATEGORIAS</td></tr>";
$consulta="SELECT * FROM categorias";
$resultado=mysql_query($consulta,$conex);
while ($fila=mysql_fetch_row($resultado)){
	echo "<tr><td class='normal'><img src='" . DIR_IMAGENES . "/" . IMAGEN_BOTON . "' border=0>&nbsp;<a class=normal href='?pag=" . DIRECTORIO . "/metasm2&idu=categorias_" . $fila[0] . "'>"  . $fila[2] . "</a></td></tr>";
}
mysql_free_result($resultado);
echo "<tr><td height=10></td></tr>";

//Tercera parte: PRODUCTOS
echo "<tr><td class='normal' align='center' bgcolor='#99BDD9'>PRODUCTOS</td></tr>";
$consulta="SELECT * FROM productos";
$resultado=mysql_query($consulta,$conex);
while ($fila=mysql_fetch_row($resultado)){
	echo "<tr><td class='normal'><img src='" . DIR_IMAGENES . "/" . IMAGEN_BOTON . "' border=0>&nbsp;<a class=normal href='?pag=" . DIRECTORIO . "/metasm2&idu=productos_" . $fila[0] . "'>"  . $fila[2] . "</a></td></tr>";
}
mysql_free_result($resultado);
echo "<tr><td height=10></td></tr>";
echo "</table>";
?>