<?
include ("includes/configure.php");
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<?
//Primero recojo los valores
	$a=$HTTP_POST_VARS;
	//$f=$HTTP_POST_FILES;
	$i=0;
	$z=0;

		foreach($a as $k => $v) {
			$array_nombres[$i]=$k;
			$array_valores[$i]=trim(escapeshellcmd($v));
			//echo $array_nombres[$i] . " --> " . $array_valores[$i] . "<br>";
			$i++;
		}
	$f1=fopen("../includes/foro.php","w");
	$fila="<?" . "\r\n";
	for ($j=0;$j < $i;$j++){			
		$fila .= "define (\"" . $array_nombres[$j] . "\",\"". $array_valores[$j] . "\");" . "\r\n";
	}
	$fila .= "?>";
	fwrite($f1,$fila);
	fclose($f1);
	
	echo "<tr><td class=normal>Se ha modificado la configuracion del foro</td></tr>";
	echo "<tr><td height=10></td></tr><tr><td align=center><a href='?pag=" . DIRECTORIO ."/" . PREFIJO_foro . "' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr>";

?>
</table>