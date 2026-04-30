<?
include ("includes/configure.php");
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<?
$tipo=$_GET['tipo'];
if (!isset($tipo)){
	$tipo=1;
}
echo "<form name=formu1 method=get action='" . $HTTP_SERVER_VARS['SCRIPT_NAME'] ."'>";
echo "<tr><td class='normal'>Formato de pagina web: </td><td><select name=tipo onChange='document.formu1.submit()'><option class='normal' value=1";
	if ($tipo == 1){
		echo " selected";
	}
echo ">Personalizar el existente</option><option value=2 class='normal'";
	if ($tipo == 2){
		echo " selected";
	}
echo ">Templates predeterminados</option></select>";
echo "<input type='hidden' name='pag' value='configuracion/webs'></td></tr></form>";


?>
<form name=formu enctype="multipart/form-data" method=post action='?pag=configuracion/websm2'>
<?
if ($tipo == 1){
	//Recojo los valores actuales del archivo global.php
	$f1=fopen("../includes/global.php","r");
	$i=0;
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
			$titulo=str_replace("_"," de ",$valores[0]);
			$lon=strlen($titulo);
			$fin=$lon -2;
			$titulo=substr($titulo,1,$fin);
			$titulo=formateanombre($titulo,'');
			
			$valores[1]=substr($valores[1],1,strlen($valores[1]) - 2);
			if ($valores[0] == '"CABECERA_IMAGEN"'){
				$ruta= DIR_IMAGENES2 . "/" . $valores[1];
				list($width, $height) = getimagesize($ruta);
				if ($width < 200){
					$ancho = $width;
				}
				else{
					$ancho = 200;
				}
				echo "<tr><td class=normal>" . $titulo ."</td><td class=normal><input type=file name=" . $valores[0] . " class='normal'>&nbsp;Archivo actual:&nbsp;<a href='#' onClick='abrir(\"../images/" . $valores[1] . "\",760,105)'><img src='../images/" . $valores[1] . "' border=0 width=$ancho></a></td></tr>";	
			}
			else{
				if ($valores[0] == '"COLOCACION_MENU"'){
					echo "<tr><td class=normal>" . $titulo ."</td><td class=normal><select name=" . $valores[0] . " class='normal'><option value=horizontal";
					if ($valores[1] == 'horizontal'){
						echo " selected";
					}
					echo ">Horizontal</option><option value=vertical";	
					if ($valores[1] == 'vertical'){
						echo " selected";
					}
					echo ">Vertical</option></select></td></tr>";
				}
				else{
					if ($valores[0] == '"ANCHO_MENU"'){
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
}
else{
	$consulta="SELECT * from templates";
	$resultado=mysql_query($consulta,$conex);
	$salto=0;
	while ($fila=mysql_fetch_row($resultado)){
		if ($salto == 0){
			echo "<tr>";
		}
		
		echo "<td><input type=radio name=template value=" . $fila[0] ."><a href='#' onClick='abrir2(\"foto.php?foto=$fila[3]\")'><img src='../templates/" . $fila[3] . "' border=0 width=100></td>";
		$salto ++;
		
		if ($salto > 1){
			$salto=0;
			echo "</tr>";
		}
	
	}

}
?>
<tr><td height=10></td></tr>
<tr><td class='normal'><a href='?pag=configuracion/websim' class='normal'>Modificar la página de inicio</a></td></tr>
<tr><td height=10></td></tr>
<tr><td colspan=2 align=center><a href='?pag=configuracion/configuracion'><img src='imagenes/cancelar.gif' border=0></a>&nbsp;<a href='#' onClick='document.formu.submit()'><img src='imagenes/aceptar.gif' border=0></a></form></td></tr>
<?
echo "<tr><td height=10></td></tr><tr><td class='normal' align=center bgcolor='#99BDD9'>APARTADOS</td></tr><tr><td height=10></td></tr>";

$consulta=consulta('apartados','SELECT','','','','nombre','ASC');
$resultado=mysql_query($consulta,$conex);
while ($fila=mysql_fetch_row($resultado)){
	echo "<tr><td class='normal'><img src='" . DIR_IMAGENES . "/" . IMAGEN_BOTON . "' border=0>&nbsp;<a class=normal href='?pag=" . DIRECTORIO . "/websam&idu=".$fila[0] . "'>"  . $fila[1] . "</a></td></tr>";
}
mysql_free_result($resultado);
?>

</form></table>
