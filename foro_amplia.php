<?
$idu=$_GET['idu'];
$numnot=$_GET["numnot"];
if ($numnot == ''){
	$numnot=1;
}
/************************************
* Comprobación de la disponibilidad
* de acceso al foro según el archivo
* de configuración includes/foro.php
************************************/

$f1=fopen("includes/foro.php","r");
while (!feof($f1)) {
	$array_datos[] = fgets($f1, 1024);
}
fclose($f1);


for ($i=0;$i < count($array_datos);$i++){
	$lon=strlen($array_datos[$i]);
	$fin=$lon - 12;
	if ($fin > 0){
		$array_datos2[$i]=substr($array_datos[$i],8,$fin);
		$valores_f=split(",",$array_datos2[$i]);
		//$titulo=str_replace("_"," de ",$valores[0]);
		//$lon=strlen($titulo);
		//$fin=$lon -2;
		$valores_f[1]=substr($valores_f[1],1,strlen($valores_f[1]) - 2);
		if ($valores_f[0] == '"LECTURA_FORO"'){
			$acceso=$valores_f[1];
		}
	}
}
if ($acceso == 'socios'){
	//echo $_SESSION['valor'];
	//echo $_SESSION['id'];
	if (!isset($_SESSION['valor2'])){
		echo "<script language=javascript>document.location.href='?pag=login&access=foro_amplia@idu=$idu';</script>";
		//echo "ok";
	}
	else{
		$acceso = 'publico';
	}
}
//***********************************

//Introduzco el fichero de configuración correspondiente

define('TABLA','foro');
define('LIMITE','10');
$consulta_previa="SELECT * from foro where id=" . $idu;
$resultado_previa=mysql_query($consulta_previa,$conex);
$fila_previa=mysql_fetch_row($resultado_previa);

$titulo=$fila_previa[2];
$respuestas=$fila_previa[5];
$identificador=$fila_previa[6];

mysql_free_result($resultado_previa);

$paginada= paginacion ($numnot,'id','=',$idu,' or identificador='.$idu);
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
		$documento= genera_XML($idu,'foro','foro_amplia.php');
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
					$registro_enlace="?pag=foro_amplia&idu=" . $valores[$i];
				}
				if ($variables[$i] == "autor"){
					$registro_autor=$valores[$i];
				}
				if ($variables[$i] == "titulo"){
					$registro_titulo .= traduce($valores[$i]);
				}
				if ($variables[$i] == "mensaje"){
					$registro_mensaje .= traduce($valores[$i]);
				}
				if ($variables[$i] == "fecha"){
					$registro_fecha=formateafecha2($valores[$i]);
					$limit=1;
				}
				if ($limit == 1){
					if ($cont >= $arraydatos[2] && $cont < $arraydatos[3]){
						$array_resultados[]="<b>" . $registro_titulo ."</b><br><b>Autor:</b> " . $registro_autor . " &nbsp;&nbsp;&nbsp;<b>Fecha:</b> " . $registro_fecha . "<br><b>Mensaje:</b> " . $registro_mensaje;
					}
					$registro_mensaje='';
					$registro_titulo = '';
					$cont++;
				}
				$limit=0;
		$i++;
		}

		//Maquetación
	/*$consulta="SELECT * from apartados where id=" . $idu;
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	$imagen=$fila[2];
	$titulo=$fila[1];
	$id_x_navegacion=$fila[0];
	mysql_free_result($resultado);
	*/
?>
<table border=0 cellspacing=5 cellpadding=0 width=100%><tr><td height=10></td></tr>

<?
echo "<tr><td>";
include ("includes/navegacion.php");
echo "</td><td align=right>";
echo "</td></tr><tr><td height=10></td></tr>";
?>

<!--busqueda-->
<?
//<img src='images/nuevo_foro.gif' border=0>
echo "<tr><td class='titulo'>". $titulo . "</td><td class='normal' align=right>Este tema tiene " . $respuestas . " respuestas &nbsp;&nbsp;&nbsp;&nbsp;";

if ($identificador == 0){
	echo "<a href='?pag=foror&idu=" . $idu ."' class='normal'>Responder</a></td></tr><tr><td height=10></td></tr>";
}
else{
	echo "Este tema está cerrado</td></tr><tr><td height=10></td></tr>";
}



$salto=0;

if ($numero > 0){
	for ($i=0;$i < count($array_resultados);$i++){
		if ($salto == 0){
			echo "<tr>";
		}
		if ($salto <1){
			echo "<td valign=top class=normal align=left colspan=2>";			
			echo $array_resultados[$i] . "</td>";
			$salto ++;
		}
		if ($salto > 0){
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
				echo "<a href='?pag=foro_amplia&idu=$idu&numnot=$pagina' class='paginado'>$pagina</a> | ";
			}
		}
}
else{
	echo "<tr><td class=normal>No hay ningún tema en el foro";
}
echo "</td></tr>";
echo "</table>";
?>