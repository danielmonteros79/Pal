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
	if ($fila[1] == 1){
		$consulta2=consulta(TABLA, 'SELECT','id_grupo', '=', 1, '','');
		$resultado2=mysql_query($consulta2,$conex);
		if (mysql_num_rows($resultado2) > 1){
			$borrar=1;
		}
		else{
			$borrar=0;
		}
		mysql_free_result($resultado2);
	}
	else{
		$borrar=1;
	}
	
	if ($borrar == 1){
		echo "<tr><td class=normal>&nbsp;¿Seguro que deseas eliminar al usuario \" $fila[3] \" perteneciente a $fila[2] ?</td></tr><tr><td align='right'><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_CANCELAR ."' border=0></a><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."b2&idu=$idu'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></td></tr>";
	}
	else{
		echo "<tr><td class=normal>&nbsp;No se puede eliminar el usuario \" $fila[3] \" porque es el único Administrador que existe</td></tr><tr><td align='right'><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr>";
	}


	?>
</table></td></tr></table>
