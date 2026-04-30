<?
		$idu=$_GET['idu'];
		$numnot=$_GET["numnot"];

	if ($numnot == ''){
	  	$numnot=1;
	}
/************************************
* Comprobación de la activacion de la
* cesta de la compra en archivo de 
* configuración includes/carro.php
************************************/

//Introduzco el fichero de configuración correspondiente
define('TABLA','productos');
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
		$documento= genera_XML($idu,'productos','productos.php');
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
					$registro_enlace="?pag=productos_amplia&idu=" . $valores[$i];
					$registro_idu=$valores[$i];
				}
				if ($variables[$i] == "imagen"){
					$registro_imagen=$valores[$i];
					$imagenhay=1;
				}
				if ($variables[$i] == "nombre"){
					$registro_nombre=$valores[$i];
				}
				if ($variables[$i] == "referencia"){
					$registro_referencia=$valores[$i];
				}
				if ($variables[$i] == "precio"){
					$registro_precio=$valores[$i];
					$limit=1;
				}
				if ($limit == 1){
					if ($cont >= $arraydatos[2] && $cont < $arraydatos[3]){
						$array_resultados[]="<tr><td class='listador'><img src='" . DIR_IMAGENES . "/";
						
						if ($imagenhay == 1){
							$array_resultados[] .= $registro_imagen;
						}
						else{
							$array_resultados[] .= IMAGEN_DEFECTO;
						}

						if ($comprar == 'Activado'){
							$carro = "<td class='listador'><a href='?pag=productos&idu=$idu&op=agregarcarrito&idprod=" . $registro_idu . "' class=normal>Comprar</td>";
						}
						else{
							$carro="";
						}
						if ($precios_act == 'Visibles'){
							$precios_texto= "<td class='listador'>" . $registro_precio . " €</td>";
						}
						else{
							$precios_texto="";
						}
						$array_resultados[] .= "' width=50 border=0 alt='" . $registro_nombre . "' title='" . $registro_nombre . "' name='" . $registro_nombre . "'></td><td class='listador'><a href='" . $registro_enlace . "' class=normal>" . $registro_nombre . "</a></td><td class='listador'>REF: " . $registro_referencia . "</td>" . $precios_texto . $carro . "</tr><tr><td height=5></td></tr>";						
					}
					$imagenhay=0;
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
echo "<tr><td height=10></td></tr><tr><td valign=top class=normal colspan=2><table border=0 cellspacing=0 cellpadding=0 width=100%>";
if ($numero > 0){
	for ($i=0;$i < count($array_resultados);$i++){
		echo $array_resultados[$i];
	}
	echo "<tr>
				<td height=10></td>
		 </tr>
				<tr>							    
	  				<td colspan=3 class=paginado align=center colspan=" . count($array_listado) . ">";
						for ($pagina=1;$pagina <= $arraydatos[4];$pagina++)
						{
							if ($pagina == $numnot){
    							echo "$pagina | ";
								}
							else{
								echo "<a href='?pag=productos&idu=$idu&numnot=$pagina' class='paginado'>$pagina</a> | ";														
								}
							}
}
else{
	echo "<tr><td class=normal>No hay productos en esta categoria";
}
echo "</td></tr>";
echo "</table>";
?>
