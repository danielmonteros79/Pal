<?
$idu=$_GET['idu'];

$consulta_previa="SELECT * from categorias where id = " . $idu;
$resultado_previa=mysql_query($consulta_previa,$conex);
$fila_previa=mysql_fetch_row($resultado_previa);
//Introduzco el fichero de configuración correspondiente

$archivo_configuracion="configure_" . $fila_previa[1] . ".php";
	if (file_exists("includes/" . $archivo_configuracion)){
		$ruta_configuracion="includes/" . $archivo_configuracion;
	}
	else{
		$ruta_configuracion="includes/configure_general.php";
	}
include ($ruta_configuracion);
		/*********************************
		* Genero mi documento xml y lo
		* parseo y luego lo elimino
		*********************************/
		$documento= genera_XML($idu,'categorias','categorias.php');		
		//echo $documento;
		parsear_XML($documento);
		eliminar_XML($documento);

		/****************************************
		* Recojo los datos guardados en los
		* arrays (variables[] ->nombres etiquetas
		*		  valores[] -> valores etiquetas
		****************************************/
		$numero = count($valores);
		//echo $numero;
		for ($i=0;$i<$numero;$i++){
			//echo $variables[$i] . "--->" . $valores[$i] . "<br>";
			if ($variables[$i] == "idu"){
				$idu=$valores[$i];
			}
			if ($variables[$i] == "nombre"){
				$titulo=$valores[$i];
			}
			if ($variables[$i] == "imagen"){
				$imagen=$valores[$i];
			}
			if ($variables[$i] == "fecha"){
				$fecha=$valores[$i];
			}
			if ($variables[$i] == "texto"){
				$texto .= traduce($valores[$i]);
			}
		}

		//Maquetación
		$maqueto="";
		$productos="";
		$descargas="";
		$imagenes="";
		$fechas="";
		$id_x_navegacion=$idu;
	
?>
<table border=0 cellspacing=5 cellpadding=0 width=100%><tr><td height=10></td></tr>

<?
echo "<tr><td>";
if (isset($_SESSION['valor2']) && $comprar == 'Activado'){
	include ("modulos/cesta.php");
}
echo "</td><td align=right>";

if ($forear == 'Activado'){
	include ("modulos/foro.php");
}
echo "</td></tr>";
echo "<tr><td colspan=2>";
include ("includes/navegacion.php");
echo "</td></tr>";
echo "<tr><td height=10></td></tr>";

//Recojo la información de la página de configuración

include ("modulos/productos.php");
include ("modulos/descargas.php");


if (MOSTRAR_IMAGENES_CATEGORIAS == 'si'){
	if ($imagen != ''){
		$ruta= DIR_IMAGENES . "/" . $imagen;
		list($width, $height) = getimagesize($ruta);
		if ($width < 200){
			$ancho = $width;
		}
		else{
			$ancho = 200;
		}
		$imagenes .= "<img src='" . DIR_IMAGENES . "/" . $imagen . "' border=0 width=" . $ancho . " hspace=5 align=left>";
	}
}

if (MOSTRAR_FECHA == 'si'){
	$fechas=formateafecha($fecha);
}

$maqueto .= "<tr>";
$colspan="colspan=2";
if ((POSICION_PRODUCTOS == 'arriba' && MOSTRAR_PRODUCTOS == 'si') || (POSICION_DESCARGAS == 'arriba' && MOSTRAR_DESCARGAS == 'si')){
	//$colspan=2;
	//$ancho_modulos=ANCHO_MODULOS * 2;
	$maqueto .="<td width='" . ANCHO_MODULOS . "%' align=center valign=top>";
	if (POSICION_PRODUCTOS == 'arriba' && MOSTRAR_PRODUCTOS == 'si'){
		$maqueto .= $productos;
	}
	$maqueto .= "</td><td width='" . ANCHO_MODULOS . "%' align=center valign=top>";
	if (POSICION_DESCARGAS == 'arriba' && MOSTRAR_DESCARGAS == 'si'){
		$maqueto .= $descargas;
	}
	$maqueto .= "</td></tr><tr>";
}

if ((POSICION_PRODUCTOS == 'abajo' && MOSTRAR_PRODUCTOS == 'si') || (POSICION_DESCARGAS == 'abajo' && MOSTRAR_DESCARGAS == 'si')){
	//$colspan=2;
}
if ((POSICION_PRODUCTOS == 'derecha' && MOSTRAR_PRODUCTOS == 'si') || (POSICION_DESCARGAS == 'derecha' && MOSTRAR_DESCARGAS == 'si')){
	$colspan="";
}




$maqueto .= "<td class='titulo' colspan=3>" . $titulo . "</td></tr>";
$maqueto .= "<tr><td height=10></td></tr>";

$maqueto .= "<tr>";
if ((POSICION_PRODUCTOS == 'izquierda' && MOSTRAR_PRODUCTOS == 'si') || (POSICION_DESCARGAS == 'izquierda' && MOSTRAR_DESCARGAS == 'si')){
	$maqueto .="<td valign=top width='" . ANCHO_MODULOS . "%'>";
	if (POSICION_PRODUCTOS == 'izquierda' && MOSTRAR_PRODUCTOS == 'si'){
		$maqueto .= $productos;
		$maqueto .="<br>";
	}
	
	if (POSICION_DESCARGAS == 'izquierda' && MOSTRAR_DESCARGAS == 'si'){
		$maqueto .= $descargas;
	}
	$maqueto .= "</td>";
}
$maqueto .= "<td class='normal' " . $colspan . ">";
if ($fechas != ""){
	$maqueto .= "Fecha: " . $fechas . "<p>";
}
// carrito

$maqueto .= " <a href=?pag=productos&idu={$idu}>ver productos</a> "; 


$maqueto .= $imagenes . "" . $texto . "</td>";


if ((POSICION_PRODUCTOS == 'derecha' && MOSTRAR_PRODUCTOS == 'si') || (POSICION_DESCARGAS == 'derecha' && MOSTRAR_DESCARGAS == 'si')){
	$maqueto .="<td rowspan=2 valign=top width='" . ANCHO_MODULOS . "%'>";
	if (POSICION_PRODUCTOS == 'derecha' && MOSTRAR_PRODUCTOS == 'si'){
		$maqueto .= $productos;
		$maqueto .="<br>";
	}
	
	if (POSICION_DESCARGAS == 'derecha' && MOSTRAR_DESCARGAS == 'si'){
		$maqueto .= $descargas;
	}
	$maqueto .= "</td></tr>";
}

if ((POSICION_PRODUCTOS == 'abajo' && MOSTRAR_PRODUCTOS == 'si') || (POSICION_DESCARGAS == 'abajo' && MOSTRAR_DESCARGAS == 'si')){
	//$ancho_modulos=ANCHO_MODULOS * 2;
	$maqueto .="</tr><tr><td height=10></td></tr><tr><td width='100%' align=center valign=top colspan=2>";
	if (POSICION_PRODUCTOS == 'abajo' && MOSTRAR_PRODUCTOS == 'si'){
		$maqueto .= $productos;
	}
	$maqueto .="</td><td width='" . ANCHO_MODULOS . "%' align=center valign=top>";
	if (POSICION_DESCARGAS == 'abajo' && MOSTRAR_DESCARGAS == 'si'){
		$maqueto .= $descargas;
	}
	$maqueto .= "</td></tr>";
}


echo $maqueto . "</td></tr>";
echo "</table>";
?>