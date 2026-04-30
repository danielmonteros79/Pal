<?
include ("includes/configure.php");
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<?
//Primero recojo los valores
	$a=$HTTP_POST_VARS;
	$f=$HTTP_POST_FILES;
	$i=0;
	$z=0;

		foreach($a as $k => $v) {
			$array_nombres[$i]=$k;
			$array_valores[$i]=trim(escapeshellcmd($v));
			//echo $array_nombres[$i] . " --> " . $array_valores[$i] . "<br>";
			if($array_nombres[$i] == 'template'){
				$template=$array_valores[$i];
			}
			$i++;
		}
		//recojo los valores de los archivos

		foreach ($f as $k => $v){
			$imagenes_nombre[$z]=$f[$k]['tmp_name'];
			$imagenes_nombre2[$z]=$f[$k]['name'];
			$imagenes_tamano[$z]=$f[$k]['size'];
			$imagenes_tipo[$z]=$f[$k]['type'];
			$z++;
		}

if (!isset($template)){
				for ($t=0;$t<$z;$t++){
					$subidas=subirarchivo4($imagenes_nombre[$t], $imagenes_nombre2[$t], $imagenes_tamano[$t]);
					$cadena_subidos .= $subidas; //recojo en una cadena el resultado que devuelve la funcion, (el nombre de la imagen si se ha subido bien, o 1 si se ha subido mal)
				}
		$f1=fopen("../includes/global.php","r");
		$t=0;
		while(!feof($f1)){
			$tmp=fgets($f1,4000);
			if ($t == 1){
				$cabecera_actual=$tmp;
			}
			$t++;
		}
		fclose($f1);

		$f1=fopen("../includes/global.php","w");
		$fila="<?" . "\r\n";
			if (substr($cadena_subidos,0,2) == "1 " || $cadena_subidos == ''){
				$fila .= $cabecera_actual . "\r\n";
			}
			else{
				$fila .= "define (\"CABECERA_IMAGEN\",\"". $cadena_subidos . "\");" . "\r\n";
			}
		for ($j=0;$j < $i;$j++){			
			$fila .= "define (\"" . $array_nombres[$j] . "\",\"". $array_valores[$j] . "\");" . "\r\n";
		}
		$fila .= "?>";
		fwrite($f1,$fila);
		fclose($f1);
}
else{
	$consulta="SELECT * from templates where id=" . $template;
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	$cabecera=$fila[1];
	$archivo=$fila[2];
	$imagen=$fila[3];
	$estilo=$fila[4];
	//echo $cabecera . " " . $archivo . " " . $imagen . " " .$estilo . " ";
	mysql_free_result($resultado);
	$f1=fopen("../templates/" . $archivo,"r");
	while(!feof($f1)){
			$tmp=fgets($f1,4000);
			$filat .= $tmp;
		}
		fclose($f1);
	$f1=fopen("../includes/global.php","w");
	fwrite($f1,$filat);
	fclose($f1);
	copy("../templates/" . $cabecera , "../images/" . $cabecera);
	copy("../templates/" . $estilo, "../estilos/estilo.css");
}
		echo "<tr><td class=normal>Se ha modificado la configuracion de la pagina web</td></tr>";
		echo "<tr><td height=10></td></tr><tr><td align=center><a href='?pag=" . DIRECTORIO ."/" . PREFIJO_web . "' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr>";

?>
</table>