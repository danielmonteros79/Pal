<?
include("includes/configure.php");
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<form name=formu enctype="multipart/form-data" method=post action='?pag=configuracion/websim2'>
<?
$campos=split(";",CAMPOS_index);
$names=split(";",NAMES_index);
$types=split(";",TYPES_index);
$validaciones=split(";",VALIDACIONES_index);
//Abro el fichero si existe
$ruta="../includes/inicio.php";
if (is_file($ruta)){
	$f1=fopen($ruta,"r");
	while (!feof($f1)) {
		$texto_inicio .= fgets($f1, 1024);
	}
fclose($f1);
$valor="'" . $texto_inicio . "'";
}
else{
	$valor="''";
}

for ($i=0;$i < count($campos);$i++){

		if ($salto == 0){
			echo "<tr>";
		}
		if ($salto < 2){
			echo "<td class='listador' valign=top>";
			if ($validaciones[$i] != 0){
				echo "*&nbsp;";
			}

			echo $campos[$i] . "</td><td class='listador' valign=top>";
			$caja=dibuja($names[$i],$types[$i],$valor);
			echo "$caja";
			echo "</td>";
			$salto++;
		}
		if ($salto > 1){
			echo "</tr>";
			$salto=0;
		}
}
echo "<tr><td colspan=4 height='10px'></td></tr><tr><td colspan=4 align='right'><a href='?pag=" . DIRECTORIO . "/" . PREFIJO_web ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_CANCELAR ."' border=0></a><a href='#' onClick='document.formu.submit()'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></form></td></tr>";
	?>
	</table>