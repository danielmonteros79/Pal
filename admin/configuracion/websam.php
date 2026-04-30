<?
include ("includes/configure.php");
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<form name=formu enctype="multipart/form-data" method=post action='?pag=configuracion/websam2'>
<?
$idu=$_GET['idu'];
//$oculto=$_GET['oculto'];
$consulta=consulta('apartados','SELECT','id','=',$idu,'','');
$resultado=mysql_query($consulta,$conex);
$fila=mysql_fetch_row($resultado);
$archivo_configuracion="configure_" . $fila[0] . ".php";
	if (file_exists("../includes/" . $archivo_configuracion)){
		$ruta_configuracion="../includes/" . $archivo_configuracion;
	}
	else{
		$ruta_configuracion="../includes/configure_general.php";
	}

$f1=fopen($ruta_configuracion,"r");

	while (!feof($f1)) {
		$array_datos[] = fgets($f1, 1024);
	}
fclose($f1);
for ($i=0;$i < count($array_datos);$i++){
	$lon=strlen($array_datos[$i]);
	$fin=$lon - 12;
	if ($fin > 0){
		$array_datos2[$i]=substr($array_datos[$i],8,$fin);
		$valores=split(",",$array_datos2[$i]);
		$titulo=str_replace("_"," ",$valores[0]);
		$lon=strlen($titulo);
		$fin=$lon -2;
		$titulo=substr($titulo,1,$fin);
		$titulo=formateanombre($titulo,'');
		
		$valores[1]=substr($valores[1],1,strlen($valores[1]) - 2);
		if ($valores[0] == '"MOSTRAR_PRODUCTOS"' || $valores[0] == '"MOSTRAR_DESCARGAS"' || $valores[0] == '"MOSTRAR_IMAGENES_CATEGORIAS"' || $valores[0] == '"MOSTRAR_FECHA"'){
			echo "<tr><td class='normal'>" . $titulo . "</td><td class='normal'><select name=" . $valores[0] . " class='normal'><option value=si";
				if ($valores[1] == 'si'){
					echo " selected";
				}
				echo ">Si</option><option value=no";	
				if ($valores[1] == 'no'){
					echo " selected";
				}
				echo ">No</option></select></td></tr>";
		}
		else{
			if ($valores[0] == '"POSICION_PRODUCTOS"' || $valores[0] == '"POSICION_DESCARGAS"'){
				//echo "<form name=formix method=get action='" . $HTTP_SERVER_VARS['SCRIPT_NAME'] ."'>";
				/*echo "<input type=text name=oculto value='" . $valores[1] . "'>";
				if ($oculto == ""){
					$oculto=$valores[1];
				}
				onChange='document.formix.oculto.value=document.formu." . $valores[0] . ".selected;document.formix.submit()'*/
				echo "<tr><td class=normal>" . $titulo ."</td><td class=normal><select name=" . $valores[0] . " class='normal'><option value=izquierda";	
				if ($valores[1] == 'izquierda'){
					echo " selected";
				}
				echo ">Izquierda</option><option value=derecha";	
				if ($valores[1] == 'derecha'){
					echo " selected";
				}
				echo ">Derecha</option>";
				if ($valores[0] == '"POSICION_PRODUCTOS"'){
					echo "<option value=abajo";
					if ($valores[1] == 'abajo'){
						echo " selected";
					}
					echo ">Abajo</option>";
				}
				echo "</select></td></tr>";
			}
			else{
				if ($valores[0] == '"ANCHO_MODULOS"'){
					echo "<tr><td class=normal>" . $titulo ."</td><td class=normal><input size=3 maxlength=3 type=text name=" . $valores[0] . " value='" . $valores[1] . "' class='normal'>%</td></tr>";
				}
				else{
					$campo=substr($valores[0],1,strlen($valores[0]) - 2);
					echo "<tr><td class=normal>" . $titulo  ."</td><td class=normal><input type=text name=" . $valores[0] . " value='#" . $valores[1] . "' class='normal' readonly>&nbsp;<a href='#' onClick='abrir(\"coloreo.php?campo=$campo\",600,600)'>Color</a></td></tr>";
				}
			}
		}
		
	}
}
echo "<input type=hidden name=idu value=".$idu . ">";
?>
<tr><td height=10></td></tr>
<tr><td colspan=2 align=center><a href='?pag=configuracion/webs'><img src='imagenes/cancelar.gif' border=0></a>&nbsp;<a href='#' onClick='document.formu.submit()'><img src='imagenes/aceptar.gif' border=0></a></form></td></tr>
</form></table>