<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	$oculto=$_POST['oculto'];
	if (!isset($oculto)){
		$oculto=1;
	}
?>

<table border=0 cellspacing=0 cellpadding=0><tr><td height='10px'></td></tr></table><table border=0 cellspacing=1 cellpadding=0 bgcolor='#ffffff'><tr><td><table border=0 cellspacing=5 cellpadding=2>
<?
$idu=$_GET['idu'];
$consulta=consulta(TABLA, 'SELECT', 'id', '=', $idu, '', '');
$resultado=mysql_query($consulta,$conex);
if (mysql_num_rows($resultado) > 0){
	while ($fila=mysql_fetch_row($resultado)){
		$ruta= "../images/" . $fila[4];
		if (file_exists($ruta)){
			if ($ruta != "../images/"){
				unlink($ruta);
			}
		}
	/*	$ruta= "../images/" . $fila[5];
		if (file_exists($ruta)){
			if ($ruta != "../images/"){
				unlink($ruta);
			}
		}
		*/
	}
}
mysql_free_result($resultado);
$consulta=consulta('imagenes','SELECT','id_productos','=',$idu,'','');
$resultado=mysql_query($consulta,$conex);
if (mysql_num_rows($resultado) > 0){
	while ($fila=mysql_fetch_row($resultado)){
		$ruta= "../images/" . $fila[3];
		if (file_exists($ruta)){
			if ($ruta != "../images/"){
				unlink($ruta);
			}
		}
	}
}
	mysql_free_result($resultado);
	$consulta=consulta(TABLA, 'DELETE', 'id', '=', $idu, '', '');
	if	($resultado=mysql_query($consulta,$conex)){
		$mensaje= " Se ha borrado correctamente.";
	}
	else{
		$mensaje= " Se ha producido un error, vuelvelo a intentar.";
		$error=1;
	}
	echo "<tr><td height='5'></td></tr><tr><td class='normal'>&nbsp;$mensaje</td></tr><tr><td height='5'></td></tr>";
				if ($error==1){
					echo "<tr><td align=right><a href='?pag=" . DIRECTORIO ."/" . PREFIJO ."b&idu=$idu' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ATRAS ."' border=0></a></td></tr>";
				}
				else{
				echo "<tr><td align=right><a href='?pag=" . DIRECTORIO ."/" . PREFIJO . "' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr>";
				}
				echo "</table></td></tr></table>";

	?>