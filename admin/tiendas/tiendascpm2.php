<?
include ("includes/configure.php");
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<?
//Primero recojo los valores
	$a=$HTTP_POST_VARS;
	$i=0;
	$z=0;

		foreach($a as $k => $v) {
			$array_nombres[$i]=$k;
			$array_valores[$i]=trim($v);
			//echo $array_nombres[$i] . " --> " . $array_valores[$i] . "<br>";
			if ($array_nombres[$i] == 'archivo'){
				$archivo=$array_valores[$i];
			}
			if ($array_nombres[$i] == 'enlace'){
				$enlace="" . $array_valores[$i];
			}
			if ($array_nombres[$i] != 'enlace' && $array_nombres[$i] != 'archivo'){
				$i++;
			}
		}
		$f1=fopen("../includes/pago/" . $archivo,"r");
		$t=0;
		while (!feof($f1)) {
			$array_datos[] = fgets($f1, 1024);
			//echo $array_datos[$t] . "<br>";
			if ($t==0 || $t==1){
				$fila .=$array_datos[$t];
			}
			$t++;
		}
		fclose($f1);
		//echo "--------------------<br>" . $fila;
		
		
		$f1=fopen("../includes/pago/" . $archivo,"w");
		$campos_mp = "define (\"CAMPOS_MP\",\"";
		$valores_mp = "define (\"VALORES_MP\",\"";
		for ($j=0;$j < $i;$j++){			
			$campos_mp .= $array_nombres[$j] . ";";
			$valores_mp .= $array_valores[$j] . ";"; 
		}
		$campos_mp = substr($campos_mp,0,strlen($campos_mp) -1);
		$valores_mp = substr($valores_mp,0,strlen($valores_mp) -1);
		$campos_mp .= "\");" . "\r\n";
		$valores_mp .= "\");" . "\r\n";
		//aHORA MEto el enlace

		$enlace="define (\"ENLACE\",\"" . $enlace . "\");" . "\r\n";
		$fila .= $campos_mp . $valores_mp . $enlace;
		$fila .= "?>";
		fwrite($f1,$fila);
		fclose($f1);
		echo "<tr><td class=normal><br> Se ha modificado la configuración del modulo de pago</td></tr>";
		echo "<tr><td height=10></td></tr><tr><td align=center><a href='?pag=" . DIRECTORIO ."/tiendasc' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr>";

?>
</table>