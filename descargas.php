<?
$idu=$_GET['idu'];
$numnot=$_GET["numnot"];
if ($numnot == ''){
	$numnot=1;
}
//Introduzco el fichero de configuración correspondiente
define('TABLA','descargas');
define('LIMITE','10');

$paginada= paginacion ($numnot);
$arraydatos=split(';', $paginada);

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
		$documento= genera_XML($idu,'descargas','descargas.php');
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
		$limit=0;
		$imagenhay=0;
		$cont=0;
		for ($i=0;$i<$numero;$i++){
			//echo $variables[$i] . "--->" . $valores[$i] . "<br>";
				if ($variables[$i] == "idu"){
					$registro_enlace="?pag=descargas_amplia&idu=" . $valores[$i];
				}
				if ($variables[$i] == "archivo"){
					$registro_archivo="descargas/" . $valores[$i] ."";
					//echo $registro_archivo;
				}
				if ($variables[$i] == "nombre"){
					$registro_nombre=$valores[$i];
					$limit=1;
				}

				if ($limit == 1){
					if ($cont >= $arraydatos[2] && $cont < $arraydatos[3]){
						$array_resultados[]="<img src='" . DIR_IMAGENES . "/boton2.gif' border=0>&nbsp;&nbsp;<a href='#' onClick=\"archivo('" . $registro_archivo . "')\" class='normal'>" . $registro_nombre . "</a>";
						//$array_resultados[]=$registro_archivo;
					}
					$cont++;
				}
				$limit=0;
		}

		//Maquetación
	$consulta="SELECT * from categorias where id=" . $idu;
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	$imagen=$fila[3];
	$titulo=$fila[2];
	$id_x_navegacion=$fila[0];
	mysql_free_result($resultado);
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
echo "<tr><td class='titulo'>" . $titulo . "</td></tr><tr><td height=10></td></tr>";
echo "<tr>";
/*if ($imagen != ''){
	$ruta= DIR_IMAGENES . "/" . $imagen;
	list($width, $height) = getimagesize($ruta);
	if ($width < 150){
		$ancho = $width;
	}
	else{
		$ancho = 150;
	}
	echo "<td valign=top width=200><img src='" . DIR_IMAGENES . "/" . $imagen ."' border=0 width='" . $ancho . "'></td>";
}*/
echo "<td valign=top class=normal><table border=0 cellspacing=0 cellpadding=0 width=100%>";
if ($numero > 0){
	for ($i=0;$i < count($array_resultados);$i++){
		echo $array_resultados[$i];
	}
	echo "<tr><td height=10></td></tr><tr><td colspan=3 class=paginado align=center colspan=" . count($array_listado) . ">";
		for ($pagina=1;$pagina <= $arraydatos[4];$pagina++){
			if ($pagina == $numnot){
				echo "$pagina | ";
			}
			else{
				echo "<a href='?pag=descargas&idu=$idu&numnot=$pagina' class='paginado'>$pagina</a> | ";
			}
		}
}
else{
	echo "<tr><td class=normal>No hay descargas en esta categoria";
}
echo "</td></tr>";
echo "</table>";