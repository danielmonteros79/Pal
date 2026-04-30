<?
$idu=$_GET['idu'];
$numnot=$_GET["numnot"];
if ($numnot == ''){
	$numnot=1;
}
//Introduzco el fichero de configuración correspondiente

define('TABLA','categorias');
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
		$documento= genera_XML($idu,'categorias','apartados.php');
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
		$i=0;
		$cont=0;
		while ($i<$numero){
			
			//echo $variables[$i] . "--->" . $valores[$i] . "<br>";
				if ($variables[$i] == "idu"){
					$registro_enlace="?pag=categorias&idu=" . $valores[$i];
				}
				if ($variables[$i] == "nombre"){
					$registro_nombre=$valores[$i];
				}
				if ($variables[$i] == "imagen"){
					$registro_imagen=$valores[$i];
					$limit=1;
				}
				if ($limit == 1){
					if ($cont >= $arraydatos[2] && $cont < $arraydatos[3]){
						$array_resultados[]="<a href='" . $registro_enlace . "' class=normal><img src='" . DIR_IMAGENES . "/" . $registro_imagen ."' border=0></a><br><a href='" . $registro_enlace . "' class=normal>" . $registro_nombre . "</a>";
					}
					$cont++;
				}
				$limit=0;
		$i++;
		}

//Maquetación
	$consulta="SELECT * from apartados where id=" . $idu;	
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	$imagen=$fila[2];
	$titulo=$fila[1];
	$id_x_navegacion=$fila[0];
	mysql_free_result($resultado);
?>
<table border=0 cellspacing=5 cellpadding=0 width=100%><tr><td height=10></td></tr>

<?
echo "<tr><td>";
if (isset($_SESSION['id_sesion']) && $comprar == 'Activado'){
	//include ("modulos/cesta.php");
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
?>

<!--busqueda-->
<?
echo "<tr><td class='titulo'>" . $titulo . "</td></tr><tr><td height=10></td></tr>";


$salto=0;

if ($numero > 0){
	for ($i=0;$i < count($array_resultados);$i++){
		if ($salto == 0){
			echo "<tr>";
		}
		if ($salto <= 2){
			echo "<td valign=top class=normal align=center>";			
			echo $array_resultados[$i] . "</td>";
			$salto ++;
		}
		if ($salto > 2){
			echo "</tr>";
			$salto = 0;
		}
	}
	if ($salto != 0){
		echo "</tr>";
	}
	?>

<!--finbusqueda-->
	<?
	echo "<tr><td height=10></td></tr><tr><td colspan=3 class=paginado align=center colspan=" . count($array_listado) . ">";
		for ($pagina=1;$pagina <= $arraydatos[4];$pagina++){
			if ($pagina == $numnot){
				echo "$pagina | ";
			}
			else{
				echo "<a href='?pag=apartados&idu=$idu&numnot=$pagina' class='paginado'>$pagina</a> | ";
			}
		}
}
else{
	echo "<tr><td class=normal>No hay resultados en este apartado";
}
echo "</td></tr>";
echo "</table>";
?>