<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	$oculto=$_POST['oculto'];
	if (!isset($oculto)){
		$oculto=1;
	}
?>

<table border=0 cellspacing=0 cellpadding=0><tr><td height='10px'></td></tr></table><table border=0 cellspacing=1 cellpadding=0 bgcolor='#ffffff'><tr><td><table border=0 cellspacing=5 cellpadding=2><tr><td></td></tr>
<?
$idu=$_GET['idu'];
	$consulta=consulta(TABLA_grupos, 'SELECT', 'id', '=', $idu, '', '');
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	
	$consulta2 = consulta('gestores', 'SELECT', 'id_grupo', '=', $idu,'','');
	$resultado2=mysql_query($consulta2,$conex);
	$num_filas=mysql_num_rows($resultado2);
if ($idu == 1){
	echo "<tr><td class='normal'>ESTA CATEGORIA NO SE PUEDE ELIMINAR</td></tr><tr><td align=right><a href='?pag=" . DIRECTORIO . "/" . PREFIJO_grupos ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr>";
}
else{
	echo "<tr><td class=normal>&nbsp;¿Seguro que deseas eliminar el grupo \" $fila[1] \" ?  Este grupo contiene " . $num_filas . " usuarios, que también se eliminaran.<tr><td align='right'><a href='?pag=" . DIRECTORIO . "/" . PREFIJO_grupos ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_CANCELAR ."' border=0></a><a href='?pag=" . DIRECTORIO . "/" . PREFIJO_grupos ."b2&idu=$idu'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></td></tr>";
}


	?>
</table></td></tr></table>
