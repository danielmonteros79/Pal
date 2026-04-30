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
			$top=$i;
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
				for ($t=0;$t<$z;$t++){
					$subidas=subirarchivo3($imagenes_nombre[$t], $imagenes_nombre2[$t], $imagenes_tamano[$t]);
					$cadena_subidos .= $subidas; //recojo en una cadena el resultado que devuelve la funcion, (el nombre de la imagen si se ha subido bien, o 1 si se ha subido mal)
				}

		$fila="<?" . "\r\n";
			/*if (substr($cadena_subidos,0,2) == "1 " || $cadena_subidos == ''){
				$fila .= "define (\"CABECERA_IMAGEN\",\"cabecera.gif\");" . "\r\n";
			}
			else{
				$fila .= "define (\"CABECERA_IMAGEN\",\"". $cadena_subidos . "\");" . "\r\n";
			}
			*/
		for ($j=0;$j < $top;$j++){			
			$fila .= "define (\"" . $array_nombres[$j] . "\",\"". $array_valores[$j] . "\");" . "\r\n";
		}
		$fila .= "?>";
		
		$archivo_configuracion="configure_" . $array_valores[$top] . ".php";
		
		
		$ruta_configuracion="../includes/" . $archivo_configuracion;

		$f1=fopen($ruta_configuracion,"w");
		fwrite($f1,$fila);
		fclose($f1);

		echo "<tr><td class=normal>Se ha modificado la configuracion del apartado</td></tr>";
		echo "<tr><td height=10></td></tr><tr><td align=center><a href='?pag=" . DIRECTORIO ."/" . PREFIJO_web . "' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr>";

?>
</table>