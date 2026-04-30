<? 
	include ('includes/configure.php'); //Meto el archivo de configuracion
	$oculto=$_POST['oculto'];
	if (!isset($oculto)){
		$oculto=1;
	}
?>

<table border=0 cellspacing=0 cellpadding=0><tr><td height='10px'></td></tr></table><table border=0 cellspacing=1 cellpadding=0><tr><td><table border=0 cellspacing=5 cellpadding=2><tr><td></td></tr>
<?
$idu=$_GET['idu'];
	$consulta=consulta(TABLA, 'SELECT', 'id', '=', $idu, '', '');
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	
	/*$consulta2 = consulta('productos', 'SELECT', 'id_categoria', '=', $idu,'','');
	$resultado2=mysql_query($consulta2,$conex);
	$num_filas=mysql_num_rows($resultado2);
	*/

	echo "<tr><td class=normal>&nbsp;¿Seguro que deseas eliminar el producto \" $fila[2] \" cuya referencia es \" $fila[3] \" ?.</td></tr><tr><td align='right'><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_CANCELAR ."' border=0></a><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."b2&idu=$idu'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></td></tr>";


	?>
</table></td></tr></table>
