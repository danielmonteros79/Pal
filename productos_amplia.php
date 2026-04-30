<?
$idu=$_GET['idu'];
/************************************
* Comprobación de la activacion de la
* cesta de la compra en archivo de 
* configuración includes/carro.php
************************************/



//Introduzco el fichero de configuración correspondiente

$archivo_configuracion="configure_" . $idu . ".php";
	if (file_exists("../includes/" . $archivo_configuracion)){
		$ruta_configuracion="../includes/" . $archivo_configuracion;
	}
	else{
		$ruta_configuracion="../includes/configure_general.php";
	}
		/*********************************
		* Genero mi documento xml y lo
		* parseo y luego lo elimino
		*********************************/
		$documento= genera_XML($idu,'productos','productos_amplia.php');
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
			if ($variables[$i] == 'nombre'){
				$titulo = $valores[$i];
			}
			if ($variables[$i] == 'referencia'){
				$referencia = $valores[$i];
			}
			if ($variables[$i] == 'imagen1'){
				$imagen1 = $valores[$i];
			}
			if ($variables[$i] == 'descripcion'){
				$texto .= traduce($valores[$i]);
			}
			if ($variables[$i] == 'precio'){
				$precio = $valores[$i];
			}
		}
		/******************************************
		* Genero mi documento XML para las imagenes
		* que correspondan al producto elegido
		*******************************************/

		//Maquetación
		$documento= genera_XML($idu,'imagenes','imagenes.php');
		//echo $documento;
		parsear_XML($documento);
		//eliminar_XML($documento);

		/****************************************
		* Recojo los datos guardados en los
		* arrays (variables[] ->nombres etiquetas
		*		  valores[] -> valores etiquetas
		****************************************/
		$numero = count($valores);
		//echo $numero;

		for ($i=0;$i<$numero;$i++){
			//echo $variables[$i] . "--->" . $valores[$i] . "<br>";
			if ($variables[$i] == 'id'){
				$id = $valores[$i];
			}
			if ($variables[$i] == 'nimagen'){
				$nimagen = $valores[$i];
			}
			if ($variables[$i] == 'imagen'){
				$imagen_a = $valores[$i];
				$limit=1;
			}
			if ($limit == 1){
				$ruta= DIR_IMAGENES . "/" . $imagen_a;
				//echo $ruta;
				list($width, $height) = getimagesize($ruta);
				if ($width < 100){
					$ancho = $width;
				}
				else{
					$ancho = 100;
				}
				$array_resultados[]="<td valign='top'><a href='#' onClick='abrir2(\"foto.php?foto=" . $imagen_a . "\")'><img src='" . DIR_IMAGENES . "/" . $imagen_a . "' border=0 width='" . $ancho . "' alt='" . $nimagen . "' title='" . $nimagen . "' name='" . $nimagen . "'></a></td>";
			}
			$limit=0;
		}
	
?>
<table border=0 cellspacing=5 cellpadding=0 width=100%><tr><td height=10></td></tr>

<?

$id_x_navegacion=$idu;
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
if ($comprar == 'Activado'){
	$carro= "<td class='listador'><a href='?pag=carro&idu=" . $idu . "' class=normal>Comprar</td>";
}
else{
	$carro="";
}
echo "<tr><td class='titulo'>" . $titulo . "</td>" . $carro . "</tr><tr><td height=10></td></tr>";
echo "<tr>";
if ($imagen1 != ''){
	$ruta= DIR_IMAGENES . "/" . $imagen1;
	list($width, $height) = getimagesize($ruta);
	if ($width < 150){
		$ancho = $width;
	}
	else{
		$ancho = 150;
	}
	$array_imagenes[] .= "<a href='#' onClick='abrir2(\"foto.php?foto=$imagen1\")'><img src='" . DIR_IMAGENES . "/" . $imagen1 . "' border=0 width='" . $ancho . "' alt='" . $titulo . "' title='" . $titulo . "' name='" . $titulo . "'></a>";
}

if ($precios_act == 'Visibles'){
	$precios_texto = "<b>Precio:</b> " . $precio;
}
else{
	$precios_texto = "";
}
echo "<td class='normal' valign=top><b>Nombre:</b> " . $titulo . "<br><b>Referencia:</b> " . $referencia . "<br><b>Descripción:</b> " . $texto . "<br>" . $precios_texto ."</td><td valign=top>";
for ($i=0;$i < count($array_imagenes);$i++){
	echo $array_imagenes[$i] . "<p>";	
}
echo "</td></tr>";
echo "<tr><td height=10></td></tr><tr><td class='titulo' colspan=2>Galeria de imagenes</td></tr><tr><td colspan=2><hr></td></tr><tr><td height='10'></td></tr><tr><td colspan=2>";
echo "<table border=0 cellspacing=5 cellpadding=0>";
$salto=0;
if (count($array_resultados) > 0){
	for ($j=0;$j<count($array_resultados);$j++){
		if ($salto == 0){
			echo "<tr>";
		}
		echo $array_resultados[$j];
		$salto++;
		if ($salto > 4){
			$salto=0;
			echo "</tr>";
		}
	}
}
else{
	echo "<tr><td class='normal'>No hay imagenes para este producto</td></tr>";
}
echo "</table></td></tr>";
echo "</table>";